
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../config/database.php";

$fornecedores = [];
$produtos = [];
$compras = [];
$fornecedorEdicao = null;

$quantidadeFornecedores = 0;
$quantidadeCompras = 0;
$totalCompras = 0;

$buscaFornecedor = trim($_GET["busca"] ?? "");
$mensagem = "";
$tipoMensagem = "sucesso";

$idEmpresa = $_SESSION["empresa"]["id_empresa"] ?? null;
$idUsuario = $_SESSION["usuario"]["id_usuario"] ?? null;

$dataAtual = date("Y-m-d");

if (!isset($_SESSION["csrf_fornecedores"])) {
    $_SESSION["csrf_fornecedores"] = bin2hex(random_bytes(32));
}

$csrfFornecedores = $_SESSION["csrf_fornecedores"];

try {

    if (!$idEmpresa || !$idUsuario) {
        throw new Exception("Sessão inválida. Faça login novamente.");
    }

    $banco = new Database();
    $conexao = $banco->conectar();

    /*
    |--------------------------------------------------------------------------
    | PROCESSAMENTO DOS FORMULÁRIOS
    |--------------------------------------------------------------------------
    */

    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $token = $_POST["csrf_token"] ?? "";

        if (!hash_equals($csrfFornecedores, $token)) {
            throw new Exception("Solicitação inválida. Atualize a página e tente novamente.");
        }

        $acao = $_POST["acao"] ?? "";

        /*
        |--------------------------------------------------------------------------
        | CADASTRAR FORNECEDOR
        |--------------------------------------------------------------------------
        */

        if ($acao === "cadastrar_fornecedor") {

            $nome = trim($_POST["nome"] ?? "");
            $cnpj = trim($_POST["cnpj"] ?? "");
            $email = trim($_POST["email"] ?? "");
            $telefone = trim($_POST["telefone"] ?? "");
            $endereco = trim($_POST["endereco"] ?? "");

            if ($nome === "" || $cnpj === "" || $email === "" || $telefone === "") {
                throw new Exception("Preencha todos os campos obrigatórios do fornecedor.");
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new Exception("Informe um e-mail válido.");
            }

            $sql = '
                INSERT INTO "FORNECEDORES"
                (
                    "id_empresa",
                    "nome",
                    "cnpj",
                    "email",
                    "telefone",
                    "endereco"
                )
                VALUES
                (
                    :id_empresa,
                    :nome,
                    :cnpj,
                    :email,
                    :telefone,
                    :endereco
                )
            ';

            $stmt = $conexao->prepare($sql);

            $stmt->execute([
                ":id_empresa" => $idEmpresa,
                ":nome" => $nome,
                ":cnpj" => $cnpj,
                ":email" => $email,
                ":telefone" => $telefone,
                ":endereco" => $endereco !== "" ? $endereco : null
            ]);

            header("Location: " . $_SERVER["PHP_SELF"] . "?sucesso=fornecedor_cadastrado");
            exit;
        }

        /*
        |--------------------------------------------------------------------------
        | EDITAR FORNECEDOR
        |--------------------------------------------------------------------------
        */

        elseif ($acao === "atualizar_fornecedor") {

            $idFornecedor = filter_var(
                $_POST["id_fornecedor"] ?? null,
                FILTER_VALIDATE_INT
            );

            $nome = trim($_POST["nome"] ?? "");
            $cnpj = trim($_POST["cnpj"] ?? "");
            $email = trim($_POST["email"] ?? "");
            $telefone = trim($_POST["telefone"] ?? "");
            $endereco = trim($_POST["endereco"] ?? "");

            if (!$idFornecedor || $nome === "" || $cnpj === "" || $email === "" || $telefone === "") {
                throw new Exception("Preencha corretamente os dados do fornecedor.");
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new Exception("Informe um e-mail válido.");
            }

            $sql = '
                UPDATE "FORNECEDORES"
                SET
                    "nome" = :nome,
                    "cnpj" = :cnpj,
                    "email" = :email,
                    "telefone" = :telefone,
                    "endereco" = :endereco
                WHERE "id_fornecedor" = :id_fornecedor
                AND "id_empresa" = :id_empresa
            ';

            $stmt = $conexao->prepare($sql);

            $stmt->execute([
                ":nome" => $nome,
                ":cnpj" => $cnpj,
                ":email" => $email,
                ":telefone" => $telefone,
                ":endereco" => $endereco !== "" ? $endereco : null,
                ":id_fornecedor" => $idFornecedor,
                ":id_empresa" => $idEmpresa
            ]);

            if ($stmt->rowCount() === 0) {
                $verificar = $conexao->prepare('
                    SELECT 1
                    FROM "FORNECEDORES"
                    WHERE "id_fornecedor" = :id
                    AND "id_empresa" = :empresa
                ');

                $verificar->execute([
                    ":id" => $idFornecedor,
                    ":empresa" => $idEmpresa
                ]);

                if (!$verificar->fetchColumn()) {
                    throw new Exception("Fornecedor não encontrado.");
                }
            }

            header("Location: " . $_SERVER["PHP_SELF"] . "?sucesso=fornecedor_atualizado");
            exit;
        }

        /*
        |--------------------------------------------------------------------------
        | EXCLUIR FORNECEDOR
        |--------------------------------------------------------------------------
        */

        elseif ($acao === "excluir_fornecedor") {

            $idFornecedor = filter_var(
                $_POST["id_fornecedor"] ?? null,
                FILTER_VALIDATE_INT
            );

            if (!$idFornecedor) {
                throw new Exception("Fornecedor inválido.");
            }

            $verificar = $conexao->prepare('
                SELECT COUNT(*)
                FROM "COMPRAS"
                WHERE "id_fornecedor" = :id_fornecedor
                AND "id_empresa" = :id_empresa
            ');

            $verificar->execute([
                ":id_fornecedor" => $idFornecedor,
                ":id_empresa" => $idEmpresa
            ]);

            if ((int) $verificar->fetchColumn() > 0) {
                throw new Exception("Este fornecedor possui compras registradas e não pode ser excluído.");
            }

            $stmt = $conexao->prepare('
                DELETE FROM "FORNECEDORES"
                WHERE "id_fornecedor" = :id_fornecedor
                AND "id_empresa" = :id_empresa
            ');

            $stmt->execute([
                ":id_fornecedor" => $idFornecedor,
                ":id_empresa" => $idEmpresa
            ]);

            if ($stmt->rowCount() === 0) {
                throw new Exception("Fornecedor não encontrado.");
            }

            header("Location: " . $_SERVER["PHP_SELF"] . "?sucesso=fornecedor_excluido");
            exit;
        }

        /*
        |--------------------------------------------------------------------------
        | REGISTRAR COMPRA
        |--------------------------------------------------------------------------
        */

        elseif ($acao === "registrar_compra") {

            $idFornecedor = filter_var(
                $_POST["id_fornecedor"] ?? null,
                FILTER_VALIDATE_INT
            );

            $idProduto = filter_var(
                $_POST["id_produto"] ?? null,
                FILTER_VALIDATE_INT
            );

            $quantidade = filter_var(
                $_POST["quantidade"] ?? null,
                FILTER_VALIDATE_INT
            );

            $precoUnitario = str_replace(",", ".", trim($_POST["preco_unitario"] ?? ""));

            $dataCompra = $_POST["data_compra"] ?? "";
            $status = $_POST["status"] ?? "";

            if (!$idFornecedor || !$idProduto || !$quantidade || $quantidade < 1) {
                throw new Exception("Selecione o fornecedor, o produto e informe uma quantidade válida.");
            }

            if (!is_numeric($precoUnitario) || (float) $precoUnitario < 0) {
                throw new Exception("Informe um preço unitário válido.");
            }

            $precoUnitario = (float) $precoUnitario;

            $dataObjeto = DateTime::createFromFormat("Y-m-d", $dataCompra);

            if (!$dataObjeto || $dataObjeto->format("Y-m-d") !== $dataCompra) {
                throw new Exception("Informe uma data de compra válida.");
            }

            if (!in_array($status, ["pendente", "concluida", "cancelada"], true)) {
                throw new Exception("Selecione um status válido para a compra.");
            }

            $stmtFornecedor = $conexao->prepare('
                SELECT "id_fornecedor"
                FROM "FORNECEDORES"
                WHERE "id_fornecedor" = :id_fornecedor
                AND "id_empresa" = :id_empresa
            ');

            $stmtFornecedor->execute([
                ":id_fornecedor" => $idFornecedor,
                ":id_empresa" => $idEmpresa
            ]);

            if (!$stmtFornecedor->fetch()) {
                throw new Exception("O fornecedor selecionado não pertence à sua empresa.");
            }

            $stmtProduto = $conexao->prepare('
                SELECT "id_produto"
                FROM "PRODUTOS"
                WHERE "id_produto" = :id_produto
                AND "id_empresa" = :id_empresa
                AND "ativo" = TRUE
            ');

            $stmtProduto->execute([
                ":id_produto" => $idProduto,
                ":id_empresa" => $idEmpresa
            ]);

            if (!$stmtProduto->fetch()) {
                throw new Exception("O produto selecionado não está disponível na sua empresa.");
            }

            $subtotal = round($quantidade * $precoUnitario, 2);

            $conexao->beginTransaction();

            try {

                $stmtCompra = $conexao->prepare('
                    INSERT INTO "COMPRAS"
                    (
                        "id_empresa",
                        "id_fornecedor",
                        "id_usuario",
                        "data_compra",
                        "total",
                        "status"
                    )
                    VALUES
                    (
                        :id_empresa,
                        :id_fornecedor,
                        :id_usuario,
                        :data_compra,
                        :total,
                        :status
                    )
                ');

                $stmtCompra->execute([
                    ":id_empresa" => $idEmpresa,
                    ":id_fornecedor" => $idFornecedor,
                    ":id_usuario" => $idUsuario,
                    ":data_compra" => $dataCompra,
                    ":total" => $subtotal,
                    ":status" => $status
                ]);

                $idCompra = (int) $conexao->lastInsertId();

                $stmtItem = $conexao->prepare('
                    INSERT INTO "COMPRAS_PRODUTOS"
                    (
                        "id_empresa",
                        "id_compra",
                        "id_produto",
                        "quantidade",
                        "preco_unitario",
                        "subtotal"
                    )
                    VALUES
                    (
                        :id_empresa,
                        :id_compra,
                        :id_produto,
                        :quantidade,
                        :preco_unitario,
                        :subtotal
                    )
                ');

                $stmtItem->execute([
                    ":id_empresa" => $idEmpresa,
                    ":id_compra" => $idCompra,
                    ":id_produto" => $idProduto,
                    ":quantidade" => $quantidade,
                    ":preco_unitario" => $precoUnitario,
                    ":subtotal" => $subtotal
                ]);

                // Compras concluídas aumentam o estoque.
                if ($status === "concluida") {

                    $stmtEstoque = $conexao->prepare('
                        UPDATE "PRODUTOS"
                        SET "estoque_atual" = "estoque_atual" + :quantidade
                        WHERE "id_produto" = :id_produto
                        AND "id_empresa" = :id_empresa
                        AND "ativo" = TRUE
                    ');

                    $stmtEstoque->execute([
                        ":quantidade" => $quantidade,
                        ":id_produto" => $idProduto,
                        ":id_empresa" => $idEmpresa
                    ]);

                    if ($stmtEstoque->rowCount() === 0) {
                        throw new Exception("Não foi possível atualizar o estoque do produto.");
                    }
                }

                $conexao->commit();

            } catch (Throwable $e) {

                if ($conexao->inTransaction()) {
                    $conexao->rollBack();
                }

                throw $e;
            }

            header("Location: " . $_SERVER["PHP_SELF"] . "?sucesso=compra_registrada");
            exit;
        }

        /*
        |--------------------------------------------------------------------------
        | EXCLUIR COMPRA
        |--------------------------------------------------------------------------
        */

        elseif ($acao === "excluir_compra") {

            $idCompra = filter_var(
                $_POST["id_compra"] ?? null,
                FILTER_VALIDATE_INT
            );

            if (!$idCompra) {
                throw new Exception("Compra inválida.");
            }

            $conexao->beginTransaction();

            try {

                $stmtCompra = $conexao->prepare('
                    SELECT "id_compra", "status"
                    FROM "COMPRAS"
                    WHERE "id_compra" = :id_compra
                    AND "id_empresa" = :id_empresa
                    FOR UPDATE
                ');

                $stmtCompra->execute([
                    ":id_compra" => $idCompra,
                    ":id_empresa" => $idEmpresa
                ]);

                $compra = $stmtCompra->fetch(PDO::FETCH_ASSOC);

                if (!$compra) {
                    throw new Exception("Compra não encontrada.");
                }

                $stmtItens = $conexao->prepare('
                    SELECT "id_produto", "quantidade"
                    FROM "COMPRAS_PRODUTOS"
                    WHERE "id_compra" = :id_compra
                    AND "id_empresa" = :id_empresa
                ');

                $stmtItens->execute([
                    ":id_compra" => $idCompra,
                    ":id_empresa" => $idEmpresa
                ]);

                $itens = $stmtItens->fetchAll(PDO::FETCH_ASSOC);

                // Se a compra foi concluída, desfaz a entrada no estoque.
                if ($compra["status"] === "concluida") {

                    foreach ($itens as $item) {

                        $stmtEstoque = $conexao->prepare('
                            UPDATE "PRODUTOS"
                            SET "estoque_atual" = "estoque_atual" - :quantidade
                            WHERE "id_produto" = :id_produto
                            AND "id_empresa" = :id_empresa
                            AND "estoque_atual" >= :quantidade
                        ');

                        $stmtEstoque->execute([
                            ":quantidade" => $item["quantidade"],
                            ":id_produto" => $item["id_produto"],
                            ":id_empresa" => $idEmpresa
                        ]);

                        if ($stmtEstoque->rowCount() === 0) {
                            throw new Exception("Não é possível excluir a compra: o estoque atual não permite desfazer essa entrada.");
                        }
                    }
                }

                $stmtExcluirItens = $conexao->prepare('
                    DELETE FROM "COMPRAS_PRODUTOS"
                    WHERE "id_compra" = :id_compra
                    AND "id_empresa" = :id_empresa
                ');

                $stmtExcluirItens->execute([
                    ":id_compra" => $idCompra,
                    ":id_empresa" => $idEmpresa
                ]);

                $stmtExcluirCompra = $conexao->prepare('
                    DELETE FROM "COMPRAS"
                    WHERE "id_compra" = :id_compra
                    AND "id_empresa" = :id_empresa
                ');

                $stmtExcluirCompra->execute([
                    ":id_compra" => $idCompra,
                    ":id_empresa" => $idEmpresa
                ]);

                $conexao->commit();

            } catch (Throwable $e) {

                if ($conexao->inTransaction()) {
                    $conexao->rollBack();
                }

                throw $e;
            }

            header("Location: " . $_SERVER["PHP_SELF"] . "?sucesso=compra_excluida");
            exit;
        }

    }

    /*
    |--------------------------------------------------------------------------
    | MENSAGENS DE SUCESSO
    |--------------------------------------------------------------------------
    */

    $sucessos = [
        "fornecedor_cadastrado" => "Fornecedor cadastrado com sucesso!",
        "fornecedor_atualizado" => "Fornecedor atualizado com sucesso!",
        "fornecedor_excluido" => "Fornecedor excluído com sucesso!",
        "compra_registrada" => "Compra registrada com sucesso!",
        "compra_excluida" => "Compra excluída com sucesso!"
    ];

    $codigoSucesso = $_GET["sucesso"] ?? "";

    if (isset($sucessos[$codigoSucesso])) {
        $mensagem = $sucessos[$codigoSucesso];
    }

    /*
    |--------------------------------------------------------------------------
    | FORNECEDOR PARA EDIÇÃO
    |--------------------------------------------------------------------------
    */

    if (isset($_GET["editar"])) {

        $idEditar = filter_var($_GET["editar"], FILTER_VALIDATE_INT);

        if ($idEditar) {

            $stmt = $conexao->prepare('
                SELECT *
                FROM "FORNECEDORES"
                WHERE "id_fornecedor" = :id_fornecedor
                AND "id_empresa" = :id_empresa
            ');

            $stmt->execute([
                ":id_fornecedor" => $idEditar,
                ":id_empresa" => $idEmpresa
            ]);

            $fornecedorEdicao = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | LISTAGEM DE FORNECEDORES
    |--------------------------------------------------------------------------
    */

    $sqlFornecedores = '
        SELECT *
        FROM "FORNECEDORES"
        WHERE "id_empresa" = :id_empresa
        AND (
            "nome" LIKE :busca_nome
            OR "cnpj" LIKE :busca_cnpj
            OR "telefone" LIKE :busca_telefone
            OR "email" LIKE :busca_email
        )
        ORDER BY "nome" ASC
    ';

    $stmt = $conexao->prepare($sqlFornecedores);

    $termoBusca = "%" . $buscaFornecedor . "%";

    $stmt->execute([
        ":id_empresa" => $idEmpresa,
        ":busca_nome" => $termoBusca,
        ":busca_cnpj" => $termoBusca,
        ":busca_telefone" => $termoBusca,
        ":busca_email" => $termoBusca
    ]);

    $fornecedores = $stmt->fetchAll(PDO::FETCH_ASSOC);

    /*
    |--------------------------------------------------------------------------
    | PRODUTOS DISPONÍVEIS
    |--------------------------------------------------------------------------
    */

    $stmt = $conexao->prepare('
        SELECT "id_produto", "nome", "preco_custo", "estoque_atual"
        FROM "PRODUTOS"
        WHERE "id_empresa" = :id_empresa
        AND "ativo" = TRUE
        ORDER BY "nome" ASC
    ');

    $stmt->execute([
        ":id_empresa" => $idEmpresa
    ]);

    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    /*
    |--------------------------------------------------------------------------
    | HISTÓRICO DE COMPRAS
    |--------------------------------------------------------------------------
    */

    $sqlCompras = '
        SELECT
            C."id_compra",
            C."data_compra",
            C."total",
            C."status",
            F."nome" AS fornecedor,

            COALESCE(
                GROUP_CONCAT(
                    CONCAT(P."nome", \' (\', CP."quantidade", \'x)\'),
                    ORDER BY P."nome" SEPARATOR \', \'
                ),
                \'Sem produtos\'
            ) AS produtos

        FROM "COMPRAS" C

        INNER JOIN "FORNECEDORES" F
            ON F."id_fornecedor" = C."id_fornecedor"
            AND F."id_empresa" = C."id_empresa"

        LEFT JOIN "COMPRAS_PRODUTOS" CP
            ON CP."id_compra" = C."id_compra"
            AND CP."id_empresa" = C."id_empresa"

        LEFT JOIN "PRODUTOS" P
            ON P."id_produto" = CP."id_produto"
            AND P."id_empresa" = CP."id_empresa"

        WHERE C."id_empresa" = :id_empresa

        GROUP BY
            C."id_compra",
            C."data_compra",
            C."total",
            C."status",
            F."nome"

        ORDER BY C."data_compra" DESC, C."id_compra" DESC
    ';

    $stmt = $conexao->prepare($sqlCompras);

    $stmt->execute([
        ":id_empresa" => $idEmpresa
    ]);

    $compras = $stmt->fetchAll(PDO::FETCH_ASSOC);

    /*
    |--------------------------------------------------------------------------
    | INDICADORES DO RESUMO
    |--------------------------------------------------------------------------
    */

    $stmt = $conexao->prepare('
        SELECT COUNT(*)
        FROM "FORNECEDORES"
        WHERE "id_empresa" = :id_empresa
    ');

    $stmt->execute([
        ":id_empresa" => $idEmpresa
    ]);

    $quantidadeFornecedores = (int) $stmt->fetchColumn();

    $stmt = $conexao->prepare('
        SELECT
            SUM(CASE WHEN "status" = \'concluida\' THEN 1 ELSE 0 END) AS quantidade,
            COALESCE(
                SUM(CASE WHEN "status" = \'concluida\' THEN "total" ELSE 0 END),
                0
            ) AS total
        FROM "COMPRAS"
        WHERE "id_empresa" = :id_empresa
    ');

    $stmt->execute([
        ":id_empresa" => $idEmpresa
    ]);

    $resumo = $stmt->fetch(PDO::FETCH_ASSOC);

    $quantidadeCompras = (int) ($resumo["quantidade"] ?? 0);
    $totalCompras = (float) ($resumo["total"] ?? 0);

} catch (Throwable $e) {

    if (isset($conexao) && $conexao instanceof PDO && $conexao->inTransaction()) {
        $conexao->rollBack();
    }

    $tipoMensagem = "erro";
    $mensagem = $e instanceof PDOException
        ? "Ocorreu um erro ao acessar o banco de dados. Verifique os dados e tente novamente."
        : $e->getMessage();
}
