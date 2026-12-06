<?php

session_start();

if (
    empty($_SESSION['usuario']['id_usuario']) ||
    empty($_SESSION['empresa']['id_empresa'])
) {
    header("Location: ../login/index.php");
    exit;
}

require_once __DIR__ . "/../../../backend/controllers/InicioController.php";

$nomeUsuario = $_SESSION['usuario']['nome'];
$nomeEmpresa = $_SESSION['empresa']['nome_empresa'];
$idEmpresa = $_SESSION['empresa']['id_empresa'];

$indicadores = [
    'produtos' => 0,
    'vendas' => 0,
    'clientes' => 0,
    'fornecedores' => 0
];

$vendasMensais = [];
$atividades = [];
$erroInicio = false;

try {
    $controller = new InicioController();

    $indicadoresBanco = $controller->obterIndicadores($idEmpresa);

    if ($indicadoresBanco) {
        $indicadores = $indicadoresBanco;
    }

    $vendasMensais = $controller->obterVendasMensais($idEmpresa);
    $atividades = $controller->obterAtividadesRecentes($idEmpresa);

} catch (PDOException $e) {
    $erroInicio = true;
}

function escaparInicio($valor)
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

function moedaInicio($valor)
{
    return 'R$ ' . number_format((float) $valor, 2, ',', '.');
}

/* Organiza os últimos seis meses, inclusive os meses sem vendas. */
$dadosGrafico = [];
$mesAtual = new DateTime('first day of this month');

for ($i = 5; $i >= 0; $i--) {
    $mes = clone $mesAtual;
    $mes->modify("-{$i} months");

    $chave = $mes->format('Y-m');

    $dadosGrafico[$chave] = [
        'nome' => $mes->format('M/Y'),
        'total' => 0
    ];
}

foreach ($vendasMensais as $venda) {
    $chave = $venda['mes'];

    if (isset($dadosGrafico[$chave])) {
        $dadosGrafico[$chave]['total'] = (float) $venda['total'];
    }
}

$maiorVenda = 0;

