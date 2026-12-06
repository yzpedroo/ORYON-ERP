
<?php

require_once __DIR__ . "/../../../backend/controllers/ClientesController.php";

function escaparCliente($valor): string
{
    return htmlspecialchars((string) ($valor ?? ""), ENT_QUOTES, "UTF-8");
}

$modoEdicao = !empty($clienteEdicao);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Clientes | Oryon ERP</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="../../styles/clientes.css">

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

            <div class="clientes">

                <!-- CABEÇALHO -->
                <header class="clientes-header">
                    <div>
                        <span class="clientes-etiqueta">GERENCIAMENTO</span>
                        <h1>Clientes</h1>
                        <p>Cadastre e gerencie os clientes da sua empresa.</p>
                    </div>
                </header>

                <?php if ($mensagemCliente !== ""): ?>
                    <div class="clientes-mensagem">
                        <?= escaparCliente($mensagemCliente) ?>
                    </div>
                <?php endif; ?>

                <!-- FORMULÁRIO -->
                <section class="clientes-painel">

                    <div class="clientes-painel-titulo">
                        <h2>
                            <?= $modoEdicao ? "Editar cliente" : "Cadastrar cliente" ?>
                        </h2>

                        <p>
                            <?= $modoEdicao
                                ? "Altere as informações do cliente."
                                : "Preencha as informações para adicionar um novo cliente." ?>
                        </p>
                    </div>

                    <form method="POST" action="clientes.php">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= escaparCliente($csrfClientes) ?>">

                        <input type="hidden" name="acao" value="salvar">

                        <input
                            type="hidden"
                            name="id_cliente"
                            value="<?= escaparCliente($clienteEdicao["id_cliente"] ?? "") ?>">

                        <div class="clientes-form-grid">

                            <div class="clientes-campo">
                                <label for="nome">Nome completo</label>

                                <input
                                    type="text"
                                    id="nome"
                                    name="nome"
                                    placeholder="Digite o nome do cliente"
                                    value="<?= escaparCliente($clienteEdicao["nome"] ?? "") ?>"
                                    required>
                            </div>

                            <div class="clientes-campo">
                                <label for="cpf">CPF</label>

                                <input
                                    type="text"
                                    id="cpf"
                                    name="cpf"
                                    placeholder="000.000.000-00"
                                    value="<?= escaparCliente($clienteEdicao["cpf"] ?? "") ?>">
                            </div>

                            <div class="clientes-campo">
                                <label for="telefone">Telefone</label>

                                <input
                                    type="tel"
                                    id="telefone"
                                    name="telefone"
                                    placeholder="(00) 00000-0000"
                                    value="<?= escaparCliente($clienteEdicao["telefone"] ?? "") ?>"
                                    required>
                            </div>

                            <div class="clientes-campo">
                                <label for="email">E-mail</label>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    placeholder="exemplo@email.com"
                                    value="<?= escaparCliente($clienteEdicao["email"] ?? "") ?>"
                                    required>
                            </div>

                            <div class="clientes-campo clientes-campo-completo">
                                <label for="endereco">Endereço</label>

                                <input
                                    type="text"
                                    id="endereco"
                                    name="endereco"
                                    placeholder="Rua, número, bairro e cidade"
                                    value="<?= escaparCliente($clienteEdicao["endereco"] ?? "") ?>">
                            </div>

                        </div>

                        <!-- BOTÕES -->
                        <div class="clientes-form-acoes">

                            <?php if ($modoEdicao): ?>

                                <a
                                    href="clientes.php"
                                    class="clientes-acao excluir"> 
                                    Cancelar edição
                                </a>

                            <?php else: ?>

                                <button
                                    type="reset"
                                    class="clientes-btn clientes-btn-secundario">
                                    Limpar
                                </button>

                            <?php endif; ?>

                            <button
                                type="submit"
                                class="clientes-btn clientes-btn-principal">

                                <?= $modoEdicao ? "Salvar alterações" : "Cadastrar cliente" ?>

                            </button>

                        </div>

                    </form>

                </section>

                <!-- LISTAGEM -->
                <section class="clientes-painel">

                    <div class="clientes-painel-titulo">
                        <h2>Clientes cadastrados</h2>
                        <p>Consulte e gerencie os clientes da empresa.</p>
                    </div>

                    <!-- PESQUISA -->
                    <form method="GET" action="clientes.php" class="clientes-busca">

                        <span class="material-symbols-rounded">search</span>

                        <input
                            type="text"
                            name="busca"
                            placeholder="Pesquisar cliente por nome, CPF ou e-mail..."
                            value="<?= escaparCliente($buscaCliente) ?>">

                        <button
                            type="submit"
                            class="clientes-btn clientes-btn-secundario">
                            Pesquisar
                        </button>

                    </form>

                    <!-- TABELA -->
                    <div class="clientes-tabela-container">

                        <table class="clientes-tabela">

                            <thead>
                                <tr>
                                    <th>Nome</th>
                                    <th>CPF</th>
                                    <th>Telefone</th>
                                    <th>E-mail</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if (empty($clientes)): ?>

                                    <tr>
                                        <td colspan="5" class="clientes-vazio">
                                            <?= $buscaCliente !== ""
                                                ? "Nenhum cliente encontrado."
                                                : "Nenhum cliente cadastrado." ?>
                                        </td>
                                    </tr>

                                <?php else: ?>

                                    <?php foreach ($clientes as $cliente): ?>

                                        <tr>

                                            <td>
                                                <?= escaparCliente($cliente["nome"]) ?>
                                            </td>

                                            <td>
                                                <?= escaparCliente($cliente["cpf"] ?: "—") ?>
                                            </td>

                                            <td>
                                                <?= escaparCliente($cliente["telefone"]) ?>
                                            </td>

                                            <td>
                                                <?= escaparCliente($cliente["email"]) ?>
                                            </td>

                                            <!-- AÇÕES CORRIGIDAS -->
                                            <td>
                                                <div class="clientes-acoes">

                                                    <a
                                                        href="clientes.php?editar=<?= (int) $cliente["id_cliente"] ?>"
                                                        class="clientes-acao"
                                                        style="text-decoration: none;">
                                                        Editar
                                                    </a>

                                                    <form
                                                        method="POST"
                                                        action="clientes.php"
                                                        style="display: inline;"
                                                        onsubmit="return confirm('Deseja realmente excluir este cliente?');">

                                                        <input
                                                            type="hidden"
                                                            name="csrf_token"
                                                            value="<?= escaparCliente($csrfClientes) ?>">

                                                        <input
                                                            type="hidden"
                                                            name="acao"
                                                            value="excluir">

                                                        <input
                                                            type="hidden"
                                                            name="id_cliente"
                                                            value="<?= (int) $cliente["id_cliente"] ?>">

                                                        <button
                                                            type="submit"
                                                            class="clientes-acao excluir">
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

                </section>

            </div>

        </div>

    </div>

    <script src="script.js" defer></script>

</body>
</html>
