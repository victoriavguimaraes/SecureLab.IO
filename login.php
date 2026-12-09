<?php
require_once "configuracao/sessao.php";
require_once "configuracao/conexao.php";
require_once "configuracao/google.php";

$scriptsAuthLogin = [
    '<strong>securelab</strong>:~$ autenticar_usuario

[01] verificando credenciais...
[02] consultando sessão...
[03] liberando acesso seguro...

<span class="ok">[OK]</span> aguardando autenticação.

<strong>securelab</strong>:~$',

    '<strong>securelab</strong>:~$ verificar_sessao

[01] validando token local...
[02] checando permissões de acesso...
[03] sincronizando preferências...

<span class="ok">[OK]</span> pronto para autenticar.

<strong>securelab</strong>:~$',

    '<strong>securelab</strong>:~$ proteger_conta

[01] verificando tentativas de acesso...
[02] aplicando criptografia de sessão...
[03] validando origem da conexão...

<span class="ok">[OK]</span> conexão segura estabelecida.

<strong>securelab</strong>:~$',
];

$googleConfigurado = GOOGLE_CLIENT_ID !== "SEU_CLIENT_ID_AQUI.apps.googleusercontent.com";

if (isset($_SESSION["tipo_login"])) {
    if ($_SESSION["tipo_login"] === "admin") {
        header("Location: painel/index.php");
        exit;
    }

    if ($_SESSION["tipo_login"] === "usuario") {
        header("Location: area-usuario/ferramentas.php");
        exit;
    }
}

$erro = "";
$aviso = "";

if (isset($_GET["sessao"]) && $_GET["sessao"] === "expirada") {
    $aviso = "Sua sessão expirou por inatividade. Faça login novamente.";
}

if (isset($_GET["conta"]) && $_GET["conta"] === "inativada") {
    $aviso = "Sua conta foi inativada com sucesso.";
}

if (isset($_GET["erro"]) && $_GET["erro"] === "google") {
    $erro = "Não foi possível confirmar seu login com o Google. Tente novamente.";
}

if (isset($_GET["erro"]) && $_GET["erro"] === "google_indisponivel") {
    $erro = "Login com Google ainda não habilitado: rode o atualizacoes_banco.sql no banco de dados.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $senha = $_POST["senha"];

    if (empty($email) || empty($senha)) {
        $erro = "Preencha e-mail e senha.";
    } else {

        $sql = "SELECT * FROM administradores WHERE email = ? AND status = 'ativo'";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($senha, $admin["senha"])) {
            session_regenerate_id(true);

            $_SESSION["admin_id"] = $admin["id"];
            $_SESSION["admin_nome"] = $admin["nome"];
            $_SESSION["tipo_login"] = "admin";
            $_SESSION["ultimo_acesso"] = time();

            header("Location: painel/index.php");
            exit;
        }

        $sql = "SELECT * FROM usuarios WHERE email = ? AND status = 'ativo'";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($senha, $usuario["senha"])) {
            session_regenerate_id(true);

            $_SESSION["usuario_id"] = $usuario["id"];
            $_SESSION["usuario_nome"] = $usuario["nome"];
            $_SESSION["usuario_foto"] = $usuario["foto"] ?? null;
            $_SESSION["tipo_login"] = "usuario";
            $_SESSION["ultimo_acesso"] = time();

            header("Location: area-usuario/ferramentas.php");
            exit;
        }

        $erro = "E-mail ou senha inválidos.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <title>Login | SecureLab</title>
    <link rel="icon" type="image/png" href="publico/img/logo.png">
    <link rel="stylesheet" href="publico/css/estilo.css?v=6">
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <?php if ($googleConfigurado): ?>
        <script src="https://accounts.google.com/gsi/client" async defer></script>
    <?php endif; ?>
</head>