foreach ($dadosGrafico as $mes) {
    if ($mes['total'] > $maiorVenda) {
        $maiorVenda = $mes['total'];
    }
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Início | Oryon ERP</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="../../styles/shared.css">
    <link rel="stylesheet" href="../../styles/inicio.css">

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

            <!-- Boas-vindas -->
            <header class="inicio-header">
                <div>
                    <span class="inicio-etiqueta">PAINEL DE CONTROLE</span>

                    <h1 class="page-title">
                        Olá, <?php echo escaparInicio($nomeUsuario); ?>!
                    </h1>

                    <p class="page-subtitle">
                        Bem-vindo ao Oryon ERP. Confira o resumo da
                        <?php echo escaparInicio($nomeEmpresa); ?>.
                    </p>
                </div>

                <div class="inicio-data">
                    <span class="material-symbols-rounded">calendar_month</span>
                    <?php echo date('d/m/Y'); ?>
                </div>
            </header>

            <?php if ($erroInicio): ?>
                <p>
                    Não foi possível carregar todos os dados do painel.
                    Verifique a conexão com o banco de dados.
                </p>
            <?php endif; ?>

            <!-- Indicadores -->
            <section class="inicio-indicadores">

                <article class="inicio-card">
                    <div class="inicio-card-topo">
                        <span>Produtos</span>
                        <span class="material-symbols-rounded">inventory_2</span>
                    </div>

                    <strong>
                        <?php echo number_format((int) $indicadores['produtos'], 0, ',', '.'); ?>
                    </strong>

                    <small>Produtos cadastrados</small>
                </article>

                <article class="inicio-card">
                    <div class="inicio-card-topo">
                        <span>Vendas</span>
                        <span class="material-symbols-rounded">point_of_sale</span>
                    </div>

                    <strong>
                        <?php echo number_format((int) $indicadores['vendas'], 0, ',', '.'); ?>
                    </strong>

                    <small>Vendas registradas</small>
                </article>

                <article class="inicio-card">
                    <div class="inicio-card-topo">
                        <span>Clientes</span>
                        <span class="material-symbols-rounded">groups</span>
                    </div>

                    <strong>
                        <?php echo number_format((int) $indicadores['clientes'], 0, ',', '.'); ?>
                    </strong>

                    <small>Clientes cadastrados</small>
                </article>

                <article class="inicio-card">
                    <div class="inicio-card-topo">
                        <span>Fornecedores</span>
                        <span class="material-symbols-rounded">local_shipping</span>
                    </div>

                    <strong>
                        <?php echo number_format((int) $indicadores['fornecedores'], 0, ',', '.'); ?>
                    </strong>

                    <small>Fornecedores cadastrados</small>
                </article>

            </section>

            <!-- Painéis -->
            <section class="inicio-conteudo">

                <article class="inicio-painel">

                    <div class="inicio-painel-titulo">
                        <div>
                            <span class="inicio-etiqueta">VISÃO GERAL</span>
                            <h2>Desempenho da empresa</h2>
                        </div>

                        <span class="material-symbols-rounded">monitoring</span>
                    </div>

                    <div class="inicio-grafico">

                        <?php if ($maiorVenda <= 0): ?>

                            <span class="material-symbols-rounded">bar_chart</span>
                            <p>Ainda não existem vendas concluídas neste período.</p>

                        <?php else: ?>

                            <div style="display: flex; align-items: flex-end; justify-content: space-around; gap: 12px; width: 100%; min-height: 180px;">

                                <?php foreach ($dadosGrafico as $mes): ?>

                                    <?php
                                    $altura = $maiorVenda > 0
                                        ? ($mes['total'] / $maiorVenda) * 140
                                        : 0;

                                    if ($mes['total'] > 0 && $altura < 8) {
                                        $altura = 8;
                                    }
                                    ?>

                                    <div style="display: flex; flex-direction: column; align-items: center; justify-content: flex-end; gap: 8px; flex: 1; height: 180px;">

                                        <small style="font-size: 0.7rem; text-align: center;">
                                            <?php echo moedaInicio($mes['total']); ?>
                                        </small>

                                        <div
                                            title="<?php echo escaparInicio($mes['nome'] . ' - ' . moedaInicio($mes['total'])); ?>"
                                            style="width: 100%; max-width: 55px; height: <?php echo $altura; ?>px; min-height: 4px; background: var(--color-brand-soft); border-radius: 6px 6px 0 0;">
                                        </div>

                                        <small>
                                            <?php echo escaparInicio($mes['nome']); ?>
                                        </small>

                                    </div>

                                <?php endforeach; ?>

                            </div>

                            <p style="margin-top: 12px;">
                                Faturamento mensal dos últimos seis meses.
                            </p>

                        <?php endif; ?>

                    </div>

                </article>

                <article class="inicio-painel">

                    <div class="inicio-painel-titulo">
                        <div>
                            <span class="inicio-etiqueta">MOVIMENTAÇÕES</span>
                            <h2>Atividades recentes</h2>
                        </div>

                        <span class="material-symbols-rounded">history</span>
                    </div>

                    <?php if (empty($atividades)): ?>

                        <div class="inicio-atividade">
                            <span class="material-symbols-rounded">info</span>

                            <div>
                                <strong>Nenhuma movimentação</strong>
                                <p>As vendas e compras recentes aparecerão aqui.</p>
                            </div>
                        </div>

                    <?php else: ?>

                        <?php foreach ($atividades as $atividade): ?>

                            <div class="inicio-atividade">

                                <span class="material-symbols-rounded">
                                    <?php echo $atividade['tipo'] === 'Venda' ? 'point_of_sale' : 'shopping_cart'; ?>
                                </span>

                                <div>
                                    <strong>
                                        <?php echo escaparInicio($atividade['descricao']); ?>
                                    </strong>

                                    <p>
                                        <?php echo escaparInicio($atividade['tipo']); ?>
                                        ·
                                        <?php echo date('d/m/Y H:i', strtotime($atividade['data_atividade'])); ?>
                                        ·
                                        <?php echo moedaInicio($atividade['valor']); ?>
                                    </p>
                                </div>

                            </div>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </article>

            </section>

        </div>

    </div>

    <script src="script.js" defer></script>

</body>
</html>