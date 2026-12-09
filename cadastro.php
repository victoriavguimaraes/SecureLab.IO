<?php
require_once "configuracao/sessao.php";
require_once "configuracao/conexao.php";
require_once "configuracao/google.php";

$googleConfigurado = GOOGLE_CLIENT_ID !== "SEU_CLIENT_ID_AQUI.apps.googleusercontent.com";

$scriptsAuthCadastro = [
    '<strong>securelab</strong>:~$ criar_usuario

[01] validando dados...
[02] criptografando senha...
[03] ativando perfil de acesso...

<span class="ok">[OK]</span> ambiente seguro preparado.

<strong>securelab</strong>:~$',

    '<strong>securelab</strong>:~$ configurar_perfil

[01] definindo preferências iniciais...
[02] gerando identificador único...
[03] aplicando política de senha forte...

<span class="ok">[OK]</span> perfil pronto para uso.

<strong>securelab</strong>:~$',

    '<strong>securelab</strong>:~$ aceitar_termos

[01] exibindo política de uso ético...
[02] confirmando consentimento LGPD...
[03] registrando aceite com hora e data...

<span class="ok">[OK]</span> termos aceitos, conta liberada.

<strong>securelab</strong>:~$',
];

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
$sucesso = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"]);
    $email = trim($_POST["email"]);
    $senha = $_POST["senha"];
    $confirmarSenha = $_POST["confirmar_senha"];

    if (empty($nome) || empty($email) || empty($senha) || empty($confirmarSenha)) {
        $erro = "Preencha todos os campos obrigatórios.";
    } elseif ($senha !== $confirmarSenha) {
        $erro = "As senhas não coincidem.";
    } else {
        $sql = "SELECT id FROM usuarios WHERE email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);

        if ($stmt->rowCount() > 0) {
            $erro = "Este e-mail já está cadastrado.";
        } else {
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

            $sql = "INSERT INTO usuarios (nome, email, senha, status)
                    VALUES (?, ?, ?, 'ativo')";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nome, $email, $senhaHash]);

            $sucesso = "Usuário cadastrado com sucesso!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <title>Cadastro | SecureLab</title>
    <link rel="icon" type="image/png" href="publico/img/logo.png">
    <link rel="stylesheet" href="publico/css/estilo.css?v=5">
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

        <div class="auth-layout">

            <section class="auth-card">
                <span class="section-code">// CRIAR ACESSO</span>

                <h1>Criar conta</h1>

                <p class="auth-subtitle">
                    Cadastre-se para acessar o catálogo de ferramentas e conteúdos da plataforma.
                </p>

                <?php if ($erro): ?>
                    <div class="alert erro"><?= $erro ?></div>
                <?php endif; ?>

                <?php if ($sucesso): ?>
                    <div class="alert sucesso"><?= $sucesso ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-group">
                        <label>Nome completo</label>
                        <input type="text" name="nome" placeholder="Digite seu nome" required>
                    </div>

                    <div class="form-group">
                        <label>E-mail</label>
                        <input type="email" name="email" placeholder="seuemail@exemplo.com" required>
                    </div>

                    <div class="form-group">
                        <label>Senha</label>
                        <input type="password" name="senha" placeholder="Crie uma senha" required>
                    </div>

                    <div class="form-group">
                        <label>Confirmar senha</label>
                        <input type="password" name="confirmar_senha" placeholder="Confirme sua senha" required>
                    </div>

                    <button type="submit">Cadastrar</button>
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
                        Cadastro com Google ainda não configurado nesta instalação.
                    </p>
                <?php endif; ?>

                <p class="auth-link">
                    Já tem conta? <a href="login.php">Entrar na plataforma</a>
                </p>
            </section>

            <section class="auth-terminal">
                <div class="terminal-bar">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>

                <pre data-scripts="<?= htmlspecialchars(json_encode($scriptsAuthCadastro, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8') ?>"><strong>securelab</strong>:~$ criar_usuario

[01] validando dados...
[02] criptografando senha...
[03] ativando perfil de acesso...

<span class="ok">[OK]</span> ambiente seguro preparado.

<strong>securelab</strong>:~$</pre>
            </section>

        </div>
    </div>

    <?php include './partes/acessibilidade.php'; ?>

    <script src="publico/js/terminal-digitando.js?v=5"></script>

</body>

</html>