<body class="public-page">

    <?php include 'partes/cabecalho-auth.php'; ?>

    <div class="auth-page">

        <div class="auth-layout auth-layout-login">

            <section class="auth-card">
                <span class="section-code">// AUTENTICAÇÃO</span>

                <h1>Entrar</h1>

                <p class="auth-subtitle">
                    Acesse sua conta para visualizar ferramentas, vídeos e conteúdos técnicos.
                </p>

                <?php if ($aviso): ?>
                    <div class="alert sucesso"><?= htmlspecialchars($aviso) ?></div>
                <?php endif; ?>

                <?php if ($erro): ?>
                    <div class="alert erro"><?= $erro ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-group">
                        <label>E-mail</label>
                        <input type="email" name="email" placeholder="seuemail@exemplo.com" required>
                    </div>

                    <div class="form-group">
                        <label>Senha</label>
                        <input type="password" name="senha" placeholder="Digite sua senha" required>
                    </div>

                    <button type="submit">Entrar</button>
                </form>

                <div class="auth-divider"><span>ou</span></div>

                <?php if ($googleConfigurado): ?>
                    <div class="auth-google">
                        <div id="g_id_onload"
                            data-client_id="<?= htmlspecialchars(GOOGLE_CLIENT_ID) ?>"
                            data-login_uri="<?= htmlspecialchars(urlLoginGoogle()) ?>"
                            data-auto_prompt="false"
                            data-itp_support="true">
                        </div>

                        <div id="googleBotaoContainer" class="auth-google-botao"></div>
                    </div>

                    <script>
                        window.addEventListener("load", function () {
                            var container = document.getElementById("googleBotaoContainer");

                            if (container && window.google && window.google.accounts && window.google.accounts.id) {
                                google.accounts.id.renderButton(container, {
                                    type: "standard",
                                    theme: "filled_black",
                                    size: "medium",
                                    text: "continue_with",
                                    shape: "rectangular",
                                    logo_alignment: "left",
                                    locale: "pt_BR",
                                    width: Math.min(280, container.offsetWidth)
                                });
                            }
                        });
                    </script>
                <?php else: ?>
                    <p class="auth-google-indisponivel">
                        Login com Google ainda não configurado nesta instalação.
                    </p>
                <?php endif; ?>

                <p class="auth-link">
                    Ainda não tem conta? <a href="cadastro.php">Criar conta</a>
                </p>

                <p class="auth-link auth-link-esqueci">
                    <a href="#" id="abrirEsqueciSenha">Esqueci minha senha</a>
                </p>
            </section>

            <section class="auth-terminal">
                <div class="terminal-bar">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>

                <pre data-scripts="<?= htmlspecialchars(json_encode($scriptsAuthLogin, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8') ?>"><strong>securelab</strong>:~$ autenticar_usuario

[01] verificando credenciais...
[02] consultando sessão...
[03] liberando acesso seguro...

<span class="ok">[OK]</span> aguardando autenticação.

<strong>securelab</strong>:~$</pre>
            </section>

        </div>
    </div>

    <!-- Modal "Esqueci minha senha" (apenas visual / demonstração) -->
    <div class="modal-overlay" id="esqueciSenhaModal" role="dialog" aria-modal="true" aria-labelledby="esqueciSenhaTitulo">
        <div class="modal-card">
            <button type="button" class="modal-close" id="fecharEsqueciSenha" aria-label="Fechar">×</button>

            <div id="esqueciSenhaEtapa1">
                <span class="section-code">// RECUPERAÇÃO DE ACESSO</span>
                <h2 id="esqueciSenhaTitulo">Esqueci minha senha</h2>

                <p class="modal-texto">
                    Informe o e-mail da sua conta e enviaremos um link para você redefinir sua senha.
                </p>

                <form id="esqueciSenhaForm" novalidate>
                    <label for="esqueciSenhaEmail">E-mail</label>
                    <input type="email" id="esqueciSenhaEmail" placeholder="seuemail@exemplo.com" autocomplete="email" required>

                    <div class="alert erro modal-alerta" id="esqueciSenhaErro" style="display: none;">
                        Informe um e-mail válido.
                    </div>

                    <button type="submit" id="esqueciSenhaEnviar">Enviar link de recuperação</button>
                </form>
            </div>

            <div id="esqueciSenhaEtapa2" style="display: none;">
                <span class="section-code">// LINK ENVIADO</span>
                <h2>Verifique seu e-mail</h2>

                <div class="alert sucesso">
                    <span class="ok">[OK]</span> solicitação registrada.
                </div>

                <p class="modal-texto">
                    Se existir uma conta associada a <strong id="esqueciSenhaEmailEnviado"></strong>,
                    você receberá em instantes um link para redefinir a senha. O link expira em 30 minutos.
                </p>

                <p class="modal-texto modal-texto-pequeno">
                    Não recebeu? Confira a caixa de spam ou tente novamente em alguns minutos.
                </p>
            </div>
        </div>
    </div>

    <?php include './partes/acessibilidade.php'; ?>

    <script src="publico/js/terminal-digitando.js?v=5"></script>
    <script src="publico/js/modal-fechar-fora.js"></script>
    <script src="publico/js/esqueci-senha.js?v=1"></script>

</body>

</html>