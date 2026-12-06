
<?php

require_once __DIR__ . '/../config/database.php';

class DespesasController
{
    private $conexao;

    public function __construct()
    {
        $banco = new Database();
        $this->conexao = $banco->conectar();
    }

    public function listar($idEmpresa)
    {
        $sql = 'SELECT *
                FROM "DESPESAS"
                WHERE "id_empresa" = :id_empresa
                ORDER BY "data_despesa" DESC, "id_despesa" DESC';

        $stmt = $this->conexao->prepare($sql);
        $stmt->bindValue(':id_empresa', $idEmpresa, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId($idDespesa, $idEmpresa)
    {
        $sql = 'SELECT *
                FROM "DESPESAS"
                WHERE "id_despesa" = :id_despesa
                AND "id_empresa" = :id_empresa';

        $stmt = $this->conexao->prepare($sql);
        $stmt->bindValue(':id_despesa', $idDespesa, PDO::PARAM_INT);
        $stmt->bindValue(':id_empresa', $idEmpresa, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function cadastrar($dados, $idEmpresa, $idUsuario)
    {
        $sql = 'INSERT INTO "DESPESAS"
                (
                    "id_empresa",
                    "id_usuario",
                    "descricao",
                    "categoria",
                    "valor",
                    "data_despesa",
                    "data_vencimento",
                    "data_pagamento",
                    "status"
                )
                VALUES
                (
                    :id_empresa,
                    :id_usuario,
                    :descricao,
                    :categoria,
                    :valor,
                    :data_despesa,
                    :data_vencimento,
                    :data_pagamento,
                    :status
                )';

        $stmt = $this->conexao->prepare($sql);

        $stmt->execute([
            ':id_empresa' => $idEmpresa,
            ':id_usuario' => $idUsuario,
            ':descricao' => $dados['descricao'],
            ':categoria' => $dados['categoria'],
            ':valor' => $dados['valor'],
            ':data_despesa' => $dados['data_despesa'],
            ':data_vencimento' => $dados['data_vencimento'] ?: null,
            ':data_pagamento' => $dados['data_pagamento'] ?: null,
            ':status' => $dados['status']
        ]);

        return true;
    }

    public function atualizar($idDespesa, $dados, $idEmpresa)
    {
        $sql = 'UPDATE "DESPESAS"
                SET
                    "descricao" = :descricao,
                    "categoria" = :categoria,
                    "valor" = :valor,
                    "data_despesa" = :data_despesa,
                    "data_vencimento" = :data_vencimento,
                    "data_pagamento" = :data_pagamento,
                    "status" = :status
                WHERE "id_despesa" = :id_despesa
                AND "id_empresa" = :id_empresa';

        $stmt = $this->conexao->prepare($sql);

        $stmt->execute([
            ':descricao' => $dados['descricao'],
            ':categoria' => $dados['categoria'],
            ':valor' => $dados['valor'],
            ':data_despesa' => $dados['data_despesa'],
            ':data_vencimento' => $dados['data_vencimento'] ?: null,
            ':data_pagamento' => $dados['data_pagamento'] ?: null,
            ':status' => $dados['status'],
            ':id_despesa' => $idDespesa,
            ':id_empresa' => $idEmpresa
        ]);

        return $stmt->rowCount() > 0;
    }

    public function excluir($idDespesa, $idEmpresa)
    {
        $sql = 'DELETE FROM "DESPESAS"
                WHERE "id_despesa" = :id_despesa
                AND "id_empresa" = :id_empresa';

        $stmt = $this->conexao->prepare($sql);

        $stmt->execute([
            ':id_despesa' => $idDespesa,
            ':id_empresa' => $idEmpresa
        ]);

        return $stmt->rowCount() > 0;
    }
}
