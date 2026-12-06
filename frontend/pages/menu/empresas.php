
<?php
require_once __DIR__ . "/../../../backend/controllers/EmpresasController.php";
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Outras empresas | Oryon ERP</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="../../styles/empresas.css">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0">
</head>

<body>

    <nav class="site-nav">
        <button class="sidebar-toggle">
            <span class="material-symbols-rounded">menu</span>
        </button>
    </nav>

    <div class="container">

        <?php include __DIR__ . "/menu.php"; ?>

        <div class="main-content">

            <main class="outras-empresas">

                <!-- CABEÇALHO -->
                <header class="outras-empresas-header">
                    <div>

                        <span class="outras-empresas-etiqueta">
                            Diretório de empresas
                        </span>

                        <h1>Outras empresas</h1>

                        <p>
                            Consulte as informações das empresas cadastradas no Oryon.
                        </p>

                    </div>
                </header>

                <!-- PAINEL DE LISTAGEM -->
                <section class="outras-empresas-painel">

                    <div class="outras-empresas-painel-topo">

                        <div>

                            <h2>Empresas cadastradas</h2>

                            <p>
                                Visualize os dados e as informações de contato das empresas.
                            </p>

                        </div>

                        <!-- BUSCA -->
                        <form method="GET" action="" class="outras-empresas-busca">

                            <span class="material-symbols-rounded">search</span>

                            <input
                                type="text"
                                name="busca"
                                placeholder="Buscar empresa..."
                                aria-label="Buscar empresa"
                                value="<?= htmlspecialchars($busca, ENT_QUOTES, 'UTF-8') ?>"
                            >

                        </form>

                    </div>

                    <!-- TABELA -->
                    <div class="outras-empresas-tabela-container">

                        <table class="outras-empresas-tabela">

                            <thead>
                                <tr>
                                    <th>Empresa</th>
                                    <th>Proprietário</th>
                                    <th>CNPJ</th>
                                    <th>Cidade</th>
                                    <th>Contato</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if (!empty($erroEmpresas)): ?>

                                    <tr>
                                        <td colspan="5" class="outras-empresas-vazio">

                                            <span class="material-symbols-rounded">
                                                error
                                            </span>

                                            <strong>Não foi possível carregar as empresas</strong>

                                            <p>
                                                <?= htmlspecialchars($erroEmpresas, ENT_QUOTES, 'UTF-8') ?>
                                            </p>

                                        </td>
                                    </tr>

                                <?php elseif (empty($empresas)): ?>

                                    <tr>
                                        <td colspan="5" class="outras-empresas-vazio">

                                            <span class="material-symbols-rounded">
                                                apartment
                                            </span>

                                            <strong>Nenhuma empresa para exibir</strong>

                                            <p>
                                                <?php if ($busca !== ""): ?>
                                                    Nenhuma empresa foi encontrada para essa pesquisa.
                                                <?php else: ?>
                                                    As empresas cadastradas aparecerão aqui.
                                                <?php endif; ?>
                                            </p>

                                        </td>
                                    </tr>

                                <?php else: ?>

                                    <?php foreach ($empresas as $empresa): ?>

                                        <tr>

                                            <td>
                                                <?= htmlspecialchars($empresa["nome_empresa"] ?? "", ENT_QUOTES, 'UTF-8') ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($empresa["proprietarios"] ?? "Não informado", ENT_QUOTES, 'UTF-8') ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($empresa["cnpj"] ?? "", ENT_QUOTES, 'UTF-8') ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($empresa["cidade"] ?? "Não informado", ENT_QUOTES, 'UTF-8') ?>
                                            </td>

                                            <td>
                                                <div>
                                                    <?= htmlspecialchars($empresa["email"] ?? "", ENT_QUOTES, 'UTF-8') ?>
                                                </div>

                                                <div>
                                                    <?= htmlspecialchars($empresa["telefone"] ?? "", ENT_QUOTES, 'UTF-8') ?>
                                                </div>
                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </section>

            </main>

        </div>
    </div>

    <script src="script.js" defer></script>

</body>
</html>
