
<?php
require_once __DIR__ . "/../../../backend/controllers/FornecedoresController.php";

function h($valor) {
    return htmlspecialchars((string) ($valor ?? ""), ENT_QUOTES, "UTF-8");
}

function dinheiro($valor) {
    return "R$ " . number_format((float) $valor, 2, ",", ".");
}

function dataBR($data) {
    return $data ? date("d/m/Y", strtotime($data)) : "—";
}

$modoEdicao = !empty($fornecedorEdicao);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Fornecedores | Oryon ERP</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="../../styles/fornecedores.css">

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

            <main class="fornecedores">

                <!-- CABEÇALHO -->
                <header class="fornecedores-header">

                    <div>
                        <span class="fornecedores-etiqueta">
                            Gerenciamento de compras
                        </span>

                        <h1>Fornecedores</h1>

                        <p>
                            Gerencie seus fornecedores e acompanhe as compras da empresa.
                        </p>
                    </div>

                    <div class="fornecedores-header-acoes">

                        <a href="#cadastro-fornecedor" class="fornecedores-btn fornecedores-btn-principal">
                            <span class="material-symbols-rounded">add</span>
                            Novo fornecedor
                        </a>

                        <a href="#registrar-compra" class="fornecedores-btn fornecedores-btn-secundario">
                            <span class="material-symbols-rounded">shopping_cart</span>
                            Registrar compra
                        </a>

                    </div>

                </header>

                <!-- MENSAGENS -->
                <?php if ($mensagem !== ""): ?>

                    <div
                        role="alert"
                        style="padding: 14px; margin-bottom: 20px; border-radius: 8px; background: <?= $tipoMensagem === "erro" ? "#ffe5e5" : "#e4f8e9" ?>; color: <?= $tipoMensagem === "erro" ? "#a00000" : "#17652b" ?>;"
                    >
                        <?= h($mensagem) ?>
                    </div>

                <?php endif; ?>

                <!-- RESUMO -->
                <section class="fornecedores-resumo">

                    <div class="fornecedores-resumo-card">

                        <div class="fornecedores-resumo-icone">
                            <span class="material-symbols-rounded">local_shipping</span>
                        </div>

                        <div>
                            <strong><?= $quantidadeFornecedores ?></strong>
                            <span>Fornecedores cadastrados</span>
                        </div>

                    </div>

                    <div class="fornecedores-resumo-card">

                        <div class="fornecedores-resumo-icone">
                            <span class="material-symbols-rounded">shopping_bag</span>
                        </div>

                        <div>
                            <strong><?= $quantidadeCompras ?></strong>
                            <span>Compras concluídas</span>
                        </div>

                    </div>

                    <div class="fornecedores-resumo-card">

                        <div class="fornecedores-resumo-icone">
                            <span class="material-symbols-rounded">payments</span>
                        </div>

                        <div>
                            <strong><?= dinheiro($totalCompras) ?></strong>
                            <span>Total em compras concluídas</span>
                        </div>

                    </div>

                </section>

                <!-- LISTAGEM DE FORNECEDORES -->
                <section class="fornecedores-painel" id="lista-fornecedores">

                    <div class="fornecedores-painel-topo">

                        <div>
                            <h2>Fornecedores cadastrados</h2>
                            <p>Consulte os fornecedores registrados na empresa.</p>
                        </div>

                        <form method="GET" class="fornecedores-busca">

                            <span class="material-symbols-rounded">search</span>

                            <input
                                type="text"
                                name="busca"
                                placeholder="Buscar fornecedor..."
                                aria-label="Buscar fornecedor"
                                value="<?= h($buscaFornecedor) ?>"
                            >

                        </form>

                    </div>

                    <div class="fornecedores-tabela-container">

                        <table class="fornecedores-tabela">

                            <thead>
                                <tr>
                                    <th>Fornecedor</th>
                                    <th>CNPJ</th>
                                    <th>Telefone</th>
                                    <th>E-mail</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if (empty($fornecedores)): ?>

                                    <tr>
                                        <td colspan="5" class="fornecedores-vazio">

                                            <span class="material-symbols-rounded">inventory</span>

                                            <strong>
                                                <?= $buscaFornecedor !== "" ? "Nenhum fornecedor encontrado" : "Nenhum fornecedor cadastrado" ?>
                                            </strong>

                                            <p>
                                                <?= $buscaFornecedor !== "" ? "Tente pesquisar com outros termos." : "Cadastre um fornecedor para começar a organizar suas compras." ?>
                                            </p>

                                        </td>
                                    </tr>

                                <?php else: ?>

                                    <?php foreach ($fornecedores as $fornecedor): ?>

                                        <tr>

                                            <td><?= h($fornecedor["nome"]) ?></td>
                                            <td><?= h($fornecedor["cnpj"]) ?></td>
                                            <td><?= h($fornecedor["telefone"]) ?></td>
                                            <td><?= h($fornecedor["email"]) ?></td>

                                            <td>

                                                <a
                                                    href="?editar=<?= (int) $fornecedor["id_fornecedor"] ?>#cadastro-fornecedor"
                                                    class="fornecedores-btn fornecedores-btn-secundario"
                                                    style="min-height: 32px; padding: 0 9px;"
                                                >
                                                    Editar
                                                </a>

                                                <form
                                                    method="POST"
                                                    style="display: inline;"
                                                    onsubmit="return confirm('Deseja realmente excluir este fornecedor?');"
                                                >

                                                    <input type="hidden" name="csrf_token" value="<?= h($csrfFornecedores) ?>">
                                                    <input type="hidden" name="acao" value="excluir_fornecedor">
                                                    <input type="hidden" name="id_fornecedor" value="<?= (int) $fornecedor["id_fornecedor"] ?>">

                                                    <button
                                                        type="submit"
                                                        class="fornecedores-btn fornecedores-btn-secundario"
                                                        style="min-height: 32px; padding: 0 9px;"
                                                    >
                                                        Excluir
                                                    </button>

                                                </form>

                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                    <div class="fornecedores-painel-rodape">

                        <span>
                            <?= count($fornecedores) ?> fornecedor(es) exibido(s)
                        </span>

                        <a href="#cadastro-fornecedor">
                            <span class="material-symbols-rounded">add</span>
                            Adicionar fornecedor
                        </a>

                    </div>

                </section>

                <!-- CADASTRO / EDIÇÃO DE FORNECEDOR -->
                <section class="fornecedores-painel" id="cadastro-fornecedor">

                    <div class="fornecedores-painel-topo">

                        <div>

                            <h2>
                                <?= $modoEdicao ? "Editar fornecedor" : "Novo fornecedor" ?>
                            </h2>

                            <p>
                                <?= $modoEdicao ? "Altere as informações do fornecedor." : "Preencha os dados para cadastrar um fornecedor." ?>
                            </p>

                        </div>

                        <a href="#lista-fornecedores" class="fornecedores-voltar">
                            <span class="material-symbols-rounded">arrow_upward</span>
                            Ver fornecedores
                        </a>

                    </div>

                    <form method="POST" class="fornecedores-form">

                        <input type="hidden" name="csrf_token" value="<?= h($csrfFornecedores) ?>">

                        <input
                            type="hidden"
                            name="acao"
                            value="<?= $modoEdicao ? "atualizar_fornecedor" : "cadastrar_fornecedor" ?>"
                        >

                        <?php if ($modoEdicao): ?>
                            <input
                                type="hidden"
                                name="id_fornecedor"
                                value="<?= (int) $fornecedorEdicao["id_fornecedor"] ?>"
                            >
                        <?php endif; ?>

                        <div class="fornecedores-form-grid">

                            <div class="fornecedores-campo">

                                <label for="nome_fornecedor">Nome do fornecedor</label>

                                <input
                                    type="text"
                                    id="nome_fornecedor"
                                    name="nome"
                                    placeholder="Digite o nome do fornecedor"
                                    value="<?= $modoEdicao ? h($fornecedorEdicao["nome"]) : "" ?>"
                                    required
                                >

                            </div>

                            <div class="fornecedores-campo">

                                <label for="cnpj_fornecedor">CNPJ</label>

                                <input
                                    type="text"
                                    id="cnpj_fornecedor"
                                    name="cnpj"
                                    placeholder="00.000.000/0000-00"
                                    value="<?= $modoEdicao ? h($fornecedorEdicao["cnpj"]) : "" ?>"
                                    required
                                >

                            </div>

                            <div class="fornecedores-campo">

                                <label for="email_fornecedor">E-mail</label>

                                <input
                                    type="email"
                                    id="email_fornecedor"
                                    name="email"
                                    placeholder="fornecedor@exemplo.com"
                                    value="<?= $modoEdicao ? h($fornecedorEdicao["email"]) : "" ?>"
                                    required
                                >

                            </div>

                            <div class="fornecedores-campo">

                                <label for="telefone_fornecedor">Telefone</label>

                                <input
                                    type="tel"
                                    id="telefone_fornecedor"
                                    name="telefone"
                                    placeholder="(00) 00000-0000"
                                    value="<?= $modoEdicao ? h($fornecedorEdicao["telefone"]) : "" ?>"
                                    required
                                >

                            </div>

                            <div class="fornecedores-campo fornecedores-campo-completo">

                                <label for="endereco_fornecedor">Endereço</label>

                                <input
                                    type="text"
                                    id="endereco_fornecedor"
                                    name="endereco"
                                    placeholder="Rua, número, bairro e cidade"
                                    value="<?= $modoEdicao ? h($fornecedorEdicao["endereco"]) : "" ?>"
                                >

                            </div>

                        </div>

                        <div class="fornecedores-form-acoes">

                            <?php if ($modoEdicao): ?>

                                <a
                                    href="<?= h($_SERVER["PHP_SELF"]) ?>#cadastro-fornecedor"
                                    class="fornecedores-btn fornecedores-btn-secundario"
                                >
                                    Cancelar edição
                                </a>

                            <?php else: ?>

                                <button type="reset" class="fornecedores-btn fornecedores-btn-secundario">
                                    Limpar campos
                                </button>

                            <?php endif; ?>

                            <button type="submit" class="fornecedores-btn fornecedores-btn-principal">

                                <span class="material-symbols-rounded">save</span>

                                <?= $modoEdicao ? "Salvar alterações" : "Cadastrar fornecedor" ?>

                            </button>

                        </div>

                    </form>

                </section>

                <!-- REGISTRAR COMPRA -->
                <section class="fornecedores-painel" id="registrar-compra">

                    <div class="fornecedores-painel-topo">

                        <div>
                            <h2>Registrar compra</h2>
                            <p>Registre uma nova compra realizada com um fornecedor.</p>
                        </div>

                        <a href="#historico-compras" class="fornecedores-voltar">
                            <span class="material-symbols-rounded">history</span>
                            Ver histórico
                        </a>

                    </div>

                    <form method="POST" class="fornecedores-form">

                        <input type="hidden" name="csrf_token" value="<?= h($csrfFornecedores) ?>">
                        <input type="hidden" name="acao" value="registrar_compra">

                        <div class="fornecedores-form-grid">

                            <div class="fornecedores-campo">

                                <label for="compra_fornecedor">Fornecedor</label>

                                <select id="compra_fornecedor" name="id_fornecedor" required>

                                    <option value="">Selecione um fornecedor</option>

                                    <?php foreach ($fornecedores as $fornecedor): ?>

                                        <option value="<?= (int) $fornecedor["id_fornecedor"] ?>">
                                            <?= h($fornecedor["nome"]) ?>
                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            </div>

                            <div class="fornecedores-campo">

                                <label for="data_compra">Data da compra</label>

                                <input
                                    type="date"
                                    id="data_compra"
                                    name="data_compra"
                                    value="<?= h($dataAtual) ?>"
                                    required
                                >

                            </div>

                            <div class="fornecedores-campo">

                                <label for="status_compra">Status da compra</label>

                                <select id="status_compra" name="status" required>

                                    <option value="">Selecione o status</option>
                                    <option value="pendente">Pendente</option>
                                    <option value="concluida">Concluída</option>
                                    <option value="cancelada">Cancelada</option>

                                </select>

                            </div>

                        </div>

                        <div class="fornecedores-subtitulo">

                            <h3>Produto da compra</h3>

                            <p>
                                Selecione o produto e informe a quantidade adquirida.
                            </p>

                        </div>

                        <div class="fornecedores-produto">

                            <div class="fornecedores-form-grid">

                                <div class="fornecedores-campo">

                                    <label for="produto_compra">Produto</label>

                                    <select id="produto_compra" name="id_produto" required>

                                        <option value="">Selecione um produto</option>

                                        <?php foreach ($produtos as $produto): ?>

                                            <option value="<?= (int) $produto["id_produto"] ?>">
                                                <?= h($produto["nome"]) ?>
                                                — Estoque: <?= (int) $produto["estoque_atual"] ?>
                                            </option>

                                        <?php endforeach; ?>

                                    </select>

                                </div>

                                <div class="fornecedores-campo">

                                    <label for="quantidade_compra">Quantidade</label>

                                    <input
                                        type="number"
                                        id="quantidade_compra"
                                        name="quantidade"
                                        min="1"
                                        step="1"
                                        placeholder="0"
                                        required
                                    >

                                </div>

                                <div class="fornecedores-campo">

                                    <label for="preco_compra">Preço unitário (R$)</label>

                                    <input
                                        type="number"
                                        id="preco_compra"
                                        name="preco_unitario"
                                        min="0"
                                        step="0.01"
                                        placeholder="0.00"
                                        required
                                    >

                                </div>

                            </div>

                        </div>

                        <div class="fornecedores-form-acoes">

                            <button type="reset" class="fornecedores-btn fornecedores-btn-secundario">
                                Limpar campos
                            </button>

                            <button type="submit" class="fornecedores-btn fornecedores-btn-principal">

                                <span class="material-symbols-rounded">add_shopping_cart</span>

                                Registrar compra

                            </button>

                        </div>

                    </form>

                    <?php if (empty($fornecedores) || empty($produtos)): ?>

                        <p style="margin-top: 15px; color: #ffffff; font-size: 12px;">
                            Para registrar uma compra, é necessário ter pelo menos um fornecedor e um produto ativo cadastrados.
                        </p>

                    <?php endif; ?>

                </section>

                <!-- HISTÓRICO DE COMPRAS -->
                <section class="fornecedores-painel" id="historico-compras">

                    <div class="fornecedores-painel-topo">

                        <div>
                            <h2>Histórico de compras</h2>
                            <p>Acompanhe as compras realizadas com seus fornecedores.</p>
                        </div>

                        <a href="#registrar-compra" class="fornecedores-voltar">
                            <span class="material-symbols-rounded">add</span>
                            Nova compra
                        </a>

                    </div>

                    <div class="fornecedores-tabela-container">

                        <table class="fornecedores-tabela">

                            <thead>

                                <tr>
                                    <th>Fornecedor</th>
                                    <th>Produtos</th>
                                    <th>Data</th>
                                    <th>Valor total</th>
                                    <th>Status</th>
                                    <th>Ações</th>
                                </tr>

                            </thead>

                            <tbody>

                                <?php if (empty($compras)): ?>

                                    <tr>

                                        <td colspan="6" class="fornecedores-vazio">

                                            <span class="material-symbols-rounded">receipt_long</span>

                                            <strong>Nenhuma compra registrada</strong>

                                            <p>
                                                As compras realizadas aparecerão neste histórico.
                                            </p>

                                        </td>

                                    </tr>

                                <?php else: ?>

                                    <?php foreach ($compras as $compra): ?>

                                        <tr>

                                            <td><?= h($compra["fornecedor"]) ?></td>

                                            <td><?= h($compra["produtos"]) ?></td>

                                            <td><?= dataBR($compra["data_compra"]) ?></td>

                                            <td><?= dinheiro($compra["total"]) ?></td>

                                            <td><?= h(ucfirst($compra["status"])) ?></td>

                                            <td>

                                                <form
                                                    method="POST"
                                                    onsubmit="return confirm('Deseja realmente excluir esta compra? Se ela estiver concluída, a entrada será desfeita no estoque.');"
                                                >

                                                    <input type="hidden" name="csrf_token" value="<?= h($csrfFornecedores) ?>">
                                                    <input type="hidden" name="acao" value="excluir_compra">
                                                    <input type="hidden" name="id_compra" value="<?= (int) $compra["id_compra"] ?>">

                                                    <button
                                                        type="submit"
                                                        class="fornecedores-btn fornecedores-btn-secundario"
                                                        style="min-height: 32px; padding: 0 9px;"
                                                    >
                                                        Excluir
                                                    </button>

                                                </form>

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
