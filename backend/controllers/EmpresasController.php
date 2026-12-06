
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../config/database.php";

$empresas = [];
$busca = trim($_GET["busca"] ?? "");
$erroEmpresas = "";

$idEmpresaAtual = $_SESSION["empresa"]["id_empresa"] ?? null;

try {

    if (!$idEmpresaAtual) {
        throw new Exception("Não foi possível identificar a empresa do usuário logado.");
    }

    $banco = new Database();
    $conexao = $banco->conectar();

    $sql = '
        SELECT
            E."id_empresa",
            E."nome_empresa",
            E."razao_social",
            E."cnpj",
            E."cidade",
            E."email",
            E."telefone",
            E."data_criacao",

            COALESCE(
                (
                    SELECT GROUP_CONCAT(
                        U."nome"
                        ORDER BY U."nome" SEPARATOR \', \'
                    )
                    FROM "USUARIOS" U
                    WHERE U."id_empresa" = E."id_empresa"
                    AND U."perfil" = \'administrador\'
                ),
                \'Não informado\'
            ) AS proprietarios

        FROM "EMPRESAS" E

        WHERE E."id_empresa" <> :id_empresa_atual

        AND (
            E."nome_empresa" LIKE :busca_nome
            OR E."razao_social" LIKE :busca_razao
            OR E."cnpj" LIKE :busca_cnpj
            OR E."cidade" LIKE :busca_cidade
            OR E."email" LIKE :busca_email
            OR E."telefone" LIKE :busca_telefone

            OR EXISTS (
                SELECT 1
                FROM "USUARIOS" U
                WHERE U."id_empresa" = E."id_empresa"
                AND U."perfil" = \'administrador\'
                AND U."nome" LIKE :busca_proprietario
            )
        )

        ORDER BY E."nome_empresa" ASC
    ';

    $termoBusca = "%" . $busca . "%";

    $stmt = $conexao->prepare($sql);

    $stmt->execute([
        ":id_empresa_atual" => $idEmpresaAtual,
        ":busca_nome" => $termoBusca,
        ":busca_razao" => $termoBusca,
        ":busca_cnpj" => $termoBusca,
        ":busca_cidade" => $termoBusca,
        ":busca_email" => $termoBusca,
        ":busca_telefone" => $termoBusca,
        ":busca_proprietario" => $termoBusca
    ]);

    $empresas = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    $erroEmpresas = "Erro ao consultar as empresas no banco de dados.";

} catch (Exception $e) {

    $erroEmpresas = $e->getMessage();
}
    
