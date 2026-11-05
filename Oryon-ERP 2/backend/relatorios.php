<?php
require_once __DIR__ . '/includes/header.php';
$pdo = getPDO();

$ini = $_GET['ini'] ?? date('Y-m-01');
$fim = $_GET['fim'] ?? date('Y-m-d');
$tipo = $_GET['tipo'] ?? 'vendas';

$dados = [];
if ($tipo === 'vendas') {
    $stmt = $pdo->prepare("SELECT v.id_venda AS id, c.nome AS pessoa, v.data_venda AS data, v.total FROM vendas v JOIN clientes c ON c.id_cliente=v.id_cliente WHERE v.data_venda BETWEEN ? AND ? ORDER BY v.data_venda DESC");
} elseif ($tipo === 'compras') {
    $stmt = $pdo->prepare("SELECT cm.id_compra AS id, f.nome AS pessoa, cm.data_compra AS data, cm.total FROM compras cm JOIN fornecedores f ON f.id_fornecedor=cm.id_fornecedor WHERE cm.data_compra BETWEEN ? AND ? ORDER BY cm.data_compra DESC");
} else {
    $stmt = $pdo->prepare("SELECT p.id_produto AS id, p.nome AS pessoa, p.data_criacao AS data, p.estoque_atual AS total FROM produtos p ORDER BY p.estoque_atual ASC");
}
$stmt->execute($tipo==='estoque' ? [] : [$ini, $fim]);
$dados = $stmt->fetchAll();
$soma = array_sum(array_column($dados, 'total'));
include __DIR__ . '/includes/sidebar.php';
?>
<main class="main-content">
  <h1 class="page-title">Relatórios</h1>
  <p class="page-sub">Filtre por tipo e período</p>

  <div class="card-table">
    <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:end;">
      <div class="form-group" style="margin:0;min-width:160px;"><label>Tipo</label>
        <select name="tipo" class="input-oryon">
          <option value="vendas"   <?= $tipo==='vendas'?'selected':'' ?>>Vendas</option>
          <option value="compras"  <?= $tipo==='compras'?'selected':'' ?>>Compras</option>
          <option value="estoque"  <?= $tipo==='estoque'?'selected':'' ?>>Estoque</option>
        </select></div>
      <div class="form-group" style="margin:0;"><label>Início</label>
        <input type="date" name="ini" class="input-oryon" value="<?= e($ini) ?>"></div>
      <div class="form-group" style="margin:0;"><label>Fim</label>
        <input type="date" name="fim" class="input-oryon" value="<?= e($fim) ?>"></div>
      <button class="btn-oryon">Filtrar</button>
    </form>
  </div>

  <div class="card-table">
    <h5>Total: <?= money($soma) ?></h5>
    <table class="tbl">
      <thead>
        <tr><th>#</th><th><?= $tipo==='estoque'?'Produto':'Pessoa' ?></th>
          <th><?= $tipo==='estoque'?'Atualização':'Data' ?></th>
          <th><?= $tipo==='estoque'?'Estoque':'Total' ?></th></tr>
      </thead>
      <tbody>
      <?php if (!$dados): ?><tr><td colspan="4" class="empty">Nenhum registro encontrado.</td></tr>
      <?php else: foreach ($dados as $d): ?>
        <tr><td><?= $d['id'] ?></td><td><?= e($d['pessoa']) ?></td>
          <td><?= dataBR($d['data']) ?></td>
          <td><?= $tipo==='estoque' ? $d['total'].' un.' : money($d['total']) ?></td></tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>