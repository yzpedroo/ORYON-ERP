
<?php

class Database
{
    private $host = "sql202.infinityfree.com";
    private $port = "3306";
    private $database = "if0_42585075_oryondatabase";
    private $user = "if0_42585075";
    private $password = "ww22ww77ww";


    public function conectar()
    {
        try {
            return new PDO(
                "mysql:host={$this->host};port={$this->port};dbname={$this->database};charset=utf8mb4",
                $this->user,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    // Mantém compatíveis as consultas existentes que delimitam
                    // identificadores com aspas duplas.
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4, SESSION sql_mode = CONCAT(@@sql_mode, ',ANSI_QUOTES')"
                ]
            );
        } catch (PDOException $erro) {
            error_log($erro->getMessage());
            throw $erro;
        }
    }
}
