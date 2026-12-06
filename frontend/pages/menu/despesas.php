
<?php

session_start();

if (
    !isset($_SESSION['usuario']['id_usuario']) ||
    !isset($_SESSION['empresa']['id_empresa'])
) {
    header('Location: ../../login.php');
    exit;
}

require_once __DIR__ . '/../../../backend/controllers/DespesasController.php';

$controller = new DespesasController();

$idEmpresa = (int) $_SESSION['empresa']['id_empresa'];
$idUsuario = (int) $_SESSION['usuario']['id_usuario'];

if (empty($_SESSION['csrf_despesas'])) {
    $_SESSION['csrf_despesas'] = bin2hex(random_bytes(32));
}

$erro = '';
$sucesso = '';

function escapar($valor)
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

function formatarData($data)
{
    if (empty($data)) {
        return '-';
    }

    return date('d/m/Y', strtotime($data));
}

// Processamento dos formulários
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (
            !isset($_POST['csrf_token']) ||
            !hash_equals($_SESSION['csrf_despesas'], $_POST['csrf_token'])
        ) {
            throw new Exception('Solicitação inválida. Atualize a página e tente novamente.');
        }

        $acao = $_POST['acao'] ?? '';

        if ($acao === 'excluir') {
            $idDespesa = filter_input(INPUT_POST, 'id_despesa', FILTER_VALIDATE_INT);

            if (!$idDespesa) {
                throw new Exception('Despesa inválida.');
            }

            if (!$controller->excluir($idDespesa, $idEmpresa)) {
                throw new Exception('Não foi possível excluir a despesa.');
            }

            header('Location: despesas.php?sucesso=excluida');
            exit;
        }

        if ($acao === 'salvar') {
            $idDespesa = !empty($_POST['id_despesa'])
                ? filter_var($_POST['id_despesa'], FILTER_VALIDATE_INT)
                : null;

            $dados = [
                'descricao' => trim($_POST['descricao'] ?? ''),
                'categoria' => trim($_POST['categoria'] ?? ''),
                'valor' => str_replace(',', '.', $_POST['valor'] ?? ''),
                'data_despesa' => $_POST['data_despesa'] ?? '',
                'data_vencimento' => $_POST['vencimento'] ?? '',
                'data_pagamento' => $_POST['data_pagamento'] ?? '',
                'status' => $_POST['situacao'] ?? ''
            ];

            if (
                $dados['descricao'] === '' ||
                $dados['categoria'] === '' ||
                !is_numeric($dados['valor']) ||
                (float) $dados['valor'] <= 0 ||
                $dados['data_despesa'] === '' ||
                !in_array($dados['status'], ['pendente', 'pago'], true)
            ) {
                throw new Exception('Preencha corretamente todos os campos obrigatórios.');
            }

            if (
                $dados['data_vencimento'] !== '' &&
                $dados['data_vencimento'] < $dados['data_despesa']
            ) {
                throw new Exception('A data de vencimento não pode ser anterior à data da despesa.');
            }

            if (
                $dados['data_pagamento'] !== '' &&
                $dados['data_pagamento'] < $dados['data_despesa']
            ) {
                throw new Exception('A data de pagamento não pode ser anterior à data da despesa.');
            }

            if ($idDespesa) {
                if (!$controller->buscarPorId($idDespesa, $idEmpresa)) {
                    throw new Exception('Despesa não encontrada.');
                }

                $controller->atualizar($idDespesa, $dados, $idEmpresa);

                header('Location: despesas.php?sucesso=atualizada');
                exit;
            }

            $controller->cadastrar($dados, $idEmpresa, $idUsuario);

            header('Location: despesas.php?sucesso=cadastrada');
            exit;
        }
    } catch (Exception $e) {
        $erro = $e->getMessage();
    } catch (PDOException $e) {
        $erro = 'Ocorreu um erro ao acessar o banco de dados.';
    }
}

// Mensagens de retorno
if (isset($_GET['sucesso'])) {
    $mensagens = [
        'cadastrada' => 'Despesa cadastrada com sucesso!',
        'atualizada' => 'Despesa atualizada com sucesso!',
        'excluida' => 'Despesa excluída com sucesso!'
    ];

    $sucesso = $mensagens[$_GET['sucesso']] ?? '';
}

// Carregar despesa para edição
$despesaEdicao = null;

