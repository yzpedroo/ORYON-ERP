<?php
require_once __DIR__ . '/includes/header.php';
$pdo = getPDO();

if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrfCheck();
    $acao = $_POST['acao'] ?? '';
    if ($acao==='criar') {
        $pdo->prepare("INSERT INTO clientes (nome,email,telefone,endereco,cpf_cnpj) VALUES (?,?,?,?,?)")
            ->execute([$_POST['nome'],$_POST['email'],$_POST['telefone'],$_POST['endereco'],$_POST['cpf_cnpj']]);
    } elseif ($acao==='editar') {
        $pdo->prepare("UPDATE clientes SET nome=?,email=?,telefone=?,endereco=?,cpf_cnpj=? WHERE id_cliente=?")
            ->execute([$_POST['nome'],$_POST['email'],$_POST['telefone'],$_POST['endereco'],$_POST['cpf_cnpj'],$_POST['id_cliente']]);
    }
    header('Location: clientes.php'); exit;
}
if (isset($_GET['excluir'])) {
    $pdo->prepare("DELETE FROM clientes WHERE id_cliente=?")->execute([(int)$_GET['excluir']]);
    header('Location: clientes.php'); exit;
}
$edit = null;
if (isset($_GET['editar'])) {
    $s = $pdo->prepare("SELECT * FROM clientes WHERE id_cliente=?"); $s->execute([(int)$_GET['editar']]);
    $edit = $s->fetch();
}
$lista = $pdo->query("SELECT * FROM clientes ORDER BY id_cliente DESC")->fetchAll();
include __DIR__ . '/includes/sidebar.php';
?>
<main class="main-content">
  <h1 class="page-title">Clientes</h1>
  <p class="page-sub">Cadastro de clientes</p>
  <div class="split">
    <div class="card-table">
      <h5><?= $edit?'Editar cliente':'Novo cliente' ?></h5>
      <form method="POST">
        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
        <input type="hidden" name="acao" value="<?= $edit?'editar':'criar' ?>">
        <?php if ($edit): ?><input type="hidden" name="id_cliente" value="<?= $edit['id_cliente'] ?>"><?php endif; ?>
        <div class="form-group"><label>Nome</label>
          <input name="nome" class="input-oryon" required value="<?= e($edit['nome']??'') ?>"></div>
        <div class="form-group"><label>E-mail</label>
          <input type="email" name="email" class="input-oryon" value="<?= e($edit['email']??'') ?>"></div>
        <div class="row-2">
          <div class="form-group"><label>Telefone</label>
            <input name="telefone" class="input-oryon" value="<?= e($edit['telefone']??'') ?>"></div>
          <div class="form-group"><label>CPF/CNPJ</label>
            <input name="cpf_cnpj" class="input-oryon" value="<?= e($edit['cpf_cnpj']??'') ?>"></div>
        </div>
        <div class="form-group"><label>Endereço</label>
          <input name="endereco" class="input-oryon" value="<?= e($edit['endereco']??'') ?>"></div>
        <button class="btn-oryon" style="width:100%;justify-content:center;"><?= $edit?'Salvar':'Cadastrar' ?></button>
        <?php if ($edit): ?><a href="clientes.php" style="display:block;text-align:center;margin-top:8px;font-size:12px;color:var(--muted);">Cancelar</a><?php endif; ?>
      </form>
    </div>
    <div class="card-table">
      <h5>Lista de clientes</h5>
      <table class="tbl">
        <thead><tr><th>#</th><th>Nome</th><th>E-mail</th><th>Telefone</th><th>Ações</th></tr></thead>
        <tbody>
        <?php if (!$lista): ?><tr><td colspan="5" class="empty">Nenhum cliente cadastrado.</td></tr>
        <?php else: foreach ($lista as $c): ?>
          <tr>
            <td><?= $c['id_cliente'] ?></td>
            <td><?= e($c['nome']) ?></td>
            <td><?= e($c['email'] ?: '—') ?></td>
            <td><?= e($c['telefone'] ?: '—') ?></td>
            <td>
              <a href="?editar=<?= $c['id_cliente'] ?>" class="btn-edit">Editar</a>
              <a href="?excluir=<?= $c['id_cliente'] ?>" class="btn-danger" onclick="return confirm('Excluir cliente?')">Excluir</a>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>