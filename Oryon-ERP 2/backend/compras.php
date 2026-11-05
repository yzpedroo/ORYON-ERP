<?php
require_once __DIR__ . '/includes/header.php';
$pdo = getPDO();

if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrfCheck();
    $idForn = (int)$_POST['id_fornecedor'];
    $idProd = (int)$_POST['id_produto'];
    $qtd    = (int)$_POST['quantidade'];
    $precoU = (float)$_POST['preco_unitario'];
    $data   = $_POST['data_compra'];
    $sub    = $qtd * $precoU;

    try {
        $pdo->beginTransaction();
        $pdo->prepare("INSERT INTO compras (id_fornecedor,id_usuario,data_compra,total) VALUES (?,?,?,?)")
            ->execute([$idForn, $_SESSION['usuario_id'], $data, $sub]);
        $idCompra = $pdo->lastInsertId();
        $pdo->prepare("INSERT INTO compras_produtos (id_compra,id_produto,quantidade,preco_unitario,subtotal) VALUES (?,?,?,?,?)")
            ->execute([$idCompra, $idProd, $qtd, $precoU, $sub]);
        $pdo->prepare("UPDATE produtos SET estoque_atual = estoque_atual + ? WHERE id_produto=?")
            ->execute([$qtd, $idProd]);
        $pdo->commit();
        header('Location: compras.php?ok=1'); exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        $erro = 'Erro: ' . $e->getMessage();
    }
}
$fornecedores = $pdo->query("SELECT id_fornecedor,nome FROM fornecedores ORDER BY nome")->fetchAll();
$produtos     = $pdo->query("SELECT id_produto,nome,preco_custo FROM produtos ORDER BY nome")->fetchAll();
$compras      = $pdo->query("SELECT c.*, f.nome AS fornecedor FROM compras c JOIN fornecedores f ON f.id_fornecedor=c.id_fornecedor ORDER BY c.id_compra DESC LIMIT 20")->fetchAll();
include __DIR__ . '/includes/sidebar.php';
?>
<main class="main-content">
  <h1 class="page-title">Compras</h1>
  <p class="page-sub">Registre compras — o estoque é atualizado automaticamente</p>
  <?php if (isset($_GET['ok'])): ?><p class="badge badge-ok" style="margin-bottom:14px;">Compra registrada com sucesso!</p><?php endif; ?>
  <?php if (isset($erro)): ?><p class="badge badge-danger" style="margin-bottom:14px;"><?= e($erro) ?></p><?php endif; ?>
  <div class="split">
    <div class="card-table">
      <h5>Nova compra</h5>
      <form method="POST">
        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
        <div class="form-group"><label>Fornecedor</label>
          <select name="id_fornecedor" class="input-oryon" required>
            <option value="">Selecione...</option>
            <?php foreach ($fornecedores as $f): ?>
              <option value="<?= $f['id_fornecedor'] ?>"><?= e($f['nome']) ?></option>
            <?php endforeach; ?>
          </select></div>
        <div class="form-group"><label>Produto</label>
          <select name="id_produto" class="input-oryon" required>
            <option value="">Selecione...</option>
            <?php foreach ($produtos as $p): ?>
              <option value="<?= $p['id_produto'] ?>"><?= e($p['nome']) ?> (custo <?= money($p['preco_custo']) ?>)</option>
            <?php endforeach; ?>
          </select></div>
        <div class="row-2">
          <div class="form-group"><label>Quantidade</label>
            <input type="number" name="quantidade" min="1" class="input-oryon" required></div>
          <div class="form-group"><label>Preço unitário</label>
            <input type="number" step="0.01" name="preco_unitario" class="input-oryon" required></div>
        </div>
        <div class="form-group"><label>Data da compra</label>
          <input type="date" name="data_compra" class="input-oryon" required value="<?= date('Y-m-d') ?>"></div>
        <button class="btn-oryon" style="width:100%;justify-content:center;">Registrar compra</button>
      </form>
    </div>
    <div class="card-table">
      <h5>Últimas compras</h5>
      <table class="tbl">
        <thead><tr><th>#</th><th>Fornecedor</th><th>Data</th><th>Total</th></tr></thead>
        <tbody>
        <?php if (!$compras): ?><tr><td colspan="4" class="empty">Nenhuma compra registrada.</td></tr>
        <?php else: foreach ($compras as $c): ?>
          <tr><td>#<?= $c['id_compra'] ?></td><td><?= e($c['fornecedor']) ?></td>
            <td><?= dataBR($c['data_compra']) ?></td><td><?= money($c['total']) ?></td></tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>