if (isset($_GET['editar'])) {
    $idEditar = filter_input(INPUT_GET, 'editar', FILTER_VALIDATE_INT);

    if ($idEditar) {
        $despesaEdicao = $controller->buscarPorId($idEditar, $idEmpresa);

        if (!$despesaEdicao) {
            $erro = 'Despesa não encontrada.';
        }
    }
}

// Listagem
$despesas = $controller->listar($idEmpresa);

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Despesas | Oryon ERP</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="../../styles/despesas.css">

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

            <div class="despesas">

                <!-- Cabeçalho -->
                <header class="despesas-header">
                    <div>
                        <span class="despesas-etiqueta">CONTROLE FINANCEIRO</span>
                        <h1>Despesas</h1>
                        <p>Cadastre e acompanhe as despesas da sua empresa.</p>
                    </div>
                </header>

                <?php if ($erro): ?>
                    <p style="padding: 12px; margin-bottom: 15px; background: #b42335; color: #fff; border-radius: 8px;">
                        <?= escapar($erro) ?>
                    </p>
                <?php endif; ?>

                <?php if ($sucesso): ?>
                    <p style="padding: 12px; margin-bottom: 15px; background: #34734a; color: #fff; border-radius: 8px;">
                        <?= escapar($sucesso) ?>
                    </p>
                <?php endif; ?>

                <!-- Cadastro de despesas -->
                <section class="despesas-painel">

                    <div class="despesas-painel-titulo">
                        <div>
                            <h2>
                                <?= $despesaEdicao ? 'Editar despesa' : 'Cadastrar despesa' ?>
                            </h2>
                            <p>Preencha as informações da despesa.</p>
                        </div>

                        <span class="material-symbols-rounded">receipt_long</span>
                    </div>

                    <form method="POST" action="despesas.php">

                        <input type="hidden" name="csrf_token"
                               value="<?= escapar($_SESSION['csrf_despesas']) ?>">

                        <input type="hidden" name="acao" value="salvar">

                        <input type="hidden" name="id_despesa"
                               value="<?= escapar($despesaEdicao['id_despesa'] ?? '') ?>">

                        <div class="despesas-form-grid">

                            <div class="despesas-campo">
                                <label for="descricao">Descrição</label>
                                <input
                                    type="text"
                                    id="descricao"
                                    name="descricao"
                                    maxlength="255"
                                    placeholder="Ex.: Conta de energia"
                                    value="<?= escapar($despesaEdicao['descricao'] ?? '') ?>"
                                    required
                                >
                            </div>

                            <div class="despesas-campo">
                                <label for="categoria">Categoria</label>
                                <select id="categoria" name="categoria" required>
                                    <option value="">Selecione</option>

                                    <?php
                                    $categorias = [
                                        'Aluguel',
                                        'Água e energia',
                                        'Internet e telefone',
                                        'Fornecedores',
                                        'Salários',
                                        'Impostos',
                                        'Outros'
                                    ];

                                    foreach ($categorias as $categoria):
                                    ?>
                                        <option
                                            value="<?= escapar($categoria) ?>"
                                            <?= ($despesaEdicao['categoria'] ?? '') === $categoria ? 'selected' : '' ?>
                                        >
                                            <?= escapar($categoria) ?>
                                        </option>
                                    <?php endforeach; ?>

                                </select>
                            </div>

                            <div class="despesas-campo">
                                <label for="valor">Valor (R$)</label>
                                <input
                                    type="number"
                                    id="valor"
                                    name="valor"
                                    min="0.01"
                                    step="0.01"
                                    placeholder="0,00"
                                    value="<?= escapar($despesaEdicao['valor'] ?? '') ?>"
                                    required
                                >
                            </div>

                            <div class="despesas-campo">
                                <label for="dataDespesa">Data da despesa</label>
                                <input
                                    type="date"
                                    id="dataDespesa"
                                    name="data_despesa"
                                    value="<?= escapar($despesaEdicao['data_despesa'] ?? date('Y-m-d')) ?>"
                                    required
                                >
                            </div>

                            <div class="despesas-campo">
                                <label for="vencimento">Data de vencimento</label>
                                <input
                                    type="date"
                                    id="vencimento"
                                    name="vencimento"
                                    value="<?= escapar($despesaEdicao['data_vencimento'] ?? '') ?>"
                                >
                            </div>

                            <div class="despesas-campo">
                                <label for="dataPagamento">Data de pagamento</label>
                                <input
                                    type="date"
                                    id="dataPagamento"
                                    name="data_pagamento"
                                    value="<?= escapar($despesaEdicao['data_pagamento'] ?? '') ?>"
                                >
                            </div>

                            <div class="despesas-campo">
                                <label for="situacao">Situação</label>
                                <select id="situacao" name="situacao" required>
                                    <option value="pendente"
                                        <?= ($despesaEdicao['status'] ?? 'pendente') === 'pendente' ? 'selected' : '' ?>>
                                        Pendente
                                    </option>

                                    <option value="pago"
                                        <?= ($despesaEdicao['status'] ?? '') === 'pago' ? 'selected' : '' ?>>
                                        Pago
                                    </option>
                                </select>
                            </div>

                        </div>

                        <div class="despesas-form-acoes">

                            <?php if ($despesaEdicao): ?>
                                <a href="despesas.php"
                                   class="despesas-btn despesas-btn-secundario"
                                   style="text-decoration: none;">
                                    Cancelar
                                </a>
                            <?php endif; ?>

                            <button type="submit"
                                    class="despesas-btn despesas-btn-principal">
                                <span class="material-symbols-rounded">
                                    <?= $despesaEdicao ? 'save' : 'add' ?>
                                </span>

                                <?= $despesaEdicao ? 'Salvar alterações' : 'Cadastrar despesa' ?>
                            </button>

                        </div>

                    </form>

                </section>

                <!-- Listagem -->
                <section class="despesas-painel despesas-listagem">

                    <div class="despesas-painel-titulo">
                        <div>
                            <h2>Despesas cadastradas</h2>
                            <p>Consulte, edite ou exclua suas despesas.</p>
                        </div>

                        <span class="material-symbols-rounded">format_list_bulleted</span>
                    </div>

                    <div class="despesas-tabela-container">

                        <table class="despesas-tabela">

                            <thead>
                                <tr>
                                    <th>Descrição</th>
                                    <th>Categoria</th>
                                    <th>Valor</th>
                                    <th>Vencimento</th>
                                    <th>Pagamento</th>
                                    <th>Situação</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if (empty($despesas)): ?>

                                    <tr>
                                        <td colspan="7" class="despesas-vazio">
                                            Nenhuma despesa cadastrada.
                                        </td>
                                    </tr>

                                <?php else: ?>

                                    <?php foreach ($despesas as $despesa): ?>

                                        <tr>
                                            <td><?= escapar($despesa['descricao']) ?></td>

                                            <td><?= escapar($despesa['categoria']) ?></td>

                                            <td>
                                                R$ <?= number_format((float) $despesa['valor'], 2, ',', '.') ?>
                                            </td>

                                            <td>
                                                <?= escapar(formatarData($despesa['data_vencimento'])) ?>
                                            </td>

                                            <td>
                                                <?= escapar(formatarData($despesa['data_pagamento'])) ?>
                                            </td>

                                            <td>
                                                <span class="despesas-status <?= escapar($despesa['status']) ?>">
                                                    <?= $despesa['status'] === 'pago' ? 'Pago' : 'Pendente' ?>
                                                </span>
                                            </td>

                                            <td>
                                                <div class="despesas-acoes">

                                                    <a
                                                        href="despesas.php?editar=<?= (int) $despesa['id_despesa'] ?>"
                                                        class="despesas-acao"
                                                        title="Editar"
                                                        style="text-decoration: none;"
                                                    >
                                                        <span class="material-symbols-rounded">edit</span>
                                                    </a>

                                                    <form method="POST"
                                                          action="despesas.php"
                                                          onsubmit="return confirm('Deseja realmente excluir esta despesa?');">

                                                        <input type="hidden" name="csrf_token"
                                                               value="<?= escapar($_SESSION['csrf_despesas']) ?>">

                                                        <input type="hidden" name="acao" value="excluir">

                                                        <input type="hidden" name="id_despesa"
                                                               value="<?= (int) $despesa['id_despesa'] ?>">

                                                        <button type="submit"
                                                                class="despesas-acao excluir"
                                                                title="Excluir">
                                                            <span class="material-symbols-rounded">delete</span>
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
