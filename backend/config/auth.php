<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Impede que o navegador reutilize páginas protegidas em cache.
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

// Verifica se existe uma sessão válida.
if (
    empty($_SESSION["usuario"]["id_usuario"]) ||
    empty($_SESSION["empresa"]["id_empresa"])
) {
    $scriptName = $_SERVER["SCRIPT_NAME"] ?? "";
    $posicaoFrontend = strpos($scriptName, "/frontend/");
    $baseUrl = $posicaoFrontend === false ? "" : substr($scriptName, 0, $posicaoFrontend);

    header("Location: " . $baseUrl . "/frontend/pages/login/index.php");
    exit;
}
