
<?php

require_once __DIR__ . '/../config/database.php';

class AnalisesController
{
    private $conexao;

    public function __construct()
    {
        $banco = new Database();
        $this->conexao = $banco->conectar();
    }

    // Indicadores principais
    public function obterIndicadores($idEmpresa)
    {
        $sql = '
            SELECT
                (
                    SELECT COALESCE(SUM("total"), 0)
                    FROM "VENDAS"
                    WHERE "id_empresa" = :empresa_vendas
                    AND "status" = \'concluida\'
                ) AS faturamento,

                (
                    SELECT COUNT(*)
                    FROM "VENDAS"
                    WHERE "id_empresa" = :empresa_contagem_vendas
                    AND "status" = \'concluida\'
                ) AS total_vendas,

                (
                    SELECT COUNT(*)
                    FROM "COMPRAS"
                    WHERE "id_empresa" = :empresa_compras
                    AND "status" = \'concluida\'
                ) AS total_compras,

                (
                    SELECT COUNT(*)
                    FROM "PRODUTOS"
                    WHERE "id_empresa" = :empresa_produtos
                ) AS total_produtos
        ';

        $stmt = $this->conexao->prepare($sql);

        $stmt->execute([
            ':empresa_vendas' => $idEmpresa,
            ':empresa_contagem_vendas' => $idEmpresa,
            ':empresa_compras' => $idEmpresa,
            ':empresa_produtos' => $idEmpresa
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Resumo financeiro
    public function obterResumoFinanceiro($idEmpresa)
    {
        $sql = '
            SELECT
                (
                    SELECT COALESCE(SUM("total"), 0)
                    FROM "VENDAS"
                    WHERE "id_empresa" = :empresa_entradas
                    AND "status" = \'concluida\'
                ) AS entradas,

                (
                    SELECT COALESCE(SUM("total"), 0)
                    FROM "COMPRAS"
                    WHERE "id_empresa" = :empresa_compras
                    AND "status" = \'concluida\'
                )
                +
                (
                    SELECT COALESCE(SUM("valor"), 0)
                    FROM "DESPESAS"
                    WHERE "id_empresa" = :empresa_despesas
                    AND "status" = \'pago\'
                ) AS saidas
        ';

        $stmt = $this->conexao->prepare($sql);

        $stmt->execute([
            ':empresa_entradas' => $idEmpresa,
            ':empresa_compras' => $idEmpresa,
            ':empresa_despesas' => $idEmpresa
        ]);

        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

        $entradas = (float) $resultado['entradas'];
        $saidas = (float) $resultado['saidas'];

        return [
            'entradas' => $entradas,
            'saidas' => $saidas,
            'saldo' => $entradas - $saidas
        ];
    }

    // Vendas dos últimos seis meses
    public function obterVendasMensais($idEmpresa)
    {
        $sql = '
            SELECT
                DATE_FORMAT("data_venda", \'%Y-%m\') AS mes,
                COALESCE(SUM("total"), 0) AS total
            FROM "VENDAS"
            WHERE "id_empresa" = :id_empresa
            AND "status" = \'concluida\'
            AND "data_venda" >= DATE_SUB(DATE_FORMAT(CURDATE(), \'%Y-%m-01\'), INTERVAL 5 MONTH)
            GROUP BY DATE_FORMAT("data_venda", \'%Y-%m\')
            ORDER BY mes ASC
        ';

        $stmt = $this->conexao->prepare($sql);
        $stmt->execute([':id_empresa' => $idEmpresa]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Produtos mais vendidos
    public function obterProdutosMaisVendidos($idEmpresa)
    {
        $sql = '
            SELECT
                p."nome",
                SUM(vp."quantidade") AS quantidade_vendida,
                SUM(vp."subtotal") AS total_vendido
            FROM "VENDAS_PRODUTOS" vp
            INNER JOIN "VENDAS" v
                ON v."id_venda" = vp."id_venda"
                AND v."id_empresa" = vp."id_empresa"
            INNER JOIN "PRODUTOS" p
                ON p."id_produto" = vp."id_produto"
                AND p."id_empresa" = vp."id_empresa"
            WHERE vp."id_empresa" = :id_empresa
            AND v."status" = \'concluida\'
            GROUP BY p."id_produto", p."nome"
            ORDER BY quantidade_vendida DESC
            LIMIT 5
        ';

        $stmt = $this->conexao->prepare($sql);
        $stmt->execute([':id_empresa' => $idEmpresa]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Situação geral do estoque
    public function obterSituacaoEstoque($idEmpresa)
    {
        $sql = '
            SELECT
                COUNT(*) AS total_produtos,
                SUM(CASE WHEN "estoque_atual" <= "estoque_minimo" THEN 1 ELSE 0 END) AS estoque_baixo,
                SUM(CASE WHEN "estoque_atual" > "estoque_minimo" THEN 1 ELSE 0 END) AS estoque_normal
            FROM "PRODUTOS"
            WHERE "id_empresa" = :id_empresa
            AND "ativo" = TRUE
        ';

        $stmt = $this->conexao->prepare($sql);
        $stmt->execute([':id_empresa' => $idEmpresa]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Produtos que precisam de reposição
    public function obterProdutosEstoqueBaixo($idEmpresa)
    {
        $sql = '
            SELECT
                "nome",
                "estoque_atual",
                "estoque_minimo"
            FROM "PRODUTOS"
            WHERE "id_empresa" = :id_empresa
            AND "ativo" = TRUE
            AND "estoque_atual" <= "estoque_minimo"
            ORDER BY "estoque_atual" ASC
            LIMIT 5
        ';

        $stmt = $this->conexao->prepare($sql);
        $stmt->execute([':id_empresa' => $idEmpresa]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
