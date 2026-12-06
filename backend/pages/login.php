
<?php

session_start();

require_once __DIR__ . "/../config/database.php";

// Redireciona ao login com uma mensagem de erro.
function voltarParaLogin($mensagem) {
    $_SESSION["login_erro"] = $mensagem;

header("Location: ../../frontend/pages/login/index.php");    exit;
}

// Só aceita envio pelo formulário.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    voltarParaLogin("Acesse o sistema pelo formulário de login.");
}

$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"] ?? "";

if ($email === "" || $senha === "") {
    voltarParaLogin("Preencha o e-mail e a senha.");
}

try {
    $banco = new Database();
    $conexao = $banco->conectar();

    $sql = '
        SELECT
            u.id_usuario,
            u.id_empresa,
            u.nome,
            u.email,
            u.senha_hash,
            u.perfil,
            e.nome_empresa
        FROM "USUARIOS" u
        INNER JOIN "EMPRESAS" e
            ON e.id_empresa = u.id_empresa
        WHERE u.email = :email
    ';

    $consulta = $conexao->prepare($sql);

    $consulta->execute([
        ":email" => $email
    ]);

    $usuario = $consulta->fetch(PDO::FETCH_ASSOC);

    // Verifica se o usuário existe e se a senha está correta.
    if (
        !$usuario ||
        !password_verify($senha, $usuario["senha_hash"])
    ) {
        voltarParaLogin("E-mail ou senha incorretos.");
    }

    // Renova o identificador da sessão.
    session_regenerate_id(true);

    // Guarda os dados do usuário.
    $_SESSION["usuario"] = [
        "id_usuario" => $usuario["id_usuario"],
        "nome" => $usuario["nome"],
        "email" => $usuario["email"],
        "perfil" => $usuario["perfil"]
    ];

    // Guarda os dados da empresa vinculada.
    $_SESSION["empresa"] = [
        "id_empresa" => $usuario["id_empresa"],
        "nome_empresa" => $usuario["nome_empresa"]
    ];

    // Limpa eventual mensagem de erro anterior.
    unset($_SESSION["login_erro"]);

    // Entra no sistema.
header("Location: ../../frontend/pages/menu/index.php");    exit;

} catch (PDOException $erro) {

    error_log($erro->getMessage());

    voltarParaLogin(
        "Não foi possível realizar o login. Tente novamente."
    );
}
