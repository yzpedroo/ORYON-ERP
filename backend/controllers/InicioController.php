<?php

require_once __DIR__ . '/../config/database.php';

class InicioController
{
    private $conexao;

    public function __construct()
    {
        $banco = new Database();
        $this->conexao = $banco->conectar();
    }

    public function obterIndicadores($idEmpresa)
    {
        $sql = '
            SELECT
                (SELECT COUNT(*)
                 FROM "PRODUTOS"
                 WHERE "id_empresa" = :empresa_produtos) AS produtos,

                (SELECT COUNT(*)
                 FROM "VENDAS"
                 WHERE "id_empresa" = :empresa_vendas) AS vendas,

                (SELECT COUNT(*)
                 FROM "CLIENTES"
                 WHERE "id_empresa" = :empresa_clientes) AS clientes,

                (SELECT COUNT(*)
                 FROM "FORNECEDORES"
                 WHERE "id_empresa" = :empresa_fornecedores) AS fornecedores
        ';

        $stmt = $this->conexao->prepare($sql);

        $stmt->execute([
            ':empresa_produtos' => $idEmpresa,
            ':empresa_vendas' => $idEmpresa,
            ':empresa_clientes' => $idEmpresa,
            ':empresa_fornecedores' => $idEmpresa
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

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
            ORDER BY DATE_FORMAT("data_venda", \'%Y-%m\')
        ';

        $stmt = $this->conexao->prepare($sql);
        $stmt->execute([':id_empresa' => $idEmpresa]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obterAtividadesRecentes($idEmpresa)
    {
        $sql = '
            SELECT *
            FROM (
                SELECT
                    \'Venda\' AS tipo,
                    CONCAT(\'Venda #\', "id_venda") AS descricao,
                    "data_venda" AS data_atividade,
                    "total" AS valor
                FROM "VENDAS"
                WHERE "id_empresa" = :empresa_vendas
                  AND "status" = \'concluida\'

                UNION ALL

                SELECT
                    \'Compra\' AS tipo,
                    CONCAT(\'Compra #\', "id_compra") AS descricao,
                    "data_compra" AS data_atividade,
                    "total" AS valor
                FROM "COMPRAS"
                WHERE "id_empresa" = :empresa_compras
                  AND "status" = \'concluida\'
            ) AS atividades
            ORDER BY data_atividade DESC
            LIMIT 5
        ';

        $stmt = $this->conexao->prepare($sql);

        $stmt->execute([
            ':empresa_vendas' => $idEmpresa,
            ':empresa_compras' => $idEmpresa
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
