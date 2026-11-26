
<?php

require_once __DIR__ . "/../config/database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Dados da empresa
    $razao = $_POST["razao"];
    $fantasia = $_POST["fantasia"];
    $cnpj = $_POST["cnpj"];
    $email = $_POST["email"];
    $telefone = $_POST["telefone"];
    $regime = $_POST["regime"];
    $cep = $_POST["cep"] ?? null;
    $cidade = $_POST["cidade"] ?? null;

    // Dados do administrador
    $adminNome = $_POST["admin_nome"];
    $adminEmail = $_POST["admin_email"];
    $adminSenha = $_POST["admin_senha"];

    try {

        $banco = new Database();
        $conexao = $banco->conectar();

        // Inicia a transação
        $conexao->beginTransaction();

        // Cadastra a empresa

// Verifica se a empresa já existe pelo CNPJ
$sqlBusca = 'SELECT "id_empresa"
             FROM "EMPRESAS"
             WHERE "cnpj" = :cnpj';

$busca = $conexao->prepare($sqlBusca);

$busca->execute([
    ":cnpj" => $cnpj
]);

$idEmpresa = $busca->fetchColumn();

// Se não existir, cadastra a empresa
if (!$idEmpresa) {

    $sql = 'INSERT INTO "EMPRESAS"
    ("razao_social", "nome_empresa", "cnpj", "email",
    "telefone", "regime_tributario", "cep", "cidade")
    VALUES
    (:razao, :nome, :cnpj, :email, :telefone, :regime, :cep, :cidade)
    RETURNING "id_empresa"';

    $comando = $conexao->prepare($sql);

    $comando->execute([
        ":razao" => $razao,
        ":nome" => $fantasia,
        ":cnpj" => $cnpj,
        ":email" => $email,
        ":telefone" => $telefone,
        ":regime" => $regime,
        ":cep" => $cep,
        ":cidade" => $cidade
    ]);
        // Recupera o ID da empresa
    $idEmpresa = $comando->fetchColumn();
}





        // Protege a senha do administrador
        $senhaHash = password_hash($adminSenha, PASSWORD_DEFAULT);

        // Cadastra o administrador
        $sqlUsuario = 'INSERT INTO "USUARIOS"
        ("nome", "email", "senha_hash", "id_empresa")
        VALUES
        (:nome, :email, :senha, :empresa)';

        $comandoUsuario = $conexao->prepare($sqlUsuario);

        $comandoUsuario->execute([
            ":nome" => $adminNome,
            ":email" => $adminEmail,
            ":senha" => $senhaHash,
            ":empresa" => $idEmpresa
        ]);

        // Confirma os dois cadastros
        $conexao->commit();

        echo "Empresa e administrador cadastrados com sucesso!";

    } catch (PDOException $erro) {

        // Desfaz os cadastros caso aconteça algum erro
        if (isset($conexao) && $conexao->inTransaction()) {
            $conexao->rollBack();
        }

        error_log($erro->getMessage());

        echo "Erro ao cadastrar empresa e administrador.";
    }
}
