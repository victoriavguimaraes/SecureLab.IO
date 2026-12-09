<?php
require_once __DIR__ . "/../configuracao/sessao.php";
require_once __DIR__ . "/../configuracao/conexao.php";
require_once __DIR__ . "/../configuracao/google.php";

function verificarTokenGoogle(string $idToken): ?array
{
    $ch = curl_init("https://oauth2.googleapis.com/tokeninfo?id_token=" . urlencode($idToken));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 8);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);

    $resposta = curl_exec($ch);
    $codigoHttp = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($resposta === false || $codigoHttp !== 200) {
        return null;
    }

    $dados = json_decode($resposta, true);
    return is_array($dados) ? $dados : null;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST" || empty($_POST["credential"])) {
    header("Location: ../login.php?erro=google");
    exit;
}

$csrfCookie = $_COOKIE["g_csrf_token"] ?? "";
$csrfCorpo = $_POST["g_csrf_token"] ?? "";

if (empty($csrfCookie) || empty($csrfCorpo) || !hash_equals($csrfCookie, $csrfCorpo)) {
    header("Location: ../login.php?erro=google");
    exit;
}

$dados = verificarTokenGoogle($_POST["credential"]);

$emissorValido = isset($dados["iss"]) && in_array($dados["iss"], ["accounts.google.com", "https://accounts.google.com"], true);
$publicoValido = isset($dados["aud"]) && $dados["aud"] === GOOGLE_CLIENT_ID;
$emailConfirmado = ($dados["email_verified"] ?? "false") === "true";

if (!$dados || !$emissorValido || !$publicoValido || !$emailConfirmado || empty($dados["sub"]) || empty($dados["email"])) {
    header("Location: ../login.php?erro=google");
    exit;
}

if (!colunaExiste($pdo, "usuarios", "google_id")) {
    header("Location: ../login.php?erro=google_indisponivel");
    exit;
}

$googleId = $dados["sub"];
$email = trim($dados["email"]);
$nome = trim($dados["name"] ?? explode("@", $email)[0]);

$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE google_id = ?");
$stmt->execute([$googleId]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario) {
        $stmt = $pdo->prepare("UPDATE usuarios SET google_id = ? WHERE id = ?");
        $stmt->execute([$googleId, $usuario["id"]]);
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO usuarios (nome, email, google_id, senha, status)
            VALUES (?, ?, ?, NULL, 'ativo')
        ");
        $stmt->execute([$nome, $email, $googleId]);

        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmt->execute([$pdo->lastInsertId()]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

if ($usuario["status"] !== "ativo") {
    header("Location: ../login.php?conta=inativada");
    exit;
}

session_regenerate_id(true);

$_SESSION["usuario_id"] = $usuario["id"];
$_SESSION["usuario_nome"] = $usuario["nome"];
$_SESSION["usuario_foto"] = $usuario["foto"] ?? null;
$_SESSION["tipo_login"] = "usuario";
$_SESSION["ultimo_acesso"] = time();

header("Location: ../area-usuario/ferramentas.php");
exit;
