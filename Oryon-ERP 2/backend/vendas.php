<?php
require_once __DIR__ . '/includes/header.php';
$pdo = getPDO();

if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrfCheck();
    $idCli  = (int)$_POST['id_cliente'];
    $idProd = (int)$_POST['id_produto'];
    $qtd    = (int)$_POST['quantidade'];
    $precoU = (float)$_POST['preco_unitario'];
    $data   = $_POST['data_venda'];
    $sub    = $qtd * $precoU;

    try {
        // Verifica estoque
        $s = $pdo->prepare("SELECT estoque_atual FROM produtos WHERE id_produto=?");
        $s->execute([$idProd]);
        $estAtual = (int)$s->fetchColumn();
        if ($estAtual < $qtd) throw new Exception("Estoque insuficiente. Disponível: $estAtual");

        $pdo->beginTransaction();
        $pdo->prepare("INSERT INTO vendas (id_cliente,id_usuario,data_venda,total) VALUES (?,?,?,?)")
            ->execute([$idCli, $_SESSION['usuario_id'], $data, $sub]);
        $idVenda = $pdo->lastInsertId();
        $pdo->prepare("INSERT INTO vendas_produtos (id_venda,id_produto,quantidade,preco_unitario,subtotal) VALUES (?,?,?,?,?)")
            ->execute([$idVenda, $idProd, $qtd, $precoU, $sub]);
        $pdo->prepare("UPDATE produtos SET estoque_atual = estoque_atual - ? WHERE id_produto=?")
            ->execute([$qtd, $idProd]);
        $pdo->commit();
        header('Location: vendas.php?ok=1'); exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        $erro = $e->getMessage();
    }
}
$clientes = $pdo->query("SELECT id_cliente,nome FROM clientes ORDER BY nome")->fetchAll();
$produtos = $pdo->query("SELECT id_produto,nome,preco_venda,estoque_atual FROM produtos ORDER BY nome")->fetchAll();
$vendas   = $pdo->query("SELECT v.*, c.nome AS cliente FROM vendas v JOIN clientes c ON c.id_cliente=v.id_cliente ORDER BY v.id_venda DESC LIMIT 20")->fetchAll();
include __DIR__ . '/includes/sidebar.php';
?>
<main class="main-content">
  <h1 class="page-title">Vendas</h1>
  <p class="page-sub">Registre vendas — o estoque é baixado automaticamente</p>
  <?php if (isset($_GET['ok'])): ?><p class="badge badge-ok" style="margin-bottom:14px;">Venda registrada com sucesso!</p><?php endif; ?>
  <?php if (isset($erro)): ?><p class="badge badge-danger" style="margin-bottom:14px;"><?= e($erro) ?></p><?php endif; ?>
  <div class="split">
    <div class="card-table">
      <h5>Nova venda</h5>
      <form method="POST">
        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
        <div class="form-group"><label>Cliente</label>
          <select name="id_cliente" class="input-oryon" required>
            <option value="">Selecione...</option>
            <?php foreach ($clientes as $c): ?>
              <option value="<?= $c['id_cliente'] ?>"><?= e($c['nome']) ?></option>
            <?php endforeach; ?>
          </select></div>
        <div class="form-group"><label>Produto</label>
          <select name="id_produto" class="input-oryon" required>
            <option value="">Selecione...</option>
            <?php foreach ($produtos as $p): ?>
              <option value="<?= $p['id_produto'] ?>"><?= e($p['nome']) ?> (<?= money($p['preco_venda']) ?> · est. <?= $p['estoque_atual'] ?>)</option>
            <?php endforeach; ?>
          </select></div>
        <div class="row-2">
          <div class="form-group"><label>Quantidade</label>
            <input type="number" name="quantidade" min="1" class="input-oryon" required></div>
          <div class="form-group"><label>Preço unitário</label>
            <input type="number" step="0.01" name="preco_unitario" class="input-oryon" required></div>
        </div>
        <div class="form-group"><label>Data da venda</label>
          <input type="date" name="data_venda" class="input-oryon" required value="<?= date('Y-m-d') ?>"></div>
        <button class="btn-oryon" style="width:100%;justify-content:center;">Registrar venda</button>
      </form>
    </div>
    <div class="card-table">
      <h5>Últimas vendas</h5>
      <table class="tbl">
        <thead><tr><th>#</th><th>Cliente</th><th>Data</th><th>Total</th></tr></thead>
        <tbody>
        <?php if (!$vendas): ?><tr><td colspan="4" class="empty">Nenhuma venda registrada.</td></tr>
        <?php else: foreach ($vendas as $v): ?>
          <tr><td>#<?= $v['id_venda'] ?></td><td><?= e($v['cliente']) ?></td>
            <td><?= dataBR($v['data_venda']) ?></td><td><?= money($v['total']) ?></td></tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>