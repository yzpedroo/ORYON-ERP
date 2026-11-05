<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'oryon_erp');
define('DB_USER', 'root');
define('DB_PASS', '');

// Caminho raiz do projeto (para acessar frontend e assets)
define('ROOT_PATH', dirname(__DIR__, 2)); // aponta para ORYON-ERP/
define('FRONTEND_PATH', ROOT_PATH . '/frontend/login');

function getPDO(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            die('Erro de conexão: ' . $e->getMessage());
        }
    }
    return $pdo;
}