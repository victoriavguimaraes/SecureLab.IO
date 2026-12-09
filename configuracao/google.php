<?php
define("GOOGLE_CLIENT_ID", "749193589820-6dqqou95asomaii7uisres1rulvvr0dh.apps.googleusercontent.com");

function urlLoginGoogle(): string
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');

    $esquema = $https ? "https" : "http";
    $pastaBase = rtrim(str_replace("\\", "/", dirname($_SERVER['SCRIPT_NAME'])), "/");

    return $esquema . "://" . $_SERVER['HTTP_HOST'] . $pastaBase . "/acoes/google-login.php";
}
