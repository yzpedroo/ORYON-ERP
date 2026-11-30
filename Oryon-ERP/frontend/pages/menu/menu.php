
<?php
$paginaAtual = basename($_SERVER['PHP_SELF']);
?>

<aside class="sidebar">

    <!-- Sidebar header -->
    <div class="sidebar-header">
        <img src="../../assets/oryon-favicon-48.png"
             alt="Oryon"
             class="header-logo">

        <button type="button" class="sidebar-toggle" aria-label="Recolher ou expandir menu">
            <span class="material-symbols-rounded">chevron_left</span>
        </button>
    </div>

    <div class="sidebar-content">

        <!-- Search Form -->
        <form action="#" class="search-form">
            <span class="material-symbols-rounded">search</span>
            <input type="search" placeholder="Pesquisar...">
        </form>

        <!-- Sidebar Menu -->
        <ul class="menu-list">

            <li class="menu-item">
                <a href="index.php"
                   class="menu-link <?= $paginaAtual === 'index.php' ? 'active' : '' ?>">
                    <span class="material-symbols-rounded">dashboard</span>
                    <span class="menu-label">Início</span>
                </a>
            </li>

            <li class="menu-item">
                <a href="analises.php"
                   class="menu-link <?= $paginaAtual === 'analises.php' ? 'active' : '' ?>">
                    <span class="material-symbols-rounded">analytics</span>
                    <span class="menu-label">Análises</span>
                </a>
            </li>

            <li class="menu-item">
                <a href="despesas.php"
                   class="menu-link <?= $paginaAtual === 'despesas.php' ? 'active' : '' ?>">
                    <span class="material-symbols-rounded">payments</span>
                    <span class="menu-label">Despesas</span>
                </a>
            </li>

            <li class="menu-item">
                <a href="fornecedores.php"
                   class="menu-link <?= $paginaAtual === 'fornecedores.php' ? 'active' : '' ?>">
                    <span class="material-symbols-rounded">local_shipping</span>
                    <span class="menu-label">Fornecedores</span>
                </a>
            </li>

            <li class="menu-item">
                <a href="produtos.php"
                   class="menu-link <?= $paginaAtual === 'produtos.php' ? 'active' : '' ?>">
                    <span class="material-symbols-rounded">inventory_2</span>
                    <span class="menu-label">Produtos</span>
                </a>
            </li>

            <li class="menu-item">
                <a href="vendas.php"
                   class="menu-link <?= $paginaAtual === 'vendas.php' ? 'active' : '' ?>">
                    <span class="material-symbols-rounded">shopping_cart</span>
                    <span class="menu-label">Vendas</span>
                </a>
            </li>

            <li class="menu-item">
                <a href="usucli.php"
                   class="menu-link <?= $paginaAtual === 'usucli.php' ? 'active' : '' ?>">
                    <span class="material-symbols-rounded">group</span>
                    <span class="menu-label">Usuários &amp; Clientes</span>
                </a>
            </li>

            <li class="menu-item">
                <a href="empresas.php"
                   class="menu-link <?= $paginaAtual === 'empresas.php' ? 'active' : '' ?>">
                    <span class="material-symbols-rounded">business</span>
                    <span class="menu-label">Outras empresas</span>
                </a>
            </li>

            <li class="menu-item">
                <a href="configs.php"
                   class="menu-link <?= $paginaAtual === 'configs.php' ? 'active' : '' ?>">
                    <span class="material-symbols-rounded">settings</span>
                    <span class="menu-label">Configurações</span>
                </a>
            </li>

        </ul>
    </div>

    <!-- Sidebar Footer -->
    <div class="sidebar-footer">
        <button type="button" class="theme-toggle">
            <div class="theme-label">
                <span class="theme-icon material-symbols-rounded">dark_mode</span>
            </div>

            <div class="theme-toggle-track">
                <div class="theme-toggle-indicator"></div>
            </div>
        </button>
    </div>

</aside>
