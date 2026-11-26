
<?php

session_start();

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . "/../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Método não permitido."
    ]);
    exit;
}

$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"] ?? "";

if (empty($email) || empty($senha)) {
    http_response_code(400);
    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Preencha o e-mail e a senha."
    ]);
    exit;
}

try {

    $banco = new Database();
    $conexao = $banco->conectar();

    $sql = 'SELECT id_usuario, id_empresa, nome, email, senha_hash, perfil
            FROM "USUARIOS"
            WHERE email = :email';

    $consulta = $conexao->prepare($sql);

    $consulta->execute([
        ":email" => $email
    ]);

    $usuario = $consulta->fetch(PDO::FETCH_ASSOC);

    if (!$usuario || !password_verify($senha, $usuario["senha_hash"])) {
        http_response_code(401);
        echo json_encode([
            "sucesso" => false,
            "mensagem" => "E-mail ou senha incorretos."
        ]);
        exit;
    }

    if ($usuario["id_empresa"] === null) {
        http_response_code(401);
        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Usuário não vinculado a uma empresa."
        ]);
        exit;
    }

    session_regenerate_id(true);

    $_SESSION["id_usuario"] = $usuario["id_usuario"];
    $_SESSION["id_empresa"] = $usuario["id_empresa"];
    $_SESSION["nome"] = $usuario["nome"];
    $_SESSION["email"] = $usuario["email"];
    $_SESSION["perfil"] = $usuario["perfil"];

    echo json_encode([
        "sucesso" => true,
        "mensagem" => "Login realizado com sucesso!",
        "usuario" => [
            "nome" => $usuario["nome"],
            "perfil" => $usuario["perfil"]
        ]
    ]);

} catch (PDOException $erro) {

    error_log($erro->getMessage());

    http_response_code(500);
    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Erro ao realizar o login."
    ]);

}
