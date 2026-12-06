
<?php

require_once __DIR__ . "/../config/database.php";

// Aceita somente POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Método não permitido.");
}

// Dados da empresa
$razao = trim($_POST["razao"] ?? "");
$fantasia = trim($_POST["fantasia"] ?? "");
$cnpj = preg_replace('/\D/', '', $_POST["cnpj"] ?? "");
$email = trim($_POST["email"] ?? "");
$telefone = trim($_POST["telefone"] ?? "");
$regime = trim($_POST["regime"] ?? "");
$cep = trim($_POST["cep"] ?? "");
$cidade = trim($_POST["cidade"] ?? "");

// Dados do administrador
$adminNome = trim($_POST["admin_nome"] ?? "");
$adminEmail = trim($_POST["admin_email"] ?? "");
$adminSenha = $_POST["admin_senha"] ?? "";
$confirmarSenha = $_POST["confirmar_senha"] ?? "";

// Validações básicas
if (
    $razao === "" ||
    $fantasia === "" ||
    strlen($cnpj) !== 14 ||
    $email === "" ||
    $telefone === "" ||
    $regime === "" ||
    $adminNome === "" ||
    $adminEmail === "" ||
    $adminSenha === ""
) {
    exit("Preencha corretamente todos os campos obrigatórios.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
    exit("Informe e-mails válidos.");
}

if (strlen($adminSenha) < 8) {
    exit("A senha deve possuir pelo menos 8 caracteres.");
}

if ($adminSenha !== $confirmarSenha) {
    exit("As senhas não coincidem.");
}

try {

    $banco = new Database();
    $conexao = $banco->conectar();

    // Inicia a transação
    $conexao->beginTransaction();

    // Verifica se o CNPJ já está cadastrado
    $sqlCnpj = 'SELECT 1
                FROM "EMPRESAS"
                WHERE "cnpj" = :cnpj';

    $consultaCnpj = $conexao->prepare($sqlCnpj);
    $consultaCnpj->execute([
        ":cnpj" => $cnpj
    ]);

    if ($consultaCnpj->fetchColumn()) {
        $conexao->rollBack();
        exit("Este CNPJ já possui cadastro no Oryon.");
    }

    // Verifica se o e-mail do administrador já existe
    $sqlEmail = 'SELECT 1
                 FROM "USUARIOS"
                 WHERE "email" = :email';

    $consultaEmail = $conexao->prepare($sqlEmail);
    $consultaEmail->execute([
        ":email" => $adminEmail
    ]);

    if ($consultaEmail->fetchColumn()) {
        $conexao->rollBack();
        exit("Este e-mail de acesso já está cadastrado.");
    }

    // Cadastra a empresa
    $sqlEmpresa = 'INSERT INTO "EMPRESAS"
        ("razao_social", "nome_empresa", "cnpj", "email",
         "telefone", "regime_tributario", "cep", "cidade")
        VALUES
        (:razao, :nome, :cnpj, :email,
         :telefone, :regime, :cep, :cidade)';

    $consultaEmpresa = $conexao->prepare($sqlEmpresa);

    $consultaEmpresa->execute([
        ":razao" => $razao,
        ":nome" => $fantasia,
        ":cnpj" => $cnpj,
        ":email" => $email,
        ":telefone" => $telefone,
        ":regime" => $regime,
        ":cep" => $cep !== "" ? $cep : null,
        ":cidade" => $cidade !== "" ? $cidade : null
    ]);

    $idEmpresa = (int) $conexao->lastInsertId();

    // Protege a senha
    $senhaHash = password_hash(
        $adminSenha,
        PASSWORD_DEFAULT
    );

    // Cadastra o administrador vinculado à empresa
    $sqlUsuario = 'INSERT INTO "USUARIOS"
        ("id_empresa", "nome", "email", "senha_hash", "perfil")
        VALUES
        (:empresa, :nome, :email, :senha, :perfil)';

    $consultaUsuario = $conexao->prepare($sqlUsuario);

    $consultaUsuario->execute([
        ":empresa" => $idEmpresa,
        ":nome" => $adminNome,
        ":email" => $adminEmail,
        ":senha" => $senhaHash,
        ":perfil" => "administrador"
    ]);

    $idUsuario = (int) $conexao->lastInsertId();

    // Confirma o cadastro da empresa e do administrador
    $conexao->commit();

    // Cria a sessão automaticamente
    session_regenerate_id(true);

    $_SESSION["usuario"] = [
        "id_usuario" => $idUsuario,
        "nome" => $adminNome,
        "email" => $adminEmail,
        "perfil" => "administrador"
    ];

    $_SESSION["empresa"] = [
        "id_empresa" => $idEmpresa,
        "nome_empresa" => $fantasia
    ];

    // Entra diretamente no menu
    header("Location: ../../frontend/pages/menu/index.php");
    exit;

} catch (PDOException $erro) {

    if (isset($conexao) && $conexao->inTransaction()) {
        $conexao->rollBack();
    }

    error_log($erro->getMessage());

    http_response_code(500);

    exit(
        "ERRO TÉCNICO: " .
        htmlspecialchars($erro->getMessage(), ENT_QUOTES, "UTF-8")
    );
}
