<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$scriptName = $_SERVER["SCRIPT_NAME"] ?? "";
$posicaoFrontend = strpos($scriptName, "/frontend/");
$baseUrl = $posicaoFrontend === false ? "" : substr($scriptName, 0, $posicaoFrontend);
$urlLogin = $baseUrl . "/frontend/pages/login/index.php";
$urlVendas = $baseUrl . "/frontend/pages/menu/vendas.php";

// Verifica autenticação.
if (
    empty($_SESSION["usuario"]["id_usuario"]) ||
    empty($_SESSION["empresa"]["id_empresa"])
) {
    header("Location: " . $urlLogin);
    exit;
}

require_once __DIR__ . "/../config/database.php";

$idEmpresa = (int) $_SESSION["empresa"]["id_empresa"];
$idUsuario = (int) $_SESSION["usuario"]["id_usuario"];

$clientes = [];
$produtosDisponiveis = [];
$vendas = [];
$vendaEdicao = null;

// Rascunho da venda.
$rascunhoVenda = $_SESSION["rascunho_venda"] ?? [
    "id_venda" => "",
    "id_cliente" => "",
    "data_venda" => date("Y-m-d"),
    "status" => "pendente",
    "id_produto" => [""],
    "quantidade" => [""]
];

if (!is_array($rascunhoVenda["id_produto"] ?? null)) {
    $rascunhoVenda["id_produto"] = [""];
}

if (!is_array($rascunhoVenda["quantidade"] ?? null)) {
    $rascunhoVenda["quantidade"] = [""];
}

$quantidadeCampos = max(
    1,
    count($rascunhoVenda["id_produto"])
);

$mensagemVenda = $_SESSION["mensagem_venda"] ?? null;
unset($_SESSION["mensagem_venda"]);

// Token CSRF.
if (empty($_SESSION["csrf_vendas"])) {
    $_SESSION["csrf_vendas"] = bin2hex(random_bytes(32));
}

// Redirecionamento com mensagem.
function redirecionarVendas($mensagem, $tipo = "sucesso")
{
    global $urlVendas;

    $_SESSION["mensagem_venda"] = [
        "texto" => $mensagem,
        "tipo" => $tipo
    ];

    $idVenda = $_SESSION["rascunho_venda"]["id_venda"] ?? "";

    $url = $urlVendas;

    if (!empty($idVenda)) {
        $url .= "?editar=" . (int) $idVenda;
    }

    header("Location: " . $url);
    exit;
}

