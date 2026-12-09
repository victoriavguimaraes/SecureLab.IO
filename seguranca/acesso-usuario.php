<?php
require_once __DIR__ . "/../configuracao/sessao.php";

if ($_SERVER['HTTP_HOST'] !== 'localhost') {
    if (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === 'off') {
        $url_segura = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        header("Location: " . $url_segura);
        exit;
    }
}

$tempo_limite = 1800;

if (!isset($_SESSION["usuario_id"]) || $_SESSION["tipo_login"] !== "usuario") {
    header("Location: ../login.php");
    exit;
}

if (isset($_SESSION["ultimo_acesso"])) {
    $tempo_inativo = time() - $_SESSION["ultimo_acesso"];

    if ($tempo_inativo > $tempo_limite) {
        session_unset();
        session_destroy();

        header("Location: ../login.php?sessao=expirada");
        exit;
    }
}

$_SESSION["ultimo_acesso"] = time();
