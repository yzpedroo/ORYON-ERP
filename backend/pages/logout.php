<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Limpa os dados da sessão.
$_SESSION = [];

// Remove o cookie da sessão.
if (ini_get("session.use_cookies")) {
    $parametros = session_get_cookie_params();

    setcookie(
        session_name(),
        "",
        time() - 42000,
        $parametros["path"],
        $parametros["domain"],
        $parametros["secure"],
        $parametros["httponly"]
    );
}

// Encerra a sessão.
session_destroy();

// Volta para o login.
header("Location: ../../frontend/pages/login/index.php");
exit;