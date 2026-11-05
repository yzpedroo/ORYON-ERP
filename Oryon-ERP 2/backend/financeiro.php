<?php
require_once __DIR__ . '/includes/header.php';
$pdo = getPDO();

$totalVendas  = $pdo->query("SELECT COALESCE(SUM(total),0) FROM vendas")->fetchColumn();
$totalCompras = $pdo->query("SELECT COALESCE(SUM(total),0) FROM compras")->fetchColumn();

// Lucro bruto: soma de (preco_venda - preco_custo) * qtd de cada venda
$lucroBruto = $pdo->query("
  SELECT COALESCE(SUM((vp.preco_unitario - p.preco_custo) * vp.quantidade), 0)
  FROM vendas_produtos vp JOIN produtos p ON p.id_produto = vp.id_produto
")->fetchColumn();

$totalDespesas = $pdo->query("SELECT COALESCE(SUM(valor),0) FROM despesas")->fetchColumn();
$lucroLiquido  = $lucroBruto - $totalDespesas;

// Despesas
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrfCheck();
    $pdo->prepare("INSERT INTO despesas (id_usuario,descricao,categoria,valor,data_despesa,data_vencimento,status) VALUES (?,?,?,?,?,?,?)")
        ->execute([$_SESSION['usuario_id'],$_POST['descricao'],$_POST['categoria'],$_POST['valor'],
                   $_POST['data_despesa'],$_POST['data_vencimento'] ?: null,$_POST['status']]);
    header('Location: financeiro.php'); exit;
}
if (isset($_GET['excluir'])) {
    $pdo->prepare("DELETE FROM despesas WHERE id_despesa=?")->execute([(int)$_GET['excluir']]);
    header('Location: financeiro.php'); exit;
}
$despesas = $pdo->query("SELECT * FROM despesas ORDER BY id_despesa DESC LIMIT 30")->fetchAll();
include __DIR__ . '/includes/sidebar.php';
?>
<main class="main-content">
  <h1 class="page-title">Financeiro</h1>
  <p class="page-sub">Resultados e despesas</p>

  <div class="row-cards">
    <div class="card-stat"><div class="icon" style="background:#e4f2ed;color:#1e7a5c">↑</div>
      <h3><?= money($totalVendas) ?></h3><p>Receita total</p></div>
    <div class="card-stat"><div class="icon" style="background:#f2e4e4;color:#b33b3b">↓</div>
      <h3><?= money($totalCompras) ?></h3><p>Gastos com compras</p></div>
    <div class="card-stat"><div class="icon" style="background:#ede4f2;color:var(--purple)">◈</div>
      <h3><?= money($lucroBruto) ?></h3><p>Lucro bruto</p></div>
    <div class="card-stat"><div class="icon" style="background:#f2ede4;color:#a67c1e">≈</div>
      <h3 style="color:<?= $lucroLiquido>=0?'#1e7a5c':'#b33b3b' ?>"><?= money($lucroLiquido) ?></h3>
      <p>Lucro líquido</p></div>
  </div>

  <div class="split">
    <div class="card-table">
      <h5>Nova despesa</h5>
      <form method="POST">
        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
        <div class="form-group"><label>Descrição</label>
          <input name="descricao" class="input-oryon" required></div>
        <div class="form-group"><label>Categoria</label>
          <input name="categoria" class="input-oryon" placeholder="Água, luz, aluguel..."></div>
        <div class="form-group"><label>Valor</label>
          <input type="number" step="0.01" name="valor" class="input-oryon" required></div>
        <div class="row-2">
          <div class="form-group"><label>Data</label>
            <input type="date" name="data_despesa" class="input-oryon" required value="<?= date('Y-m-d') ?>"></div>
          <div class="form-group"><label>Vencimento</label>
            <input type="date" name="data_vencimento" class="input-oryon"></div>
        </div>
        <div class="form-group"><label>Status</label>
          <select name="status" class="input-oryon">
            <option value="pendente">Pendente</option>
            <option value="paga">Paga</option>
          </select></div>
        <button class="btn-oryon" style="width:100%;justify-content:center;">Lançar despesa</button>
      </form>
    </div>
    <div class="card-table">
      <h5>Despesas</h5>
      <table class="tbl">
        <thead><tr><th>#</th><th>Descrição</th><th>Valor</th><th>Venc.</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php if (!$despesas): ?><tr><td colspan="6" class="empty">Nenhuma despesa lançada.</td></tr>
        <?php else: foreach ($despesas as $d): ?>
          <tr><td><?= $d['id_despesa'] ?></td><td><?= e($d['descricao']) ?></td>
            <td><?= money($d['valor']) ?></td><td><?= dataBR($d['data_vencimento']) ?></td>
            <td><span class="badge <?= $d['status']==='paga'?'badge-ok':'badge-warn' ?>"><?= e($d['status']) ?></span></td>
            <td><a href="?excluir=<?= $d['id_despesa'] ?>" class="btn-danger" onclick="return confirm('Excluir?')">x</a></td></tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>