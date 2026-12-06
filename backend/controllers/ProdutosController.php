
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$scriptName = $_SERVER["SCRIPT_NAME"] ?? "";
$posicaoFrontend = strpos($scriptName, "/frontend/");
$baseUrl = $posicaoFrontend === false ? "" : substr($scriptName, 0, $posicaoFrontend);
$urlLogin = $baseUrl . "/frontend/pages/login/index.php";
$urlProdutos = $baseUrl . "/frontend/pages/menu/produtos.php";

// Verifica a autenticação.
if (
    empty($_SESSION["usuario"]["id_usuario"]) ||
    empty($_SESSION["empresa"]["id_empresa"])
) {
    header("Location: " . $urlLogin);
    exit;
}

require_once __DIR__ . "/../config/database.php";

$idEmpresa = (int) $_SESSION["empresa"]["id_empresa"];

$produtos = [];
$produtoEdicao = null;
$mensagemProduto = $_SESSION["mensagem_produto"] ?? null;

unset($_SESSION["mensagem_produto"]);

// Token de segurança dos formulários.
if (empty($_SESSION["csrf_produtos"])) {
    $_SESSION["csrf_produtos"] = bin2hex(random_bytes(32));
}

// Função para retornar à página de produtos.
function redirecionarProdutos($mensagem, $tipo = "sucesso")
{
    global $urlProdutos;

    $_SESSION["mensagem_produto"] = [
        "texto" => $mensagem,
        "tipo" => $tipo
    ];

    header("Location: " . $urlProdutos);
    exit;
}

