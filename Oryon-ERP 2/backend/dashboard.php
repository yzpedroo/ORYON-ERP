<?php
require_once __DIR__ . '/includes/header.php';
$pdo = getPDO();
$totalProdutos = $pdo->query("SELECT COUNT(*) FROM produtos")->fetchColumn();
$totalClientes = $pdo->query("SELECT COUNT(*) FROM clientes")->fetchColumn();
$vendasMes     = $pdo->query("SELECT COALESCE(SUM(total),0) FROM vendas WHERE MONTH(data_venda)=MONTH(CURDATE()) AND YEAR(data_venda)=YEAR(CURDATE())")->fetchColumn();
$estoqueBaixo  = $pdo->query("SELECT COUNT(*) FROM produtos WHERE estoque_atual <= estoque_minimo")->fetchColumn();
include __DIR__ . '/includes/sidebar.php';
?>
<main class="main-content">
  <h1 class="page-title">Dashboard</h1>
  <p class="page-sub">Visão geral do seu negócio</p>
  <div class="row-cards">
    <div class="card-stat"><div class="icon" style="background:#ede4f2;color:var(--purple)">▣</div>
      <h3><?= $totalProdutos ?></h3><p>Produtos cadastrados</p></div>
    <div class="card-stat"><div class="icon" style="background:#e4f2ed;color:#1e7a5c">☺</div>
      <h3><?= $totalClientes ?></h3><p>Clientes ativos</p></div>
    <div class="card-stat"><div class="icon" style="background:#f2ede4;color:#a67c1e">₽</div>
      <h3><?= money($vendasMes) ?></h3><p>Vendas deste mês</p></div>
    <div class="card-stat"><div class="icon" style="background:#f2e4e4;color:#b33b3b">⚠</div>
      <h3><?= $estoqueBaixo ?></h3><p>Produtos em alerta</p></div>
  </div>
  <div class="card-table">
    <h5>Últimas vendas</h5>
    <table class="tbl">
      <thead><tr><th>#</th><th>Cliente</th><th>Data</th><th>Total</th><th>Status</th></tr></thead>
      <tbody>
      <?php
      $vendas = $pdo->query("SELECT v.*, c.nome AS cliente FROM vendas v JOIN clientes c ON c.id_cliente=v.id_cliente ORDER BY v.id_venda DESC LIMIT 5")->fetchAll();
      if (!$vendas): ?><tr><td colspan="5" class="empty">Nenhuma venda registrada ainda.</td></tr>
      <?php else: foreach ($vendas as $v): ?>
        <tr><td>#<?= $v['id_venda'] ?></td><td><?= e($v['cliente']) ?></td>
        <td><?= dataBR($v['data_venda']) ?></td><td><?= money($v['total']) ?></td>
        <td><span class="badge badge-ok"><?= e($v['status']) ?></span></td></tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>