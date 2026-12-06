
<?php

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../config/database.php";

if (
    !isset($_SESSION["usuario"]["id_usuario"]) ||
    !isset($_SESSION["empresa"]["id_empresa"])
) {
    http_response_code(403);
    exit("Acesso não autorizado.");
}

$idEmpresa = (int) $_SESSION["empresa"]["id_empresa"];

$clientes = [];
$clienteEdicao = null;

$mensagemCliente = $_SESSION["mensagem_cliente"] ?? "";
$tipoMensagemCliente = $_SESSION["tipo_mensagem_cliente"] ?? "sucesso";

unset(
    $_SESSION["mensagem_cliente"],
    $_SESSION["tipo_mensagem_cliente"]
);

$dadosFormulario = $_SESSION["dados_cliente"] ?? [];
unset($_SESSION["dados_cliente"]);

$buscaCliente = trim($_GET["busca"] ?? "");

if (empty($_SESSION["csrf_clientes"])) {
    $_SESSION["csrf_clientes"] = bin2hex(random_bytes(32));
}

$csrfClientes = $_SESSION["csrf_clientes"];

function redirecionarClientes(): void
{
    header("Location: clientes.php");
    exit;
}

function mensagemClientes(string $mensagem, string $tipo = "erro"): void
{
    $_SESSION["mensagem_cliente"] = $mensagem;
    $_SESSION["tipo_mensagem_cliente"] = $tipo;
}

