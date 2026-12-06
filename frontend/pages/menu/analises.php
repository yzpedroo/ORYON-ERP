
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION['usuario']['id_usuario']) ||
    !isset($_SESSION['empresa']['id_empresa'])
) {
    header('Location: ../../login.php');
    exit;
}

require_once __DIR__ . '/../../../backend/controllers/AnalisesController.php';

$controller = new AnalisesController();

$idEmpresa = (int) $_SESSION['empresa']['id_empresa'];

function escaparAnalises($valor)
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

function moedaAnalises($valor)
{
    return 'R$ ' . number_format((float) $valor, 2, ',', '.');
}

$erro = '';

try {
    $indicadores = $controller->obterIndicadores($idEmpresa);
    $financeiro = $controller->obterResumoFinanceiro($idEmpresa);
    $vendasMensais = $controller->obterVendasMensais($idEmpresa);
    $produtosMaisVendidos = $controller->obterProdutosMaisVendidos($idEmpresa);
    $estoque = $controller->obterSituacaoEstoque($idEmpresa);
    $produtosEstoqueBaixo = $controller->obterProdutosEstoqueBaixo($idEmpresa);

} catch (PDOException $e) {
    $erro = 'Não foi possível carregar os dados das análises.';
    
    $indicadores = [
        'faturamento' => 0,
        'total_vendas' => 0,
        'total_compras' => 0,
        'total_produtos' => 0
    ];

    $financeiro = [
        'entradas' => 0,
        'saidas' => 0,
        'saldo' => 0
    ];

    $vendasMensais = [];
    $produtosMaisVendidos = [];

    $estoque = [
        'total_produtos' => 0,
        'estoque_baixo' => 0,
        'estoque_normal' => 0
    ];

    $produtosEstoqueBaixo = [];
}

// Organizar os últimos seis meses, inclusive os meses sem vendas
$vendasPorMes = [];

foreach ($vendasMensais as $venda) {
    $chave = date('Y-m', strtotime($venda['mes']));
    $vendasPorMes[$chave] = (float) $venda['total'];
}

$grafico = [];

for ($i = 5; $i >= 0; $i--) {
    $data = new DateTime('first day of this month');
    $data->modify("-{$i} months");

    $chave = $data->format('Y-m');

    $grafico[] = [
        'mes' => $data->format('m/Y'),
        'total' => $vendasPorMes[$chave] ?? 0
    ];
}

$maiorVendaMensal = 0;

