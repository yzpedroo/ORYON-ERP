<?php

require_once __DIR__ . "/../../../backend/controllers/VendasController.php";

function escaparVenda($valor): string
{
    return htmlspecialchars(
        (string) ($valor ?? ""),
        ENT_QUOTES,
        "UTF-8"
    );
}

$produtosFormulario = $rascunhoVenda["id_produto"] ?? [""];
$quantidadesFormulario = $rascunhoVenda["quantidade"] ?? [""];

$modoEdicao = !empty($vendaEdicao);
$idVendaAtual = $rascunhoVenda["id_venda"] ?? "";

$totalVenda = 0;

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Vendas | Oryon ERP</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="../../styles/vendas.css">

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0">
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

            <div class="vendas">

                <!-- CABEÇALHO -->
                <header class="vendas-header">
                    <div>
                        <span class="vendas-etiqueta">GERENCIAMENTO</span>
                        <h1>Vendas</h1>
                        <p>Registre e acompanhe as vendas da sua empresa.</p>
                    </div>
                </header>

                <?php if (!empty($mensagemVenda)): ?>
                    <div class="vendas-mensagem <?= escaparVenda($mensagemVenda["tipo"]) ?>">
                        <?= escaparVenda($mensagemVenda["texto"]) ?>
                    </div>
                <?php endif; ?>

                <!-- FORMULÁRIO DE VENDA -->
                <section class="vendas-painel">

                    <div class="vendas-painel-titulo">
                        <h2>
                            <?= $modoEdicao ? "Editar venda #" . (int) $idVendaAtual : "Registrar venda" ?>
                        </h2>

                        <p>
                            <?= $modoEdicao
                                ? "Altere os dados e os produtos desta venda."
                                : "Informe os dados da venda e os produtos vendidos." ?>
                        </p>
                    </div>

                    <form
                        method="POST"
                        action="vendas.php<?= $modoEdicao ? "?editar=" . (int) $idVendaAtual : "" ?>">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= escaparVenda($_SESSION["csrf_vendas"]) ?>">

                        <input
                            type="hidden"
                            name="id_venda"
                            value="<?= escaparVenda($idVendaAtual) ?>">

                        <!-- DADOS DA VENDA -->
                        <div class="vendas-subtitulo">
                            <h3>Dados da venda</h3>
                        </div>

                        <div class="vendas-form-grid">

                            <div class="vendas-campo">
                                <label for="id_cliente">Cliente</label>

                                <select id="id_cliente" name="id_cliente" required>
                                    <option value="">Selecione um cliente</option>

                                    <?php foreach ($clientes as $cliente): ?>
                                        <option
                                            value="<?= (int) $cliente["id_cliente"] ?>"
                                            <?= (
                                                (string) ($rascunhoVenda["id_cliente"] ?? "") ===
                                                (string) $cliente["id_cliente"]
                                            ) ? "selected" : "" ?>>

                                            <?= escaparVenda($cliente["nome"]) ?>

                                        </option>
                                    <?php endforeach; ?>

                                </select>
                            </div>

                            <div class="vendas-campo">
                                <label for="data_venda">Data da venda</label>

                                <input
                                    type="date"
                                    id="data_venda"
                                    name="data_venda"
                                    value="<?= escaparVenda($rascunhoVenda["data_venda"] ?? date("Y-m-d")) ?>"
                                    required>
                            </div>

                            <div class="vendas-campo">
                                <label for="status">Status da venda</label>

                                <select id="status" name="status" required>

                                    <option
                                        value="pendente"
                                        <?= ($rascunhoVenda["status"] ?? "") === "pendente" ? "selected" : "" ?>>
                                        Pendente
                                    </option>

                                    <option
                                        value="concluida"
                                        <?= ($rascunhoVenda["status"] ?? "") === "concluida" ? "selected" : "" ?>>
                                        Concluída
                                    </option>

                                    <option
                                        value="cancelada"
                                        <?= ($rascunhoVenda["status"] ?? "") === "cancelada" ? "selected" : "" ?>>
                                        Cancelada
                                    </option>

                                </select>
                            </div>

                        </div>

                        <!-- PRODUTOS DA VENDA -->
                        <div class="vendas-subtitulo vendas-subtitulo-produtos">
                            <h3>Produtos da venda</h3>
                            <p>Selecione os produtos e informe as quantidades e valores.</p>
                        </div>

                        <div class="vendas-produtos-lista">

                            <?php for ($i = 0; $i < $quantidadeCampos; $i++): ?>

                                <?php

                                $idProdutoSelecionado = $produtosFormulario[$i] ?? "";
                                $quantidadeSelecionada = $quantidadesFormulario[$i] ?? "";

                                $precoUnitario = 0;

                                foreach ($produtosDisponiveis as $produtoDisponivel) {

                                    if (
                                        (string) $produtoDisponivel["id_produto"] ===
                                        (string) $idProdutoSelecionado
                                    ) {
                                        $precoUnitario = (float) $produtoDisponivel["preco_venda"];
                                        break;
                                    }
                                }

                                $subtotal = $precoUnitario * (int) $quantidadeSelecionada;
                                $totalVenda += $subtotal;

                                ?>

                                <div class="vendas-produto-item">

                                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 14px;">

                                        <span class="vendas-produto-numero" style="margin-bottom: 0;">
                                            Produto <?= $i + 1 ?>
                                        </span>

                                        <button
                                            type="submit"
                                            name="remover_indice"
                                            value="<?= $i ?>"
                                            formnovalidate
                                            class="vendas-acao excluir">

                                            Remover

                                        </button>

                                    </div>

                                    <div class="vendas-form-grid">

                                        <div class="vendas-campo">
                                            <label for="produto_<?= $i ?>">Produto</label>

                                            <select
                                                id="produto_<?= $i ?>"
                                                name="id_produto[]"
                                                required>

                                                <option value="">Selecione um produto</option>

                                                <?php foreach ($produtosDisponiveis as $produto): ?>

                                                    <?php

                                                    $produtoAtivo = in_array(
                                                        $produto["ativo"],
                                                        [true, 1, "1", "t", "true"],
                                                        true
                                                    );

                                                    $produtoSelecionado = (
                                                        (string) $idProdutoSelecionado ===
                                                        (string) $produto["id_produto"]
                                                    );

                                                    ?>

                                                    <?php if ($produtoAtivo || $produtoSelecionado): ?>

                                                        <option
                                                            value="<?= (int) $produto["id_produto"] ?>"
                                                            <?= $produtoSelecionado ? "selected" : "" ?>>

                                                            <?= escaparVenda($produto["nome"]) ?>
                                                            — R$ <?= number_format(
                                                                (float) $produto["preco_venda"],
                                                                2,
                                                                ",",
                                                                "."
                                                            ) ?>
                                                            (Estoque: <?= (int) $produto["estoque_atual"] ?>)

                                                            <?= !$produtoAtivo ? " — Inativo" : "" ?>

                                                        </option>

                                                    <?php endif; ?>

                                                <?php endforeach; ?>

                                            </select>
                                        </div>

                                        <div class="vendas-campo">
                                            <label for="quantidade_<?= $i ?>">Quantidade</label>

                                            <input
                                                type="number"
                                                id="quantidade_<?= $i ?>"
                                                name="quantidade[]"
                                                min="1"
                                                step="1"
                                                placeholder="0"
                                                value="<?= escaparVenda($quantidadeSelecionada) ?>"
                                                required>
                                        </div>

                                        <div class="vendas-campo">
                                            <label>Preço unitário (R$)</label>

                                            <input
                                                type="text"
                                                value="<?= number_format($precoUnitario, 2, ",", ".") ?>"
                                                readonly>
                                        </div>

                                    </div>

                                    <div class="vendas-campo" style="margin-top: 15px;">
                                        <label>Subtotal</label>

                                        <input
                                            type="text"
                                            value="R$ <?= number_format($subtotal, 2, ",", ".") ?>"
                                            readonly>
                                    </div>

                                </div>

                            <?php endfor; ?>

                        </div>

                        <!-- ADICIONAR PRODUTO -->
                        <button
                            type="submit"
                            name="acao"
                            value="adicionar_produto"
                            formnovalidate
                            class="vendas-btn vendas-btn-secundario"
                            style="margin-top: 18px;">

                            + Adicionar produto

                        </button>

                        <!-- TOTAL -->
                        <div class="vendas-total" style="display: flex; justify-content: space-between; align-items: center; margin-top: 25px; padding: 18px; border-radius: 8px; background: rgba(255, 255, 255, 0.10);">

                            <strong>Total da venda:</strong>

                            <span style="font-size: 18px; font-weight: 700;">
                                R$ <?= number_format($totalVenda, 2, ",", ".") ?>
                            </span>

                        </div>

                        <!-- AÇÕES -->
                        <div class="vendas-form-acoes">

                            <?php if ($modoEdicao): ?>

                                <a
                                    href="vendas.php?cancelar_edicao=1"
                                    class="vendas-btn vendas-btn-secundario"
                                    style="display: inline-flex; align-items: center; justify-content: center; text-decoration: none;">

                                    Cancelar edição

                                </a>

                            <?php else: ?>

                                <button
                                    type="reset"
                                    class="vendas-btn vendas-btn-secundario">

                                    Limpar

                                </button>

                            <?php endif; ?>

                            <button
                                type="submit"
                                name="acao"
                                value="salvar"
                                class="vendas-btn vendas-btn-principal">

                                <?= $modoEdicao ? "Salvar alterações" : "Registrar venda" ?>

                            </button>

                        </div>

                    </form>

                </section>

                <!-- HISTÓRICO DE VENDAS -->
                <section class="vendas-painel">

                    <div class="vendas-painel-titulo">
                        <h2>Histórico de vendas</h2>
                        <p>Consulte e gerencie as vendas registradas pela empresa.</p>
                    </div>

                    <div class="vendas-listagem">

                        <div class="vendas-listagem-filtros">
                            <input
                                type="search"
                                class="vendas-busca"
                                placeholder="Pesquisar venda..."
                                aria-label="Pesquisar venda">
                        </div>

                        <div class="vendas-tabela-container">

                            <table class="vendas-tabela">

                                <thead>
                                    <tr>
                                        <th>Código</th>
                                        <th>Cliente</th>
                                        <th>Data</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php if (empty($vendas)): ?>

                                        <tr>
                                            <td colspan="6" class="vendas-vazio">
                                                Nenhuma venda registrada.
                                            </td>
                                        </tr>

                                    <?php else: ?>

                                        <?php foreach ($vendas as $venda): ?>

                                            <?php

                                            $statusVenda = strtolower(
                                                (string) $venda["status"]
                                            );

                                            $statusPermitidos = [
                                                "concluida",
                                                "pendente",
                                                "cancelada"
                                            ];

                                            if (!in_array($statusVenda, $statusPermitidos, true)) {
                                                $statusVenda = "pendente";
                                            }

                                            ?>

                                            <tr>

                                                <td>
                                                    #<?= (int) $venda["id_venda"] ?>
                                                </td>

                                                <td>
                                                    <?= escaparVenda(
                                                        $venda["cliente"] ?? "Cliente não informado"
                                                    ) ?>
                                                </td>

                                                <td>
                                                    <?= date(
                                                        "d/m/Y",
                                                        strtotime($venda["data_venda"])
                                                    ) ?>
                                                </td>

                                                <td>
                                                    R$ <?= number_format(
                                                        (float) $venda["total"],
                                                        2,
                                                        ",",
                                                        "."
                                                    ) ?>
                                                </td>

                                                <td>
                                                    <span class="vendas-status <?= escaparVenda($statusVenda) ?>">
                                                        <?= escaparVenda(ucfirst($statusVenda)) ?>
                                                    </span>
                                                </td>

                                                <!-- AÇÕES DA VENDA -->
                                                <td>
                                                    <div class="vendas-acoes">

                                                        <a
                                                            href="vendas.php?editar=<?= (int) $venda["id_venda"] ?>"
                                                            class="vendas-acao"
                                                            style="text-decoration: none;">

                                                            Editar

                                                        </a>

                                                        <form
                                                            method="POST"
                                                            action="vendas.php"
                                                            style="display: inline;"
                                                            onsubmit="return confirm('Deseja realmente excluir esta venda?');">

                                                            <input
                                                                type="hidden"
                                                                name="csrf_token"
                                                                value="<?= escaparVenda($_SESSION["csrf_vendas"]) ?>">

                                                            <input
                                                                type="hidden"
                                                                name="acao"
                                                                value="excluir">

                                                            <input
                                                                type="hidden"
                                                                name="id_venda_excluir"
                                                                value="<?= (int) $venda["id_venda"] ?>">

                                                            <button
                                                                type="submit"
                                                                class="vendas-acao excluir">

                                                                Excluir

                                                            </button>

                                                        </form>

                                                    </div>
                                                </td>

                                            </tr>

                                        <?php endforeach; ?>

                                    <?php endif; ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </section>

            </div>

        </div>

    </div>

    <script src="script.js" defer></script>

</body>
</html>