try {

    $banco = new Database();
    $conexao = $banco->conectar();

    // =====================================================
    // PROCESSAMENTO DOS FORMULÁRIOS
    // =====================================================

    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $tokenRecebido = $_POST["csrf_token"] ?? "";

        if (!hash_equals($csrfClientes, $tokenRecebido)) {
            mensagemClientes("Sessão expirada. Atualize a página e tente novamente.");
            redirecionarClientes();
        }

        $acao = $_POST["acao"] ?? "";

        // =================================================
        // CADASTRAR OU EDITAR CLIENTE
        // =================================================

        if ($acao === "salvar") {

            $idCliente = (int) ($_POST["id_cliente"] ?? 0);

            $nome = trim($_POST["nome"] ?? "");
            $cpf = trim($_POST["cpf"] ?? "");
            $telefone = trim($_POST["telefone"] ?? "");
            $email = trim($_POST["email"] ?? "");
            $endereco = trim($_POST["endereco"] ?? "");

            $_SESSION["dados_cliente"] = [
                "id_cliente" => $idCliente,
                "nome" => $nome,
                "cpf" => $cpf,
                "telefone" => $telefone,
                "email" => $email,
                "endereco" => $endereco
            ];

            if ($nome === "" || $telefone === "" || $email === "") {
                mensagemClientes("Preencha o nome, telefone e e-mail do cliente.");
                redirecionarClientes();
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                mensagemClientes("Informe um endereço de e-mail válido.");
                redirecionarClientes();
            }

            // Tratamento do CPF
            if ($cpf !== "") {

                $cpfNumeros = preg_replace("/\D/", "", $cpf);

                if (strlen($cpfNumeros) !== 11) {
                    mensagemClientes("O CPF deve conter 11 números.");
                    redirecionarClientes();
                }

                $cpf = $cpfNumeros;

            } else {
                $cpf = null;
            }

            $endereco = $endereco !== "" ? $endereco : null;

            // =============================================
            // EDIÇÃO
            // =============================================

            if ($idCliente > 0) {

                $sql = 'UPDATE "CLIENTES"
                        SET "nome" = :nome,
                            "cpf" = :cpf,
                            "telefone" = :telefone,
                            "email" = :email,
                            "endereco" = :endereco
                        WHERE "id_cliente" = :id_cliente
                          AND "id_empresa" = :id_empresa';

                $stmt = $conexao->prepare($sql);

                $stmt->execute([
                    ":nome" => $nome,
                    ":cpf" => $cpf,
                    ":telefone" => $telefone,
                    ":email" => $email,
                    ":endereco" => $endereco,
                    ":id_cliente" => $idCliente,
                    ":id_empresa" => $idEmpresa
                ]);

                if ($stmt->rowCount() === 0) {

                    $verificar = $conexao->prepare(
                        'SELECT "id_cliente"
                         FROM "CLIENTES"
                         WHERE "id_cliente" = :id_cliente
                           AND "id_empresa" = :id_empresa'
                    );

                    $verificar->execute([
                        ":id_cliente" => $idCliente,
                        ":id_empresa" => $idEmpresa
                    ]);

                    if (!$verificar->fetch(PDO::FETCH_ASSOC)) {
                        unset($_SESSION["dados_cliente"]);
                        mensagemClientes("Cliente não encontrado.");
                        redirecionarClientes();
                    }
                }

                unset($_SESSION["dados_cliente"]);

                mensagemClientes(
                    "Cliente atualizado com sucesso!",
                    "sucesso"
                );

            } else {

                // =========================================
                // CADASTRO
                // =========================================

                $sql = 'INSERT INTO "CLIENTES"
                        ("id_empresa", "nome", "cpf", "telefone", "email", "endereco")
                        VALUES
                        (:id_empresa, :nome, :cpf, :telefone, :email, :endereco)';

                $stmt = $conexao->prepare($sql);

                $stmt->execute([
                    ":id_empresa" => $idEmpresa,
                    ":nome" => $nome,
                    ":cpf" => $cpf,
                    ":telefone" => $telefone,
                    ":email" => $email,
                    ":endereco" => $endereco
                ]);

                unset($_SESSION["dados_cliente"]);

                mensagemClientes(
                    "Cliente cadastrado com sucesso!",
                    "sucesso"
                );
            }

            redirecionarClientes();
        }

        // =================================================
        // EXCLUIR CLIENTE
        // =================================================

        if ($acao === "excluir") {

            $idCliente = (int) ($_POST["id_cliente"] ?? 0);

            if ($idCliente <= 0) {
                mensagemClientes("Cliente inválido.");
                redirecionarClientes();
            }

            $sql = 'DELETE FROM "CLIENTES"
                    WHERE "id_cliente" = :id_cliente
                      AND "id_empresa" = :id_empresa';

            $stmt = $conexao->prepare($sql);

            $stmt->execute([
                ":id_cliente" => $idCliente,
                ":id_empresa" => $idEmpresa
            ]);

            if ($stmt->rowCount() > 0) {

                mensagemClientes(
                    "Cliente excluído com sucesso!",
                    "sucesso"
                );

            } else {

                mensagemClientes(
                    "Cliente não encontrado ou não pertence à sua empresa."
                );
            }

            redirecionarClientes();
        }
    }

    // =====================================================
    // CARREGAR CLIENTE PARA EDIÇÃO
    // =====================================================

    if (isset($_GET["editar"])) {

        $idEditar = (int) $_GET["editar"];

        if ($idEditar > 0) {

            $stmt = $conexao->prepare(
                'SELECT "id_cliente", "nome", "cpf",
                        "telefone", "email", "endereco"
                 FROM "CLIENTES"
                 WHERE "id_cliente" = :id_cliente
                   AND "id_empresa" = :id_empresa'
            );

            $stmt->execute([
                ":id_cliente" => $idEditar,
                ":id_empresa" => $idEmpresa
            ]);

            $clienteEdicao = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$clienteEdicao) {
                mensagemClientes("Cliente não encontrado.");
                redirecionarClientes();
            }
        }
    }

    // =====================================================
    // RECUPERAR DADOS DO FORMULÁRIO
    // =====================================================

    if (!empty($dadosFormulario)) {
        $clienteEdicao = $dadosFormulario;
    }

    // =====================================================
    // LISTAR CLIENTES
    // =====================================================

    $sql = 'SELECT "id_cliente", "nome", "cpf",
                   "telefone", "email", "endereco"
            FROM "CLIENTES"
            WHERE "id_empresa" = :id_empresa';

    $parametros = [
        ":id_empresa" => $idEmpresa
    ];

    // Pesquisa de clientes
    if ($buscaCliente !== "") {

        $sql .= ' AND (
                    "nome" LIKE :busca
                    OR "cpf" LIKE :busca
                    OR "telefone" LIKE :busca
                    OR "email" LIKE :busca
                  )';

        $parametros[":busca"] = "%" . $buscaCliente . "%";
    }

    $sql .= ' ORDER BY "nome" ASC';

    $stmt = $conexao->prepare($sql);

    $stmt->execute($parametros);

    $clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Throwable $erro) {

    echo "<pre>";
    echo "ERRO NO MÓDULO DE CLIENTES:\n";
    echo htmlspecialchars($erro->getMessage());
    echo "\nArquivo: " . htmlspecialchars($erro->getFile());
    echo "\nLinha: " . $erro->getLine();
    echo "</pre>";

    error_log(
        "Erro no módulo de clientes: " . $erro->getMessage()
    );

    exit;
}