foreach ($grafico as $item) {
    if ($item['total'] > $maiorVendaMensal) {
        $maiorVendaMensal = $item['total'];
    }
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Análises | Oryon ERP</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="../../styles/analises.css">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0">
</head>

<body>

    <!-- Navbar -->
    <nav class="site-nav">
        <button class="sidebar-toggle">
            <span class="material-symbols-rounded">menu</span>
        </button>
    </nav>

    <div class="container">

        <?php include __DIR__ . "/menu.php"; ?>

        <!-- Conteúdo principal -->
        <div class="main-content">

            <div class="analises">

                <!-- Cabeçalho -->
                <header class="analises-header">

                    <div>
                        <span class="analises-etiqueta">VISÃO GERAL</span>
                        <h1>Análises</h1>
                        <p>Acompanhe o desempenho e os resultados da sua empresa.</p>
                    </div>

                    <div class="analises-periodo">
                        <span class="material-symbols-rounded">calendar_month</span>
                        <span>Visão geral</span>
                    </div>

                </header>

                <?php if ($erro): ?>
                    <div class="analises-aviso" style="margin-bottom: 20px;">
                        <span class="material-symbols-rounded">warning</span>
                        <p><?= escaparAnalises($erro) ?></p>
                    </div>
                <?php endif; ?>

                <!-- Indicadores -->
                <section class="analises-indicadores">

                    <article class="analises-card">

                        <div class="analises-card-topo">
                            <span>Faturamento</span>
                            <span class="material-symbols-rounded">payments</span>
                        </div>

                        <strong>
                            <?= moedaAnalises($indicadores['faturamento']) ?>
                        </strong>

                        <small>Faturamento total em vendas concluídas</small>

                    </article>

                    <article class="analises-card">

                        <div class="analises-card-topo">
                            <span>Vendas realizadas</span>
                            <span class="material-symbols-rounded">shopping_cart</span>
                        </div>

                        <strong>
                            <?= (int) $indicadores['total_vendas'] ?>
                        </strong>

                        <small>Vendas concluídas</small>

                    </article>

                    <article class="analises-card">

                        <div class="analises-card-topo">
                            <span>Compras realizadas</span>
                            <span class="material-symbols-rounded">inventory</span>
                        </div>

                        <strong>
                            <?= (int) $indicadores['total_compras'] ?>
                        </strong>

                        <small>Compras concluídas</small>

                    </article>

                    <article class="analises-card">

                        <div class="analises-card-topo">
                            <span>Produtos cadastrados</span>
                            <span class="material-symbols-rounded">package_2</span>
                        </div>

                        <strong>
                            <?= (int) $indicadores['total_produtos'] ?>
                        </strong>

                        <small>Produtos registrados na empresa</small>

                    </article>

                </section>

                <!-- Gráficos -->
                <section class="analises-graficos">

                    <!-- Desempenho de vendas -->
                    <article class="analises-painel">

                        <div class="analises-painel-header">

                            <div>
                                <h2>Desempenho de vendas</h2>
                                <p>Faturamento mensal dos últimos seis meses.</p>
                            </div>

                            <span class="material-symbols-rounded">show_chart</span>

                        </div>

                        <div style="min-height: 230px; display: flex; align-items: flex-end; justify-content: space-around; gap: 12px; padding: 15px 5px 5px;">

                            <?php foreach ($grafico as $item): ?>

                                <?php
                                    $altura = $maiorVendaMensal > 0
                                        ? ($item['total'] / $maiorVendaMensal) * 150
                                        : 5;

                                    $altura = max(5, $altura);
                                ?>

                                <div style="flex: 1; min-width: 0; display: flex; flex-direction: column; align-items: center; justify-content: flex-end; gap: 9px; height: 210px;">

                                    <small style="font-size: 0.70rem; text-align: center; overflow-wrap: anywhere;">
                                        <?= $item['total'] > 0 ? escaparAnalises(moedaAnalises($item['total'])) : '—' ?>
                                    </small>

                                    <div
                                        title="<?= escaparAnalises(moedaAnalises($item['total'])) ?>"
                                        style="width: 70%; max-width: 55px; height: <?= $altura ?>px; min-height: 5px; background: #ffffff; border-radius: 7px 7px 0 0; transition: height 0.3s ease;"
                                    ></div>

                                    <small style="font-size: 0.75rem;">
                                        <?= escaparAnalises($item['mes']) ?>
                                    </small>

                                </div>

                            <?php endforeach; ?>

                        </div>

                    </article>

                    <!-- Resumo financeiro -->
                    <article class="analises-painel">

                        <div class="analises-painel-header">

                            <div>
                                <h2>Resumo financeiro</h2>
                                <p>Comparação entre entradas e saídas.</p>
                            </div>

                            <span class="material-symbols-rounded">account_balance_wallet</span>

                        </div>

                        <div class="analises-financeiro">

                            <div class="analises-financeiro-item">

                                <span class="analises-ponto entrada"></span>

                                <div>
                                    <small>Entradas</small>

                                    <strong>
                                        <?= moedaAnalises($financeiro['entradas']) ?>
                                    </strong>
                                </div>

                            </div>

                            <div class="analises-financeiro-item">

                                <span class="analises-ponto saida"></span>

                                <div>
                                    <small>Saídas</small>

                                    <strong>
                                        <?= moedaAnalises($financeiro['saidas']) ?>
                                    </strong>
                                </div>

                            </div>

                            <div class="analises-saldo">

                                <span>Saldo</span>

                                <strong>
                                    <?= moedaAnalises($financeiro['saldo']) ?>
                                </strong>

                            </div>

                            <small style="color: #ffffff;">
                                Saídas consideram compras concluídas e despesas pagas.
                            </small>

                        </div>

                    </article>

                </section>

                <!-- Produtos e estoque -->
                <section class="analises-detalhes">

                    <!-- Produtos mais vendidos -->
                    <article class="analises-painel">

                        <div class="analises-painel-header">

                            <div>
                                <h2>Produtos mais vendidos</h2>
                                <p>Produtos com maior volume de vendas.</p>
                            </div>

                            <span class="material-symbols-rounded">trending_up</span>

                        </div>

                        <?php if (empty($produtosMaisVendidos)): ?>

                            <div class="analises-lista-vazia">
                                <span class="material-symbols-rounded">inventory_2</span>
                                <p>Nenhuma venda de produtos concluída até o momento.</p>
                            </div>

                        <?php else: ?>

                            <div style="display: flex; flex-direction: column; gap: 17px;">

                                <?php foreach ($produtosMaisVendidos as $index => $produto): ?>

                                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; border-bottom: 1px solid rgba(255,255,255,0.2); padding-bottom: 13px;">

                                        <div style="display: flex; align-items: center; gap: 12px; min-width: 0;">

                                            <span style="font-weight: 700; font-size: 0.9rem;">
                                                <?= $index + 1 ?>º
                                            </span>

                                            <div style="min-width: 0;">

                                                <strong style="font-size: 0.9rem; overflow-wrap: anywhere;">
                                                    <?= escaparAnalises($produto['nome']) ?>
                                                </strong>

                                                <small style="display: block; margin-top: 5px; color: #ffffff;">
                                                    <?= (int) $produto['quantidade_vendida'] ?> unidades vendidas
                                                </small>

                                            </div>

                                        </div>

                                        <strong style="font-size: 0.85rem; white-space: nowrap;">
                                            <?= moedaAnalises($produto['total_vendido']) ?>
                                        </strong>

                                    </div>

                                <?php endforeach; ?>

                            </div>

                        <?php endif; ?>

                    </article>

                    <!-- Situação do estoque -->
                    <article class="analises-painel">

                        <div class="analises-painel-header">

                            <div>
                                <h2>Situação do estoque</h2>
                                <p>Acompanhamento dos produtos cadastrados.</p>
                            </div>

                            <span class="material-symbols-rounded">warehouse</span>

                        </div>

                        <div class="analises-financeiro">

                            <div class="analises-financeiro-item">

                                <span class="analises-ponto entrada"></span>

                                <div>
                                    <small>Estoque normal</small>

                                    <strong>
                                        <?= (int) $estoque['estoque_normal'] ?> produtos
                                    </strong>
                                </div>

                            </div>

                            <div class="analises-financeiro-item">

                                <span class="analises-ponto saida"></span>

                                <div>
                                    <small>Estoque baixo ou no limite</small>

                                    <strong>
                                        <?= (int) $estoque['estoque_baixo'] ?> produtos
                                    </strong>
                                </div>

                            </div>

                            <div class="analises-saldo">

                                <span>Total de produtos ativos</span>

                                <strong>
                                    <?= (int) $estoque['total_produtos'] ?>
                                </strong>

                            </div>

                        </div>

                        <?php if (!empty($produtosEstoqueBaixo)): ?>

                            <div style="margin-top: 22px;">

                                <strong style="font-size: 0.9rem;">
                                    Atenção: produtos para reposição
                                </strong>

                                <div style="display: flex; flex-direction: column; gap: 12px; margin-top: 15px;">

                                    <?php foreach ($produtosEstoqueBaixo as $produto): ?>

                                        <div style="display: flex; justify-content: space-between; gap: 10px; font-size: 0.82rem;">

                                            <span style="overflow-wrap: anywhere;">
                                                <?= escaparAnalises($produto['nome']) ?>
                                            </span>

                                            <strong style="white-space: nowrap;">
                                                <?= (int) $produto['estoque_atual'] ?>
                                                / <?= (int) $produto['estoque_minimo'] ?>
                                            </strong>

                                        </div>

                                    <?php endforeach; ?>

                                </div>

                            </div>

                        <?php elseif ((int) $estoque['total_produtos'] > 0): ?>

                            <div class="analises-lista-vazia" style="min-height: 100px;">
                                <span class="material-symbols-rounded">check_circle</span>
                                <p>Todos os produtos estão acima do estoque mínimo.</p>
                            </div>

                        <?php else: ?>

                            <div class="analises-lista-vazia" style="min-height: 100px;">
                                <span class="material-symbols-rounded">inventory_2</span>
                                <p>Nenhum produto ativo cadastrado.</p>
                            </div>

                        <?php endif; ?>

                    </article>

                </section>


            </div>

        </div>

    </div>

    <script src="script.js" defer></script>

</body>
</html>
