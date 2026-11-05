<?php $pagina = basename($_SERVER['PHP_SELF']); ?>
<aside class="sidebar">
  <div class="sidebar-brand">
    <span class="logo-box">◆</span>
    <span>Oryon<span class="brand-light"> | ERP</span></span>
  </div>
  <ul class="sidebar-nav">
    <li><a href="dashboard.php" class="<?= $pagina==='dashboard.php'?'active':'' ?>"><span class="ico">▦</span> Dashboard</a></li>
    <li><a href="produtos.php" class="<?= $pagina==='produtos.php'?'active':'' ?>"><span class="ico">▣</span> Produtos</a></li>
    <li><a href="clientes.php" class="<?= $pagina==='clientes.php'?'active':'' ?>"><span class="ico">☺</span> Clientes</a></li>
    <li><a href="fornecedores.php" class="<?= $pagina==='fornecedores.php'?'active':'' ?>"><span class="ico">⛬</span> Fornecedores</a></li>
    <li><a href="compras.php" class="<?= $pagina==='compras.php'?'active':'' ?>"><span class="ico">⤓</span> Compras</a></li>
    <li><a href="vendas.php" class="<?= $pagina==='vendas.php'?'active':'' ?>"><span class="ico">⤒</span> Vendas</a></li>
    <li><a href="financeiro.php" class="<?= $pagina==='financeiro.php'?'active':'' ?>"><span class="ico">₽</span> Financeiro</a></li>
    <li><a href="relatorios.php" class="<?= $pagina==='relatorios.php'?'active':'' ?>"><span class="ico">☷</span> Relatórios</a></li>
  </ul>
  <div class="sidebar-user">
    <span class="u-name"><?= e($_SESSION['usuario_nome'] ?? 'Usuário') ?></span>
    <span class="u-mail"><?= e($_SESSION['usuario_email'] ?? '') ?></span>
    <a href="logout.php" class="btn-logout">Sair</a>
  </div>
</aside>