try {

    $banco = new Database();
    $conexao = $banco->conectar();

    // PROCESSAMENTO DOS FORMULÁRIOS.
    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        // Verifica o token CSRF.
        if (
            empty($_POST["csrf_token"]) ||
            !hash_equals(
                $_SESSION["csrf_produtos"],
                $_POST["csrf_token"]
            )
        ) {
            redirecionarProdutos(
                "Solicitação inválida. Atualize a página.",
                "erro"
            );
        }

        $acao = $_POST["acao"] ?? "";

        // CADASTRAR OU EDITAR PRODUTO.
        if ($acao === "salvar") {

            $idRecebido = trim($_POST["id_produto"] ?? "");

            // Valida o ID quando for uma edição.
            if ($idRecebido === "") {
                $idProduto = null;
            } else {
                $idProduto = filter_var(
                    $idRecebido,
                    FILTER_VALIDATE_INT
                );

                if (!$idProduto || $idProduto <= 0) {
                    redirecionarProdutos(
                        "Identificação do produto inválida.",
                        "erro"
                    );
                }
            }

            $nome = trim($_POST["nome"] ?? "");
            $descricao = trim($_POST["descricao"] ?? "");

            $precoVenda = $_POST["preco_venda"] ?? "";
            $precoCusto = $_POST["preco_custo"] ?? "";

            $estoqueAtual = $_POST["estoque_atual"] ?? "";
            $estoqueMinimo = $_POST["estoque_minimo"] ?? "";

$ativo = isset($_POST["ativo"]) ? 1 : 0;

            // Validação dos estoques.
            $estoqueAtualValidado = filter_var(
                $estoqueAtual,
                FILTER_VALIDATE_INT
            );

            $estoqueMinimoValidado = filter_var(
                $estoqueMinimo,
                FILTER_VALIDATE_INT
            );

            // Validação dos campos obrigatórios.
            $tamanhoNome = function_exists("mb_strlen")
                ? mb_strlen($nome, "UTF-8")
                : strlen($nome);

            if (
                $nome === "" ||
                $tamanhoNome > 100 ||
                !is_numeric($precoVenda) ||
                !is_numeric($precoCusto) ||
                !is_finite((float) $precoVenda) ||
                !is_finite((float) $precoCusto) ||
                $estoqueAtualValidado === false ||
                $estoqueMinimoValidado === false
            ) {
                redirecionarProdutos(
                    "Verifique os dados preenchidos.",
                    "erro"
                );
            }

            // Impede valores negativos.
            if (
                (float) $precoVenda < 0 ||
                (float) $precoCusto < 0 ||
                $estoqueAtualValidado < 0 ||
                $estoqueMinimoValidado < 0
            ) {
                redirecionarProdutos(
                    "Os valores e estoques não podem ser negativos.",
                    "erro"
                );
            }

            // EDITAR PRODUTO.
            if ($idProduto !== null) {

                // Confere se o produto pertence à empresa.
                $sqlVerificar = '
                    SELECT "id_produto"
                    FROM "PRODUTOS"
                    WHERE "id_produto" = :id_produto
                      AND "id_empresa" = :id_empresa
                ';

                $verificar = $conexao->prepare($sqlVerificar);

                $verificar->execute([
                    ":id_produto" => $idProduto,
                    ":id_empresa" => $idEmpresa
                ]);

                if (!$verificar->fetch(PDO::FETCH_ASSOC)) {
                    redirecionarProdutos(
                        "Produto não encontrado.",
                        "erro"
                    );
                }

                $sql = '
                    UPDATE "PRODUTOS"
                    SET
                        "nome" = :nome,
                        "descricao" = :descricao,
                        "preco_venda" = :preco_venda,
                        "preco_custo" = :preco_custo,
                        "estoque_atual" = :estoque_atual,
                        "estoque_minimo" = :estoque_minimo,
                        "ativo" = :ativo
                    WHERE
                        "id_produto" = :id_produto
                        AND "id_empresa" = :id_empresa
                ';

                $consulta = $conexao->prepare($sql);

                $consulta->execute([
                    ":nome" => $nome,
                    ":descricao" => $descricao,
                    ":preco_venda" => $precoVenda,
                    ":preco_custo" => $precoCusto,
                    ":estoque_atual" => $estoqueAtualValidado,
                    ":estoque_minimo" => $estoqueMinimoValidado,
                    ":ativo" => $ativo,
                    ":id_produto" => $idProduto,
                    ":id_empresa" => $idEmpresa
                ]);

                redirecionarProdutos(
                    "Produto atualizado com sucesso!"
                );

            } else {

                // CADASTRAR NOVO PRODUTO.
                $sql = '
                    INSERT INTO "PRODUTOS" (
                        "id_empresa",
                        "nome",
                        "descricao",
                        "preco_venda",
                        "preco_custo",
                        "estoque_atual",
                        "estoque_minimo",
                        "ativo"
                    ) VALUES (
                        :id_empresa,
                        :nome,
                        :descricao,
                        :preco_venda,
                        :preco_custo,
                        :estoque_atual,
                        :estoque_minimo,
                        :ativo
                    )
                ';

                $consulta = $conexao->prepare($sql);

                $consulta->execute([
                    ":id_empresa" => $idEmpresa,
                    ":nome" => $nome,
                    ":descricao" => $descricao,
                    ":preco_venda" => $precoVenda,
                    ":preco_custo" => $precoCusto,
                    ":estoque_atual" => $estoqueAtualValidado,
                    ":estoque_minimo" => $estoqueMinimoValidado,
                    ":ativo" => $ativo
                ]);

                redirecionarProdutos(
                    "Produto cadastrado com sucesso!"
                );
            }
        }

        // ATIVAR OU DESATIVAR PRODUTO.
        if ($acao === "desativar" || $acao === "ativar") {

            $idProduto = filter_var(
                $_POST["id_produto"] ?? "",
                FILTER_VALIDATE_INT
            );

            if (!$idProduto || $idProduto <= 0) {
                redirecionarProdutos(
                    "Produto inválido.",
                    "erro"
                );
            }

 $novoStatus = ($acao === "ativar") ? 1 : 0;

            $sql = '
                UPDATE "PRODUTOS"
                SET "ativo" = :ativo
                WHERE "id_produto" = :id_produto
                  AND "id_empresa" = :id_empresa
            ';

            $consulta = $conexao->prepare($sql);

            $consulta->execute([
                ":ativo" => $novoStatus,
                ":id_produto" => $idProduto,
                ":id_empresa" => $idEmpresa
            ]);

            if ($consulta->rowCount() === 0) {
                redirecionarProdutos(
                    "Produto não encontrado ou situação já atualizada.",
                    "erro"
                );
            }

            redirecionarProdutos(
                $novoStatus
                    ? "Produto ativado com sucesso!"
                    : "Produto desativado com sucesso!"
            );
        }

        // EXCLUIR PRODUTO DEFINITIVAMENTE.
        if ($acao === "excluir") {

            $idProduto = filter_var(
                $_POST["id_produto"] ?? "",
                FILTER_VALIDATE_INT
            );

            if (!$idProduto || $idProduto <= 0) {
                redirecionarProdutos(
                    "Produto inválido.",
                    "erro"
                );
            }

            // Verifica se o produto pertence à empresa.
            $sqlVerificar = '
                SELECT "id_produto"
                FROM "PRODUTOS"
                WHERE "id_produto" = :id_produto
                  AND "id_empresa" = :id_empresa
            ';

            $verificar = $conexao->prepare($sqlVerificar);

            $verificar->execute([
                ":id_produto" => $idProduto,
                ":id_empresa" => $idEmpresa
            ]);

            if (!$verificar->fetch(PDO::FETCH_ASSOC)) {
                redirecionarProdutos(
                    "Produto não encontrado.",
                    "erro"
                );
            }

            // Verifica vínculos com vendas e compras.
            $sqlVinculos = '
                SELECT
                    (
                        SELECT COUNT(*)
                        FROM "VENDAS_PRODUTOS"
                        WHERE "id_produto" = :id_venda
                          AND "id_empresa" = :empresa_venda
                    )
                    +
                    (
                        SELECT COUNT(*)
                        FROM "COMPRAS_PRODUTOS"
                        WHERE "id_produto" = :id_compra
                          AND "id_empresa" = :empresa_compra
                    ) AS total_vinculos
            ';

            $consultaVinculos = $conexao->prepare($sqlVinculos);

            $consultaVinculos->execute([
                ":id_venda" => $idProduto,
                ":empresa_venda" => $idEmpresa,
                ":id_compra" => $idProduto,
                ":empresa_compra" => $idEmpresa
            ]);

            $totalVinculos = (int) $consultaVinculos->fetchColumn();

            if ($totalVinculos > 0) {
                redirecionarProdutos(
                    "Não é possível excluir este produto, pois ele está vinculado a compras ou vendas. Você pode desativá-lo.",
                    "erro"
                );
            }

            // Exclui o produto.
            $sqlExcluir = '
                DELETE FROM "PRODUTOS"
                WHERE "id_produto" = :id_produto
                  AND "id_empresa" = :id_empresa
            ';

            $excluir = $conexao->prepare($sqlExcluir);

            $excluir->execute([
                ":id_produto" => $idProduto,
                ":id_empresa" => $idEmpresa
            ]);

            redirecionarProdutos(
                "Produto excluído com sucesso!"
            );
        }

        // Ação desconhecida.
        redirecionarProdutos(
            "Ação inválida.",
            "erro"
        );
    }

    // BUSCAR PRODUTO PARA EDIÇÃO.
    if (isset($_GET["editar"])) {

        $idEditar = filter_var(
            $_GET["editar"],
            FILTER_VALIDATE_INT
        );

        if (!$idEditar || $idEditar <= 0) {
            redirecionarProdutos(
                "Identificação do produto inválida.",
                "erro"
            );
        }

        $sql = '
            SELECT *
            FROM "PRODUTOS"
            WHERE "id_produto" = :id_produto
              AND "id_empresa" = :id_empresa
        ';

        $consulta = $conexao->prepare($sql);

        $consulta->execute([
            ":id_produto" => $idEditar,
            ":id_empresa" => $idEmpresa
        ]);

        $produtoEdicao = $consulta->fetch(PDO::FETCH_ASSOC);

        if (!$produtoEdicao) {
            redirecionarProdutos(
                "Produto não encontrado.",
                "erro"
            );
        }
    }

    // LISTAR PRODUTOS DA EMPRESA LOGADA.
    $sql = '
        SELECT *
        FROM "PRODUTOS"
        WHERE "id_empresa" = :id_empresa
        ORDER BY "nome" ASC
    ';

    $consulta = $conexao->prepare($sql);

    $consulta->execute([
        ":id_empresa" => $idEmpresa
    ]);

    $produtos = $consulta->fetchAll(PDO::FETCH_ASSOC);


} catch (PDOException $erro) {

    error_log("Erro no módulo Produtos: " . $erro->getMessage());

    $produtos = [];
    $produtoEdicao = null;

    $mensagemProduto = [
        "texto" => "Erro no banco: " . $erro->getMessage(),
        "tipo" => "erro"
    ];
}

