<?php
require_once __DIR__ . '/includes/header.php';
$pdo = getPDO();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfCheck();
    $acao = $_POST['acao'] ?? '';
    if ($acao === 'criar') {
        $pdo->prepare("INSERT INTO produtos (nome,descricao,preco_venda,preco_custo,estoque_atual,estoque_minimo) VALUES (?,?,?,?,?,?)")
            ->execute([$_POST['nome'],$_POST['descricao'],$_POST['preco_venda'],$_POST['preco_custo'],$_POST['estoque_atual'],$_POST['estoque_minimo']]);
    } elseif ($acao === 'editar') {
        $pdo->prepare("UPDATE produtos SET nome=?,descricao=?,preco_venda=?,preco_custo=?,estoque_atual=?,estoque_minimo=? WHERE id_produto=?")
            ->execute([$_POST['nome'],$_POST['descricao'],$_POST['preco_venda'],$_POST['preco_custo'],$_POST['estoque_atual'],$_POST['estoque_minimo'],$_POST['id_produto']]);
    }
    header('Location: produtos.php'); exit;
}
if (isset($_GET['excluir'])) {
    $pdo->prepare("DELETE FROM produtos WHERE id_produto=?")->execute([(int)$_GET['excluir']]);
    header('Location: produtos.php'); exit;
}
$edit = null;
if (isset($_GET['editar'])) {
    $s = $pdo->prepare("SELECT * FROM produtos WHERE id_produto=?"); $s->execute([(int)$_GET['editar']]);
    $edit = $s->fetch();
}
$produtos = $pdo->query("SELECT * FROM produtos ORDER BY id_produto DESC")->fetchAll();
include __DIR__ . '/includes/sidebar.php';
?>
<main class="main-content">
  <h1 class="page-title">Produtos</h1>
  <p class="page-sub">Gerencie o catálogo</p>
  <div class="split">
    <div class="card-table">
      <h5><?= $edit?'Editar produto':'Novo produto' ?></h5>
      <form method="POST">
        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
        <input type="hidden" name="acao" value="<?= $edit?'editar':'criar' ?>">
        <?php if ($edit): ?><input type="hidden" name="id_produto" value="<?= $edit['id_produto'] ?>"><?php endif; ?>
        <div class="form-group"><label>Nome</label>
          <input name="nome" class="input-oryon" required value="<?= e($edit['nome']??'') ?>"></div>
        <div class="form-group"><label>Descrição</label>
          <textarea name="descricao" class="input-oryon" rows="2"><?= e($edit['descricao']??'') ?></textarea></div>
        <div class="row-2">
          <div class="form-group"><label>Preço venda</label>
            <input type="number" step="0.01" name="preco_venda" class="input-oryon" required value="<?= $edit['preco_venda']??'' ?>"></div>
          <div class="form-group"><label>Preço custo</label>
            <input type="number" step="0.01" name="preco_custo" class="input-oryon" required value="<?= $edit['preco_custo']??'' ?>"></div>
        </div>
        <div class="row-2">
          <div class="form-group"><label>Estoque</label>
            <input type="number" name="estoque_atual" class="input-oryon" required value="<?= $edit['estoque_atual']??'0' ?>"></div>
          <div class="form-group"><label>Estoque mínimo</label>
            <input type="number" name="estoque_minimo" class="input-oryon" required value="<?= $edit['estoque_minimo']??'0' ?>"></div>
        </div>
        <button class="btn-oryon" style="width:100%;justify-content:center;"><?= $edit?'Salvar':'Cadastrar' ?></button>
        <?php if ($edit): ?><a href="produtos.php" style="display:block;text-align:center;margin-top:8px;font-size:12px;color:var(--muted);">Cancelar</a><?php endif; ?>
      </form>
    </div>
    <div class="card-table">
      <h5>Lista de produtos</h5>
      <table class="tbl">
        <thead><tr><th>#</th><th>Nome</th><th>Venda</th><th>Estoque</th><th>Ações</th></tr></thead>
        <tbody>
        <?php if (!$produtos): ?><tr><td colspan="5" class="empty">Nenhum produto cadastrado.</td></tr>
        <?php else: foreach ($produtos as $p): ?>
          <tr>
            <td><?= $p['id_produto'] ?></td>
            <td><?= e($p['nome']) ?></td>
            <td><?= money($p['preco_venda']) ?></td>
            <td>
              <?php if ($p['estoque_atual'] <= $p['estoque_minimo']): ?>
                <span class="badge badge-danger"><?= $p['estoque_atual'] ?></span>
              <?php else: ?><?= $p['estoque_atual'] ?><?php endif; ?>
            </td>
            <td>
              <a href="?editar=<?= $p['id_produto'] ?>" class="btn-edit">Editar</a>
              <a href="?excluir=<?= $p['id_produto'] ?>" class="btn-danger" onclick="return confirm('Excluir este produto?')">Excluir</a>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>