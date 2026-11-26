
<?php

class Database {

    private $host = "localhost";
    private $port = "5433";
    private $database = "oryondatabase";
    private $user = "postgres";
    private $password = "postdba";

    public function conectar() {

        try {

            $conexao = new PDO(
                "pgsql:host={$this->host};port={$this->port};dbname={$this->database}",
                $this->user,
                $this->password
            );

            $conexao->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            return $conexao;

        } catch (PDOException $erro) {

            error_log($erro->getMessage());
            throw $erro;

        }
    }
}
