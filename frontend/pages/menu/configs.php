

<?php

require_once __DIR__ . "/../../../backend/config/auth.php";
require_once __DIR__ . "/../../../backend/config/database.php";

$dados = [
    "nome" => "—",
    "email" => "—",
    "perfil" => "—",
    "razao_social" => "—",
    "nome_empresa" => "—",
    "cnpj" => "—",
    "email_empresa" => "—",
    "telefone" => "—",
    "cep" => "—",
    "cidade" => "—",
    "regime_tributario" => "—"
];

try {
    $banco = new Database();
    $conexao = $banco->conectar();

    $sql = '
        SELECT
            u.nome,
            u.email,
            u.perfil,
            e.razao_social,
            e.nome_empresa,
            e.cnpj,
            e.email AS email_empresa,
            e.telefone,
            e.cep,
            e.cidade,
            e.regime_tributario
        FROM "USUARIOS" u
        INNER JOIN "EMPRESAS" e
            ON e.id_empresa = u.id_empresa
        WHERE
            u.id_usuario = :id_usuario
            AND u.id_empresa = :id_empresa
    ';

    $consulta = $conexao->prepare($sql);

    $consulta->execute([
        ":id_usuario" => $_SESSION["usuario"]["id_usuario"],
        ":id_empresa" => $_SESSION["empresa"]["id_empresa"]
    ]);

    $resultado = $consulta->fetch(PDO::FETCH_ASSOC);

    if ($resultado) {
        $dados = array_merge($dados, $resultado);
    }

} catch (PDOException $erro) {
    error_log("Erro ao carregar configurações: " . $erro->getMessage());
}

$perfilFormatado = $dados["perfil"] === "administrador"
    ? "Administrador"
    : ($dados["perfil"] === "operador" ? "Operador" : "—");

function exibirDado($valor) {
    $valor = trim((string) ($valor ?? ""));
    return htmlspecialchars(
        $valor !== "" ? $valor : "—",
        ENT_QUOTES,
        "UTF-8"
    );
}

?>

<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION["csrf_senha"])) {
    $_SESSION["csrf_senha"] = bin2hex(random_bytes(32));
}

$mensagemSenha = $_SESSION["mensagem_senha"] ?? null;
unset($_SESSION["mensagem_senha"]);

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Configurações | Oryon ERP</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="../../styles/configuracoes.css">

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

            <main class="configuracoes">

                <!-- CABEÇALHO -->
                <header class="configuracoes-header">
                    <div>
                        <span class="configuracoes-etiqueta">
                            Administração do sistema
                        </span>

                        <h1>Configurações</h1>

                        <p>
                            Consulte as informações da sua conta e da sua empresa.
                        </p>
                    </div>
                </header>

                <!-- PERFIL DA CONTA -->
                <section class="configuracoes-painel">

                    <div class="configuracoes-painel-header">
                        <div class="configuracoes-icone">
                            <span class="material-symbols-rounded">person</span>
                        </div>

                        <div>
                            <h2>Perfil da conta</h2>
                            <p>Informações do administrador responsável pelo sistema.</p>
                        </div>
                    </div>

                    <div class="configuracoes-informacoes">

                        <div class="configuracoes-informacao">
                            <span>Nome completo</span>
                          <strong><?= exibirDado($dados["nome"]) ?></strong>
                        </div>

                        <div class="configuracoes-informacao">
                            <span>E-mail de acesso</span>
                          <strong><?= exibirDado($dados["email"]) ?></strong>
                        </div>

                        <div class="configuracoes-informacao">
                            <span>Tipo de perfil</span>
                           <strong><?= exibirDado($perfilFormatado) ?></strong>
                        </div>

                    </div>

                </section>

                <!-- DADOS DA EMPRESA -->
                <section class="configuracoes-painel">

                    <div class="configuracoes-painel-header">
                        <div class="configuracoes-icone">
                            <span class="material-symbols-rounded">business</span>
                        </div>

                        <div>
                            <h2>Dados da empresa</h2>
                            <p>Informações cadastrais da empresa vinculada à conta.</p>
                        </div>
                    </div>

                    <div class="configuracoes-informacoes">

                        <div class="configuracoes-informacao">
                            <span>Razão social</span>
                            <strong><?= exibirDado($dados["razao_social"]) ?></strong>
                        </div>

                        <div class="configuracoes-informacao">
                            <span>Nome fantasia</span>
                            <strong><?= exibirDado($dados["nome_empresa"]) ?></strong>
                        </div>

                        <div class="configuracoes-informacao">
                            <span>CNPJ</span>
                            <strong><?= exibirDado($dados["cnpj"]) ?></strong>
                        </div>

                        <div class="configuracoes-informacao">
                            <span>E-mail de contato</span>
                            <strong><?= exibirDado($dados["email_empresa"]) ?></strong>
                        </div>

                        <div class="configuracoes-informacao">
                            <span>Telefone</span>
                            <strong><?= exibirDado($dados["telefone"]) ?></strong>
                        </div>

                        <div class="configuracoes-informacao">
                            <span>CEP</span>
                            <strong><?= exibirDado($dados["cep"]) ?></strong>
                        </div>

                        <div class="configuracoes-informacao">
                            <span>Cidade</span>
                            <strong><?= exibirDado($dados["cidade"]) ?></strong>
                        </div>

                        <div class="configuracoes-informacao">
                            <span>Regime tributário</span>
                            <strong><?= exibirDado($dados["regime_tributario"]) ?></strong>
                        </div>

                    </div>

                </section>

                <!-- SEGURANÇA -->
                <section class="configuracoes-painel">

                    <div class="configuracoes-painel-header">
                        <div class="configuracoes-icone">
                            <span class="material-symbols-rounded">shield</span>
                        </div>

                        <div>
                            <h2>Segurança</h2>
                            <p>Gerencie a segurança da sua conta.</p>
                        </div>
                    </div>

                    <div class="configuracoes-opcao">
                        <div class="configuracoes-opcao-texto">
                            <strong>Senha da conta</strong>
                            <p>
                                Mantenha sua conta protegida utilizando uma senha segura.
                            </p>
                        </div>

                       