try {

    $banco = new Database();
    $conexao = $banco->conectar();

    // CANCELAR EDIÇÃO.
    if (isset($_GET["cancelar_edicao"])) {
        unset($_SESSION["rascunho_venda"]);

        header("Location: " . $urlVendas);
        exit;
    }

    // PROCESSAR FORMULÁRIO.
    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        // Verifica CSRF.
        if (
            empty($_POST["csrf_token"]) ||
            !hash_equals(
                $_SESSION["csrf_vendas"],
                $_POST["csrf_token"]
            )
        ) {
            redirecionarVendas(
                "Solicitação inválida. Atualize a página.",
                "erro"
            );
        }

        $acao = $_POST["acao"] ?? "";

        // Identifica a venda que está sendo editada.
        $idVendaFormulario = filter_var(
            $_POST["id_venda"] ?? "",
            FILTER_VALIDATE_INT
        );

        // Guarda os dados preenchidos.
        $rascunhoVenda = [
            "id_venda" => (
                $idVendaFormulario && $idVendaFormulario > 0
            ) ? $idVendaFormulario : "",
            "id_cliente" => $_POST["id_cliente"] ?? "",
            "data_venda" => $_POST["data_venda"] ?? date("Y-m-d"),
            "status" => $_POST["status"] ?? "pendente",
            "id_produto" => $_POST["id_produto"] ?? [""],
            "quantidade" => $_POST["quantidade"] ?? [""]
        ];

        if (!is_array($rascunhoVenda["id_produto"])) {
            $rascunhoVenda["id_produto"] = [""];
        }

        if (!is_array($rascunhoVenda["quantidade"])) {
            $rascunhoVenda["quantidade"] = [""];
        }

        // Garante que os dois arrays tenham o mesmo tamanho.
        $quantidadeArrays = max(
            count($rascunhoVenda["id_produto"]),
            count($rascunhoVenda["quantidade"]),
            1
        );

        $rascunhoVenda["id_produto"] = array_pad(
            $rascunhoVenda["id_produto"],
            $quantidadeArrays,
            ""
        );

        $rascunhoVenda["quantidade"] = array_pad(
            $rascunhoVenda["quantidade"],
            $quantidadeArrays,
            ""
        );

        $_SESSION["rascunho_venda"] = $rascunhoVenda;

        // ADICIONAR PRODUTO.
        if ($acao === "adicionar_produto") {

            if ($quantidadeArrays >= 30) {
                redirecionarVendas(
                    "O limite de 30 produtos por venda foi atingido.",
                    "erro"
                );
            }

            $rascunhoVenda["id_produto"][] = "";
            $rascunhoVenda["quantidade"][] = "";

            $_SESSION["rascunho_venda"] = $rascunhoVenda;

            redirecionarVendas(
                "Produto adicionado ao formulário.",
                "sucesso"
            );
        }

        // REMOVER PRODUTO.
        if (isset($_POST["remover_indice"])) {

            $indiceRemover = filter_var(
                $_POST["remover_indice"],
                FILTER_VALIDATE_INT
            );

            if (
                $indiceRemover !== false &&
                isset($rascunhoVenda["id_produto"][$indiceRemover])
            ) {
                unset($rascunhoVenda["id_produto"][$indiceRemover]);
                unset($rascunhoVenda["quantidade"][$indiceRemover]);
            }

            $rascunhoVenda["id_produto"] = array_values(
                $rascunhoVenda["id_produto"]
            );

            $rascunhoVenda["quantidade"] = array_values(
                $rascunhoVenda["quantidade"]
            );

            // Mantém pelo menos uma linha no formulário.
            if (empty($rascunhoVenda["id_produto"])) {
                $rascunhoVenda["id_produto"] = [""];
                $rascunhoVenda["quantidade"] = [""];
            }

            $_SESSION["rascunho_venda"] = $rascunhoVenda;

            redirecionarVendas(
                "Produto removido do formulário.",
                "sucesso"
            );
        }

        // REGISTRAR OU EDITAR VENDA.
        if ($acao === "salvar") {

            $idCliente = filter_var(
                $_POST["id_cliente"] ?? "",
                FILTER_VALIDATE_INT
            );

            $dataVenda = trim($_POST["data_venda"] ?? "");
            $status = $_POST["status"] ?? "";

            $idsProdutos = $rascunhoVenda["id_produto"];
            $quantidades = $rascunhoVenda["quantidade"];

            // Valida cliente.
            if (!$idCliente || $idCliente <= 0) {
                redirecionarVendas(
                    "Selecione um cliente válido.",
                    "erro"
                );
            }

            // Valida data.
            $dataValidada = DateTime::createFromFormat(
                "!Y-m-d",
                $dataVenda
            );

            $errosData = DateTime::getLastErrors();

            if (
                !$dataValidada ||
                (
                    $errosData !== false &&
                    (
                        $errosData["warning_count"] > 0 ||
                        $errosData["error_count"] > 0
                    )
                ) ||
                $dataValidada->format("Y-m-d") !== $dataVenda
            ) {
                redirecionarVendas(
                    "Informe uma data válida.",
                    "erro"
                );
            }

            // Valida status.
            $statusPermitidos = [
                "pendente",
                "concluida",
                "cancelada"
            ];

            if (!in_array($status, $statusPermitidos, true)) {
                redirecionarVendas(
                    "Status da venda inválido.",
                    "erro"
                );
            }

            // Valida os produtos.
            if (
                !is_array($idsProdutos) ||
                !is_array($quantidades) ||
                count($idsProdutos) === 0 ||
                count($idsProdutos) !== count($quantidades)
            ) {
                redirecionarVendas(
                    "Adicione pelo menos um produto.",
                    "erro"
                );
            }

            // Agrupa produtos repetidos.
            $itens = [];

            foreach ($idsProdutos as $indice => $idRecebido) {

                $idProduto = filter_var(
                    $idRecebido,
                    FILTER_VALIDATE_INT
                );

                $quantidade = filter_var(
                    $quantidades[$indice] ?? "",
                    FILTER_VALIDATE_INT
                );

                if (
                    !$idProduto ||
                    $idProduto <= 0 ||
                    $quantidade === false ||
                    $quantidade <= 0
                ) {
                    redirecionarVendas(
                        "Verifique os produtos e suas quantidades.",
                        "erro"
                    );
                }

                if (!isset($itens[$idProduto])) {
                    $itens[$idProduto] = 0;
                }

                $itens[$idProduto] += $quantidade;

                if ($itens[$idProduto] > 2147483647) {
                    redirecionarVendas(
                        "Quantidade inválida.",
                        "erro"
                    );
                }
            }

            ksort($itens);

            try {

                $conexao->beginTransaction();

                // Confere se o cliente pertence à empresa.
                $sqlCliente = '
                    SELECT "id_cliente"
                    FROM "CLIENTES"
                    WHERE "id_cliente" = :id_cliente
                      AND "id_empresa" = :id_empresa
                ';

                $consultaCliente = $conexao->prepare($sqlCliente);

                $consultaCliente->execute([
                    ":id_cliente" => $idCliente,
                    ":id_empresa" => $idEmpresa
                ]);

                if (!$consultaCliente->fetch(PDO::FETCH_ASSOC)) {
                    throw new RuntimeException(
                        "Cliente não encontrado nesta empresa."
                    );
                }

                $idVendaEdicao = $rascunhoVenda["id_venda"] ?? "";

                $statusAntigo = null;
                $itensAntigos = [];
                $idsProdutosAntigos = [];

                // Se for edição, bloqueia e recupera a venda atual.
                if (!empty($idVendaEdicao)) {

                    $sqlVendaAntiga = '
                        SELECT "id_venda", "status"
                        FROM "VENDAS"
                        WHERE "id_venda" = :id_venda
                          AND "id_empresa" = :id_empresa
                        FOR UPDATE
                    ';

                    $consultaVendaAntiga = $conexao->prepare(
                        $sqlVendaAntiga
                    );

                    $consultaVendaAntiga->execute([
                        ":id_venda" => $idVendaEdicao,
                        ":id_empresa" => $idEmpresa
                    ]);

                    $vendaAntiga = $consultaVendaAntiga->fetch(
                        PDO::FETCH_ASSOC
                    );

                    if (!$vendaAntiga) {
                        throw new RuntimeException(
                            "Venda não encontrada nesta empresa."
                        );
                    }

                    $statusAntigo = $vendaAntiga["status"];

                    $sqlItensAntigos = '
                        SELECT "id_produto", "quantidade"
                        FROM "VENDAS_PRODUTOS"
                        WHERE "id_venda" = :id_venda
                          AND "id_empresa" = :id_empresa
                        ORDER BY "id_produto" ASC
                    ';

                    $consultaItensAntigos = $conexao->prepare(
                        $sqlItensAntigos
                    );

                    $consultaItensAntigos->execute([
                        ":id_venda" => $idVendaEdicao,
                        ":id_empresa" => $idEmpresa
                    ]);

                    $itensAntigos = $consultaItensAntigos->fetchAll(
                        PDO::FETCH_ASSOC
                    );

                    foreach ($itensAntigos as $itemAntigo) {
                        $idsProdutosAntigos[] = (int) $itemAntigo["id_produto"];
                    }

                    // Devolve ao estoque os produtos da venda anterior,
                    // caso ela estivesse concluída.
                    if ($statusAntigo === "concluida") {

                        $sqlDevolverEstoque = '
                            UPDATE "PRODUTOS"
                            SET "estoque_atual" = "estoque_atual" + :quantidade
                            WHERE "id_produto" = :id_produto
                              AND "id_empresa" = :id_empresa
                        ';

                        $consultaDevolverEstoque = $conexao->prepare(
                            $sqlDevolverEstoque
                        );

                        foreach ($itensAntigos as $itemAntigo) {

                            $consultaDevolverEstoque->execute([
                                ":quantidade" => (int) $itemAntigo["quantidade"],
                                ":id_produto" => (int) $itemAntigo["id_produto"],
                                ":id_empresa" => $idEmpresa
                            ]);
                        }
                    }
                }

                $totalCentavos = 0;
                $itensValidados = [];

                // Busca e valida os novos produtos.
                foreach ($itens as $idProduto => $quantidade) {

                    $sqlProduto = '
                        SELECT
                            "id_produto",
                            "nome",
                            "preco_venda",
                            "estoque_atual",
                            "ativo"
                        FROM "PRODUTOS"
                        WHERE "id_produto" = :id_produto
                          AND "id_empresa" = :id_empresa
                        FOR UPDATE
                    ';

                    $consultaProduto = $conexao->prepare($sqlProduto);

                    $consultaProduto->execute([
                        ":id_produto" => $idProduto,
                        ":id_empresa" => $idEmpresa
                    ]);

                    $produto = $consultaProduto->fetch(PDO::FETCH_ASSOC);

                    if (!$produto) {
                        throw new RuntimeException(
                            "Um dos produtos não foi encontrado."
                        );
                    }

                    $produtoAtivo = in_array(
                        $produto["ativo"],
                        [true, 1, "1", "t", "true"],
                        true
                    );

                    // Produtos inativos só podem permanecer em uma venda
                    // que já os possuía antes da edição.
                    if (
                        !$produtoAtivo &&
                        !in_array((int) $idProduto, $idsProdutosAntigos, true)
                    ) {
                        throw new RuntimeException(
                            "O produto " . $produto["nome"] . " está inativo."
                        );
                    }

                    $precoCentavos = (int) round(
                        (float) $produto["preco_venda"] * 100
                    );

                    if (
                        $precoCentavos < 0 ||
                        (
                            $precoCentavos > 0 &&
                            $quantidade > intdiv(999999999999, $precoCentavos)
                        )
                    ) {
                        throw new RuntimeException(
                            "Valor muito alto para o produto: " . $produto["nome"]
                        );
                    }

                    $subtotalCentavos = $precoCentavos * $quantidade;

                    // Venda concluída exige estoque suficiente.
                    if (
                        $status === "concluida" &&
                        (int) $produto["estoque_atual"] < $quantidade
                    ) {
                        throw new RuntimeException(
                            "Estoque insuficiente para o produto: " .
                            $produto["nome"]
                        );
                    }

                    $totalCentavos += $subtotalCentavos;

                    if ($totalCentavos > 999999999999) {
                        throw new RuntimeException(
                            "Total da venda muito alto."
                        );
                    }

                    $itensValidados[] = [
                        "id_produto" => (int) $idProduto,
                        "quantidade" => $quantidade,
                        "preco_centavos" => $precoCentavos,
                        "subtotal_centavos" => $subtotalCentavos
                    ];
                }

                // EDITAR VENDA EXISTENTE.
                if (!empty($idVendaEdicao)) {

                    $sqlAtualizarVenda = '
                        UPDATE "VENDAS"
                        SET
                            "id_cliente" = :id_cliente,
                            "id_usuario" = :id_usuario,
                            "data_venda" = :data_venda,
                            "total" = :total,
                            "status" = :status
                        WHERE "id_venda" = :id_venda
                          AND "id_empresa" = :id_empresa
                    ';

                    $consultaAtualizarVenda = $conexao->prepare(
                        $sqlAtualizarVenda
                    );

                    $consultaAtualizarVenda->execute([
                        ":id_cliente" => $idCliente,
                        ":id_usuario" => $idUsuario,
                        ":data_venda" => $dataVenda . " 12:00:00",
                        ":total" => number_format(
                            $totalCentavos / 100,
                            2,
                            ".",
                            ""
                        ),
                        ":status" => $status,
                        ":id_venda" => $idVendaEdicao,
                        ":id_empresa" => $idEmpresa
                    ]);

                    $idVenda = (int) $idVendaEdicao;

                    // Remove os itens anteriores para inserir os atualizados.
                    $sqlExcluirItens = '
                        DELETE FROM "VENDAS_PRODUTOS"
                        WHERE "id_venda" = :id_venda
                          AND "id_empresa" = :id_empresa
                    ';

                    $consultaExcluirItens = $conexao->prepare(
                        $sqlExcluirItens
                    );

                    $consultaExcluirItens->execute([
                        ":id_venda" => $idVenda,
                        ":id_empresa" => $idEmpresa
                    ]);

                } else {

                    // CRIAR NOVA VENDA.
                    $sqlVenda = '
                        INSERT INTO "VENDAS" (
                            "id_empresa",
                            "id_cliente",
                            "id_usuario",
                            "data_venda",
                            "total",
                            "status"
                        ) VALUES (
                            :id_empresa,
                            :id_cliente,
                            :id_usuario,
                            :data_venda,
                            :total,
                            :status
                        )
                    ';

                    $consultaVenda = $conexao->prepare($sqlVenda);

                    $consultaVenda->execute([
                        ":id_empresa" => $idEmpresa,
                        ":id_cliente" => $idCliente,
                        ":id_usuario" => $idUsuario,
                        ":data_venda" => $dataVenda . " 12:00:00",
                        ":total" => number_format(
                            $totalCentavos / 100,
                            2,
                            ".",
                            ""
                        ),
                        ":status" => $status
                    ]);

                    $idVenda = (int) $conexao->lastInsertId();
                }

                // Insere os produtos da venda.
                $sqlItem = '
                    INSERT INTO "VENDAS_PRODUTOS" (
                        "id_empresa",
                        "id_venda",
                        "id_produto",
                        "quantidade",
                        "preco_unitario",
                        "subtotal"
                    ) VALUES (
                        :id_empresa,
                        :id_venda,
                        :id_produto,
                        :quantidade,
                        :preco_unitario,
                        :subtotal
                    )
                ';

                $consultaItem = $conexao->prepare($sqlItem);

                foreach ($itensValidados as $item) {

                    $consultaItem->execute([
                        ":id_empresa" => $idEmpresa,
                        ":id_venda" => $idVenda,
                        ":id_produto" => $item["id_produto"],
                        ":quantidade" => $item["quantidade"],
                        ":preco_unitario" => number_format(
                            $item["preco_centavos"] / 100,
                            2,
                            ".",
                            ""
                        ),
                        ":subtotal" => number_format(
                            $item["subtotal_centavos"] / 100,
                            2,
                            ".",
                            ""
                        )
                    ]);

                    // Desconta estoque somente para vendas concluídas.
                    if ($status === "concluida") {

                        $sqlEstoque = '
                            UPDATE "PRODUTOS"
                            SET "estoque_atual" = "estoque_atual" - :quantidade
                            WHERE "id_produto" = :id_produto
                              AND "id_empresa" = :id_empresa
                              AND "estoque_atual" >= :quantidade
                        ';

                        $consultaEstoque = $conexao->prepare($sqlEstoque);

                        $consultaEstoque->execute([
                            ":quantidade" => $item["quantidade"],
                            ":id_produto" => $item["id_produto"],
                            ":id_empresa" => $idEmpresa
                        ]);

                        if ($consultaEstoque->rowCount() !== 1) {
                            throw new RuntimeException(
                                "Não foi possível atualizar o estoque de um produto."
                            );
                        }
                    }
                }

                $conexao->commit();

                unset($_SESSION["rascunho_venda"]);

                redirecionarVendas(
                    !empty($idVendaEdicao)
                        ? "Venda #" . $idVenda . " atualizada com sucesso!"
                        : "Venda #" . $idVenda . " registrada com sucesso!"
                );

            } catch (Throwable $erro) {

                if ($conexao->inTransaction()) {
                    $conexao->rollBack();
                }

                error_log("Erro ao salvar venda: " . $erro->getMessage());

                $mensagemErro = $erro instanceof PDOException
                    ? "Não foi possível salvar a venda. Verifique os dados e tente novamente."
                    : $erro->getMessage();

                redirecionarVendas($mensagemErro, "erro");
            }
        }

        // EXCLUIR VENDA.
        if ($acao === "excluir") {

            $idVendaExcluir = filter_var(
                $_POST["id_venda_excluir"] ?? "",
                FILTER_VALIDATE_INT
            );

            if (!$idVendaExcluir || $idVendaExcluir <= 0) {
                redirecionarVendas(
                    "Venda inválida para exclusão.",
                    "erro"
                );
            }

            try {

                $conexao->beginTransaction();

                // Bloqueia a venda.
                $sqlVendaExcluir = '
                    SELECT "id_venda", "status"
                    FROM "VENDAS"
                    WHERE "id_venda" = :id_venda
                      AND "id_empresa" = :id_empresa
                    FOR UPDATE
                ';

                $consultaVendaExcluir = $conexao->prepare(
                    $sqlVendaExcluir
                );

                $consultaVendaExcluir->execute([
                    ":id_venda" => $idVendaExcluir,
                    ":id_empresa" => $idEmpresa
                ]);

                $vendaExcluir = $consultaVendaExcluir->fetch(
                    PDO::FETCH_ASSOC
                );

                if (!$vendaExcluir) {
                    throw new RuntimeException(
                        "Venda não encontrada nesta empresa."
                    );
                }

                // Se a venda estava concluída, devolve os produtos ao estoque.
                if ($vendaExcluir["status"] === "concluida") {

                    $sqlItensExcluir = '
                        SELECT "id_produto", "quantidade"
                        FROM "VENDAS_PRODUTOS"
                        WHERE "id_venda" = :id_venda
                          AND "id_empresa" = :id_empresa
                        ORDER BY "id_produto" ASC
                    ';

                    $consultaItensExcluir = $conexao->prepare(
                        $sqlItensExcluir
                    );

                    $consultaItensExcluir->execute([
                        ":id_venda" => $idVendaExcluir,
                        ":id_empresa" => $idEmpresa
                    ]);

                    $itensExcluir = $consultaItensExcluir->fetchAll(
                        PDO::FETCH_ASSOC
                    );

                    $sqlDevolver = '
                        UPDATE "PRODUTOS"
                        SET "estoque_atual" = "estoque_atual" + :quantidade
                        WHERE "id_produto" = :id_produto
                          AND "id_empresa" = :id_empresa
                    ';

                    $consultaDevolver = $conexao->prepare($sqlDevolver);

                    foreach ($itensExcluir as $item) {

                        $consultaDevolver->execute([
                            ":quantidade" => (int) $item["quantidade"],
                            ":id_produto" => (int) $item["id_produto"],
                            ":id_empresa" => $idEmpresa
                        ]);
                    }
                }

                // Exclui primeiro os itens da venda.
                $sqlExcluirItens = '
                    DELETE FROM "VENDAS_PRODUTOS"
                    WHERE "id_venda" = :id_venda
                      AND "id_empresa" = :id_empresa
                ';

                $consultaExcluirItens = $conexao->prepare(
                    $sqlExcluirItens
                );

                $consultaExcluirItens->execute([
                    ":id_venda" => $idVendaExcluir,
                    ":id_empresa" => $idEmpresa
                ]);

                // Depois exclui a venda.
                $sqlExcluirVenda = '
                    DELETE FROM "VENDAS"
                    WHERE "id_venda" = :id_venda
                      AND "id_empresa" = :id_empresa
                ';

                $consultaExcluirVenda = $conexao->prepare(
                    $sqlExcluirVenda
                );

                $consultaExcluirVenda->execute([
                    ":id_venda" => $idVendaExcluir,
                    ":id_empresa" => $idEmpresa
                ]);

                $conexao->commit();

                if (
                    (int) ($rascunhoVenda["id_venda"] ?? 0) ===
                    (int) $idVendaExcluir
                ) {
                    unset($_SESSION["rascunho_venda"]);
                }

                redirecionarVendas(
                    "Venda #" . $idVendaExcluir . " excluída com sucesso."
                );

            } catch (Throwable $erro) {

                if ($conexao->inTransaction()) {
                    $conexao->rollBack();
                }

                error_log("Erro ao excluir venda: " . $erro->getMessage());

                $mensagemErro = $erro instanceof PDOException
                    ? "Não foi possível excluir a venda. Verifique os registros relacionados."
                    : $erro->getMessage();

                redirecionarVendas($mensagemErro, "erro");
            }
        }
    }

    // CARREGAR VENDA PARA EDIÇÃO.
    $idEditar = filter_var(
        $_GET["editar"] ?? ($rascunhoVenda["id_venda"] ?? ""),
        FILTER_VALIDATE_INT
    );

    if ($idEditar && $idEditar > 0) {

        $sqlVendaEdicao = '
            SELECT
                "id_venda",
                "id_cliente",
                "data_venda",
                "status"
            FROM "VENDAS"
            WHERE "id_venda" = :id_venda
              AND "id_empresa" = :id_empresa
        ';

        $consultaVendaEdicao = $conexao->prepare($sqlVendaEdicao);

        $consultaVendaEdicao->execute([
            ":id_venda" => $idEditar,
            ":id_empresa" => $idEmpresa
        ]);

        $vendaEdicao = $consultaVendaEdicao->fetch(PDO::FETCH_ASSOC);

        if (!$vendaEdicao) {

            unset($_SESSION["rascunho_venda"]);

            $_SESSION["mensagem_venda"] = [
                "texto" => "Venda não encontrada nesta empresa.",
                "tipo" => "erro"
            ];

            header("Location: " . $urlVendas);
            exit;
        }

        // Só carrega os dados do banco se ainda não existir um rascunho
        // dessa mesma venda. Isso preserva as alterações ao adicionar/remover.
        if (
            (int) ($rascunhoVenda["id_venda"] ?? 0) !==
            (int) $idEditar
        ) {

            $sqlItensEdicao = '
                SELECT "id_produto", "quantidade"
                FROM "VENDAS_PRODUTOS"
                WHERE "id_venda" = :id_venda
                  AND "id_empresa" = :id_empresa
                ORDER BY "id_venda_produto" ASC
            ';

            $consultaItensEdicao = $conexao->prepare($sqlItensEdicao);

            $consultaItensEdicao->execute([
                ":id_venda" => $idEditar,
                ":id_empresa" => $idEmpresa
            ]);

            $itensEdicao = $consultaItensEdicao->fetchAll(
                PDO::FETCH_ASSOC
            );

            $rascunhoVenda = [
                "id_venda" => (int) $vendaEdicao["id_venda"],
                "id_cliente" => $vendaEdicao["id_cliente"],
                "data_venda" => date(
                    "Y-m-d",
                    strtotime($vendaEdicao["data_venda"])
                ),
                "status" => $vendaEdicao["status"],
                "id_produto" => [],
                "quantidade" => []
            ];

            foreach ($itensEdicao as $item) {
                $rascunhoVenda["id_produto"][] = $item["id_produto"];
                $rascunhoVenda["quantidade"][] = $item["quantidade"];
            }

            if (empty($rascunhoVenda["id_produto"])) {
                $rascunhoVenda["id_produto"] = [""];
                $rascunhoVenda["quantidade"] = [""];
            }

            $_SESSION["rascunho_venda"] = $rascunhoVenda;
        }
    }

    // Atualiza a quantidade de campos.
    $quantidadeCampos = max(
        1,
        count($rascunhoVenda["id_produto"] ?? [])
    );

    // LISTAR CLIENTES DA EMPRESA.
    $sqlClientes = '
        SELECT "id_cliente", "nome"
        FROM "CLIENTES"
        WHERE "id_empresa" = :id_empresa
        ORDER BY "nome" ASC
    ';

    $consultaClientes = $conexao->prepare($sqlClientes);

    $consultaClientes->execute([
        ":id_empresa" => $idEmpresa
    ]);

    $clientes = $consultaClientes->fetchAll(PDO::FETCH_ASSOC);

    // LISTAR PRODUTOS DA EMPRESA.
    // Produtos inativos aparecem apenas para permitir manter itens antigos
    // durante uma edição; o controller impede adicioná-los em novas vendas.
    $sqlProdutos = '
        SELECT
            "id_produto",
            "nome",
            "preco_venda",
            "estoque_atual",
            "ativo"
        FROM "PRODUTOS"
        WHERE "id_empresa" = :id_empresa
        ORDER BY "nome" ASC
    ';

    $consultaProdutos = $conexao->prepare($sqlProdutos);

    $consultaProdutos->execute([
        ":id_empresa" => $idEmpresa
    ]);

    $produtosDisponiveis = $consultaProdutos->fetchAll(
        PDO::FETCH_ASSOC
    );

    // HISTÓRICO DE VENDAS.
    $sqlVendas = '
        SELECT
            V."id_venda",
            V."data_venda",
            V."total",
            V."status",
            C."nome" AS cliente
        FROM "VENDAS" V
        LEFT JOIN "CLIENTES" C
            ON C."id_cliente" = V."id_cliente"
           AND C."id_empresa" = V."id_empresa"
        WHERE V."id_empresa" = :id_empresa
        ORDER BY V."data_venda" DESC, V."id_venda" DESC
    ';

    $consultaVendas = $conexao->prepare($sqlVendas);

    $consultaVendas->execute([
        ":id_empresa" => $idEmpresa
    ]);

    $vendas = $consultaVendas->fetchAll(PDO::FETCH_ASSOC);

    // Sincroniza o rascunho com a sessão.
    $_SESSION["rascunho_venda"] = $rascunhoVenda;

} catch (Throwable $erro) {

    error_log("Erro no módulo Vendas: " . $erro->getMessage());

    $clientes = [];
    $produtosDisponiveis = [];
    $vendas = [];

    $mensagemVenda = [
        "texto" => "Não foi possível carregar o módulo de vendas. Verifique o registro de erros.",
        "tipo" => "erro"
    ];
}
