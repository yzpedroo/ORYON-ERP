
<?php

session_start();

// Caminho de retorno para configurações.
$paginaConfiguracoes = "../../frontend/pages/menu/configs.php";
$paginaLogin = "../../frontend/pages/login/index.php";

function voltarConfiguracoes($mensagem, $tipo = "erro") {
    $_SESSION["mensagem_senha"] = [
        "texto" => $mensagem,
        "tipo" => $tipo
    ];

    header("Location: ../../frontend/pages/menu/configs.php");
    exit;
}

// Só permite envio pelo formulário.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: " . $paginaConfiguracoes);
    exit;
}

// Verifica se existe usuário autenticado.
if (
    empty($_SESSION["usuario"]["id_usuario"]) ||
    empty($_SESSION["empresa"]["id_empresa"])
) {
    header("Location: " . $paginaLogin);
    exit;
}

// Proteção contra envio externo do formulário.
if (
    empty($_SESSION["csrf_senha"]) ||
    empty($_POST["csrf_token"]) ||
    !hash_equals($_SESSION["csrf_senha"], $_POST["csrf_token"])
) {
    voltarConfiguracoes("Solicitação inválida. Atualize a página e tente novamente.");
}

$senhaAtual = $_POST["senha_atual"] ?? "";
$novaSenha = $_POST["nova_senha"] ?? "";
$confirmarSenha = $_POST["confirmar_senha"] ?? "";

// Verifica os campos.
if ($senhaAtual === "" || $novaSenha === "" || $confirmarSenha === "") {
    voltarConfiguracoes("Preencha todos os campos.");
}

// Exige pelo menos 8 caracteres.
if (strlen($novaSenha) < 8) {
    voltarConfiguracoes("A nova senha deve possuir pelo menos 8 caracteres.");
}

// Verifica se as senhas coincidem.
if ($novaSenha !== $confirmarSenha) {
    voltarConfiguracoes("A confirmação da nova senha não corresponde.");
}

if ($senhaAtual === $novaSenha) {
    voltarConfiguracoes("A nova senha deve ser diferente da senha atual.");
}

require_once __DIR__ . "/../config/database.php";

try {

    $banco = new Database();
    $conexao = $banco->conectar();

    $idUsuario = $_SESSION["usuario"]["id_usuario"];
    $idEmpresa = $_SESSION["empresa"]["id_empresa"];

    // Busca a senha do usuário autenticado.
    $sql = '
        SELECT "senha_hash"
        FROM "USUARIOS"
        WHERE "id_usuario" = :id_usuario
          AND "id_empresa" = :id_empresa
    ';

    $consulta = $conexao->prepare($sql);

    $consulta->execute([
        ":id_usuario" => $idUsuario,
        ":id_empresa" => $idEmpresa
    ]);

    $usuario = $consulta->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        voltarConfiguracoes("Usuário não encontrado.");
    }

    // Confere a senha atual.
    if (!password_verify($senhaAtual, $usuario["senha_hash"])) {
        voltarConfiguracoes("A senha atual está incorreta.");
    }

    // Gera o hash seguro da nova senha.
    $novoHash = password_hash($novaSenha, PASSWORD_DEFAULT);

    // Atualiza somente a senha do usuário autenticado.
    $sqlAtualizacao = '
        UPDATE "USUARIOS"
        SET "senha_hash" = :senha_hash
        WHERE "id_usuario" = :id_usuario
          AND "id_empresa" = :id_empresa
    ';

    $atualizacao = $conexao->prepare($sqlAtualizacao);

    $atualizacao->execute([
        ":senha_hash" => $novoHash,
        ":id_usuario" => $idUsuario,
        ":id_empresa" => $idEmpresa
    ]);

    if ($atualizacao->rowCount() !== 1) {
        voltarConfiguracoes("Não foi possível atualizar a senha.");
    }

    voltarConfiguracoes("Senha alterada com sucesso!", "sucesso");

} catch (PDOException $erro) {

    error_log("Erro ao alterar senha: " . $erro->getMessage());

    voltarConfiguracoes("Ocorreu um erro ao alterar a senha. Tente novamente.");
}