<details class="configuracoes-alterar-senha">
    <summary class="configuracoes-btn configuracoes-btn-secundario">
        <span class="material-symbols-rounded">lock_reset</span>
        Alterar senha
    </summary>

    <form
        action="../../../backend/pages/alterar_senha.php"
        method="POST"
        class="form-alterar-senha"
    >

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_senha'], ENT_QUOTES, 'UTF-8') ?>"
        >

        <label for="senha_atual">Senha atual</label>
        <input
            type="password"
            id="senha_atual"
            name="senha_atual"
            autocomplete="current-password"
            required
        >

        <label for="nova_senha">Nova senha</label>
        <input
            type="password"
            id="nova_senha"
            name="nova_senha"
            minlength="8"
            autocomplete="new-password"
            required
        >

        <label for="confirmar_senha">Confirmar nova senha</label>
        <input
            type="password"
            id="confirmar_senha"
            name="confirmar_senha"
            minlength="8"
            autocomplete="new-password"
            required
        >

        <button
            type="submit"
            class="configuracoes-btn configuracoes-btn-secundario"
        >
            Salvar nova senha
        </button>

    </form>
</details>
<?php if ($mensagemSenha): ?>
    <p class="mensagem-senha <?= htmlspecialchars($mensagemSenha["tipo"]) ?>">
        <?= htmlspecialchars($mensagemSenha["texto"], ENT_QUOTES, "UTF-8") ?>
    </p>
<?php endif; ?>
                    </div>

                </section>

                <!-- SOBRE O ORYON -->
                <section class="configuracoes-painel">

                    <div class="configuracoes-painel-header">
                        <div class="configuracoes-icone">
                            <span class="material-symbols-rounded">info</span>
                        </div>

                        <div>
                            <h2>Sobre o Oryon</h2>
                            <p>Conheça um pouco mais sobre o sistema.</p>
                        </div>
                    </div>

                    <div class="configuracoes-sobre-conteudo">

                        <div class="configuracoes-sobre-logo">
                            <span class="material-symbols-rounded">inventory_2</span>
                            <h3>Oryon ERP</h3>
                        </div>

                        <p>
                            Sistema de gerenciamento desenvolvido para auxiliar
                            microempresas na organização e no controle de suas atividades.
                        </p>

                        <span class="configuracoes-versao">
                            Versão inicial
                        </span>

                    </div>

                </section>

                <!-- CONTA E SESSÃO -->
                <section class="configuracoes-painel configuracoes-painel-sair">

                    <div class="configuracoes-painel-header">
                        <div class="configuracoes-icone configuracoes-icone-sair">
                            <span class="material-symbols-rounded">logout</span>
                        </div>

                        <div>
                            <h2>Conta e sessão</h2>
                            <p>Encerre seu acesso ao sistema.</p>
                        </div>
                    </div>

                    <div class="configuracoes-opcao">
                        <div class="configuracoes-opcao-texto">
                            <strong>Sair da conta</strong>
                            <p>
                                Encerre sua sessão atual e volte para a tela de login.
                            </p>
                        </div>

                    <form action="../../../backend/pages/logout.php" method="POST">
                        <button
                            type="submit"
                            class="configuracoes-btn configuracoes-btn-sair"
                        >
                            <span class="material-symbols-rounded">logout</span>
                            Sair da conta
                        </button>
                    </form>
                    </div>

                </section>

            </main>

        </div>
    </div>

    <script src="script.js" defer></script>

</body>
</html>
