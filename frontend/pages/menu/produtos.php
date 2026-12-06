
<?php

require_once __DIR__ . "/../../../backend/controllers/ProdutosController.php";

function escaparProduto($valor) {
    return htmlspecialchars((string) ($valor ?? ""), ENT_QUOTES, "UTF-8");
}

$editando = $produtoEdicao !== null;

$valorNome = $produtoEdicao["nome"] ?? "";
$valorDescricao = $produtoEdicao["descricao"] ?? "";
$valorVenda = $produtoEdicao["preco_venda"] ?? "";
$valorCusto = $produtoEdicao["preco_custo"] ?? "";
$valorEstoque = $produtoEdicao["estoque_atual"] ?? 0;
$valorEstoqueMinimo = $produtoEdicao["estoque_minimo"] ?? 0;

$produtoAtivo = $editando
    ? in_array($produtoEdicao["ativo"], [true, 1, "1", "t", "true"], true)
    : true;

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Produtos | Oryon ERP</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="../../styles/produtos.css">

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

            <div class="produtos">

                <!-- CABEÇALHO -->
                <header class="produtos-header">
                    <div>
                        <span class="produtos-etiqueta">GERENCIAMENTO</span>
                        <h1>Produtos</h1>
                        <p>Cadastre e gerencie os produtos da sua empresa.</p>
                    </div>
                </header>

                <!-- MENSAGENS -->
                <?php if ($mensagemProduto): ?>
                    <p class="mensagem-produto <?= escaparProduto($mensagemProduto["tipo"]) ?>">
                        <?= escaparProduto($mensagemProduto["texto"]) ?>
                    </p>
                <?php endif; ?>

                <!-- FORMULÁRIO -->
                <section class="produtos-painel">

                    <div class="produtos-painel-titulo">
                        <h2>
                            <?= $editando ? "Editar produto" : "Cadastrar produto" ?>
                        </h2>
                        <p>Preencha as informações do produto.</p>
                    </div>

                    <form method="POST" action="">

                        <input type="hidden" name="acao" value="salvar">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= escaparProduto($_SESSION["csrf_produtos"]) ?>">

                        <input
                            type="hidden"
                            name="id_produto"
                            value="<?= $editando ? (int) $produtoEdicao["id_produto"] : "" ?>">

                        <div class="produtos-form-grid">

                            <div class="produtos-campo">
                                <label for="nome">Nome do produto</label>
                                <input
                                    type="text"
                                    id="nome"
                                    name="nome"
                                    maxlength="100"
                                    placeholder="Ex: Teclado mecânico"
                                    value="<?= escaparProduto($valorNome) ?>"
                                    required>
                            </div>

                            <div class="produtos-campo">
                                <label for="descricao">Descrição</label>
                                <input
                                    type="text"
                                    id="descricao"
                                    name="descricao"
                                    placeholder="Descrição do produto"
                                    value="<?= escaparProduto($valorDescricao) ?>">
                            </div>

                            <div class="produtos-campo">
                                <label for="preco_venda">Preço de venda (R$)</label>
                                <input
                                    type="number"
                                    id="preco_venda"
                                    name="preco_venda"
                                    step="0.01"
                                    min="0"
                                    placeholder="0,00"
                                    value="<?= escaparProduto($valorVenda) ?>"
                                    required>
                            </div>

                            <div class="produtos-campo">
                                <label for="preco_custo">Preço de custo (R$)</label>
                                <input
                                    type="number"
                                    id="preco_custo"
                                    name="preco_custo"
                                    step="0.01"
                                    min="0"
                                    placeholder="0,00"
                                    value="<?= escaparProduto($valorCusto) ?>"
                                    required>
                            </div>

                            <div class="produtos-campo">
                                <label for="estoque_atual">Estoque atual</label>
                                <input
                                    type="number"
                                    id="estoque_atual"
                                    name="estoque_atual"
                                    min="0"
                                    step="1"
                                    placeholder="Quantidade"
                                    value="<?= escaparProduto($valorEstoque) ?>"
                                    required>
                            </div>

                            <div class="produtos-campo">
                                <label for="estoque_minimo">Estoque mínimo</label>
                                <input
                                    type="number"
                                    id="estoque_minimo"
                                    name="estoque_minimo"
                                    min="0"
                                    step="1"
                                    placeholder="Quantidade"
                                    value="<?= escaparProduto($valorEstoqueMinimo) ?>"
                                    required>
                            </div>

                            <div class="produtos-campo produtos-status-campo">
                                <label for="ativo">Situação do produto</label>

                                <div>
                                    <input
                                        type="checkbox"
                                        id="ativo"
                                        name="ativo"
                                        value="1"
                                        <?= $produtoAtivo ? "checked" : "" ?>>

                                    <label for="ativo">Produto ativo</label>
                                </div>
                            </div>

                        </div>

                        <div class="produtos-form-acoes">

                            <?php if ($editando): ?>
                                <a
                                    href="produtos.php"
                                    class="produtos-btn produtos-btn-secundario"
                                    style="text-decoration: none;">
                                    Cancelar edição
                                </a>
                            <?php else: ?>
                                <button
                                    type="reset"
                                    class="produtos-btn produtos-btn-secundario">
                                    Limpar
                                </button>
                            <?php endif; ?>

                            <button
                                type="submit"
                                class="produtos-btn produtos-btn-principal">

                                <?= $editando ? "Salvar alterações" : "Cadastrar produto" ?>

                            </button>

                        </div>

                    </form>

                </section>

                <!-- TABELA DE PRODUTOS -->
                <section class="produtos-painel">

                    <div class="produtos-painel-titulo">
                        <h2>Produtos cadastrados</h2>
                        <p>Consulte e gerencie os produtos da empresa.</p>
                    </div>

                    <div class="produtos-tabela-container">

                        <table class="produtos-tabela">

                            <thead>
                                <tr>
                                    <th>Produto</th>
                                    <th>Preço de venda</th>
                                    <th>Preço de custo</th>
                                    <th>Estoque</th>
                                    <th>Estoque mínimo</th>
                                    <th>Status</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if (count($produtos) > 0): ?>

                                    <?php foreach ($produtos as $produto): ?>

                                        <?php
                                        $ativo = in_array(
                                            $produto["ativo"],
                                            [true, 1, "1", "t", "true"],
                                            true
                                        );
                                        ?>

                                        <tr>

                                            <td>
                                                <?= escaparProduto($produto["nome"]) ?>
                                            </td>

                                            <td>
                                                R$ <?= number_format((float) $produto["preco_venda"], 2, ",", ".") ?>
                                            </td>

                                            <td>
                                                R$ <?= number_format((float) $produto["preco_custo"], 2, ",", ".") ?>
                                            </td>

                                            <td>
                                                <?= (int) $produto["estoque_atual"] ?>
                                            </td>

                                            <td>
                                                <?= (int) $produto["estoque_minimo"] ?>
                                            </td>

                                            <td>
                                                <span class="produtos-status <?= $ativo ? "ativo" : "inativo" ?>">
                                                    <?= $ativo ? "Ativo" : "Inativo" ?>
                                                </span>
                                            </td>

                                            <td>

                                                <div class="produtos-acoes">

                                                    <a
                                                        href="produtos.php?editar=<?= (int) $produto["id_produto"] ?>"
                                                        class="produtos-acao"
                                                        title="Editar produto"
                                                        style="text-decoration: none;">

                                                        <span class="material-symbols-rounded">
                                                            edit
                                                        </span>

                                                    </a>

                                                    <form method="POST" action="">

                                                        <input
                                                            type="hidden"
                                                            name="csrf_token"
                                                            value="<?= escaparProduto($_SESSION["csrf_produtos"]) ?>">

                                                        <input
                                                            type="hidden"
                                                            name="acao"
                                                            value="<?= $ativo ? "desativar" : "ativar" ?>">

                                                        <input
                                                            type="hidden"
                                                            name="id_produto"
                                                            value="<?= (int) $produto["id_produto"] ?>">

                                                        <button
                                                            type="submit"
                                                            class="produtos-acao <?= $ativo ? "excluir" : "" ?>"
                                                            title="<?= $ativo ? "Desativar produto" : "Ativar produto" ?>"
                                                            onclick="return confirm('<?= $ativo ? "Deseja realmente desativar este produto?" : "Deseja ativar este produto?" ?>')">

                                                            <span class="material-symbols-rounded">
                                                                <?= $ativo ? "block" : "check_circle" ?>
                                                            </span>

                                                        </button>

                                                    </form>

                                                            <form method="POST" action="">

                                                                <input
                                                                    type="hidden"
                                                                    name="csrf_token"
                                                                    value="<?= escaparProduto($_SESSION["csrf_produtos"]) ?>">

                                                                <input
                                                                    type="hidden"
                                                                    name="acao"
                                                                    value="excluir">

                                                                <input
                                                                    type="hidden"
                                                                    name="id_produto"
                                                                    value="<?= (int) $produto["id_produto"] ?>">

                                                                <button
                                                                    type="submit"
                                                                    class="produtos-acao excluir"
                                                                    title="Excluir produto"
                                                                    onclick="return confirm('Tem certeza que deseja excluir definitivamente este produto?')">

                                                                    <span class="material-symbols-rounded">
                                                                        delete
                                                                    </span>

                                                                </button>

                                                            </form>

                                                </div>

                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="7" class="produtos-vazio">
                                            Nenhum produto cadastrado.
                                        </td>
                                    </tr>

                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </section>

            </div>

        </div>

    </div>

    <script src="script.js" defer></script>

</body>
</html>
