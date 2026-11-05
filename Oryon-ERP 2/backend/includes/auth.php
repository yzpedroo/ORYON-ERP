<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/database.php';

function requireLogin(): void {
    if (empty($_SESSION['usuario_id'])) {
        header('Location: index.php'); exit;
    }
}

function login(string $email, string $senha): bool {
    $stmt = getPDO()->prepare('SELECT * FROM usuarios WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $u = $stmt->fetch();
    if ($u && password_verify($senha, $u['senha_hash'])) {
        $_SESSION['usuario_id']    = $u['id_usuario'];
        $_SESSION['usuario_nome']  = $u['nome'];
        $_SESSION['usuario_email'] = $u['email'];
        $_SESSION['perfil']        = $u['perfil'];
        return true;
    }
    return false;
}

function csrfToken(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrfCheck(): void {
    if (($_POST['csrf'] ?? '') !== ($_SESSION['csrf'] ?? '')) die('Token CSRF inválido.');
}