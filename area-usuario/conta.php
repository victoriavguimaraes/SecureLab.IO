<?php
require_once "../seguranca/acesso-usuario.php";
require_once "../configuracao/conexao.php";

$mensagem = "";
$tipo_mensagem = "";
$usuarioId = $_SESSION["usuario_id"];
$temFotoColuna = colunaExiste($pdo, "usuarios", "foto");

$pastaUploads = __DIR__ . "/../publico/uploads/avatars/";
$extensoesPermitidas = ["jpg", "jpeg", "png", "webp"];
$tamanhoMaximo = 2 * 1024 * 1024;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $acao = $_POST["acao"] ?? "";

    if ($acao === "editar") {
        $nome = trim($_POST["nome"]);
        $email = trim($_POST["email"]);
        $novaSenha = $_POST["nova_senha"] ?? "";
        $confirmarSenha = $_POST["confirmar_senha"] ?? "";

        if (empty($nome) || empty($email)) {
            $mensagem = "Preencha os campos obrigatórios.";
            $tipo_mensagem = "erro";
        } elseif (!empty($novaSenha) && $novaSenha !== $confirmarSenha) {
            $mensagem = "As senhas não coincidem.";
            $tipo_mensagem = "erro";
        } else {
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ? AND id <> ?");
            $stmt->execute([$email, $usuarioId]);

            if ($stmt->rowCount() > 0) {
                $mensagem = "Este e-mail já está sendo usado por outra conta.";
                $tipo_mensagem = "erro";
            } else {
                if (!empty($novaSenha)) {
                    $senhaHash = password_hash($novaSenha, PASSWORD_DEFAULT);

                    $stmt = $pdo->prepare("
                        UPDATE usuarios
                        SET nome = ?, email = ?, senha = ?
                        WHERE id = ?
                    ");
                    $stmt->execute([$nome, $email, $senhaHash, $usuarioId]);
                } else {
                    $stmt = $pdo->prepare("
                        UPDATE usuarios
                        SET nome = ?, email = ?
                        WHERE id = ?
                    ");
                    $stmt->execute([$nome, $email, $usuarioId]);
                }

                $_SESSION["usuario_nome"] = $nome;

                $mensagem = "Dados atualizados com sucesso.";
                $tipo_mensagem = "sucesso";
            }
        }
    }

    if ($acao === "foto") {
        if (!$temFotoColuna) {
            $mensagem = "Recurso indisponível: rode o arquivo atualizacoes_banco.sql no banco de dados para habilitar a foto de perfil.";
            $tipo_mensagem = "erro";
        } elseif (!isset($_FILES["foto"]) || $_FILES["foto"]["error"] === UPLOAD_ERR_NO_FILE) {
            $mensagem = "Selecione uma imagem antes de enviar.";
            $tipo_mensagem = "erro";
        } elseif ($_FILES["foto"]["error"] !== UPLOAD_ERR_OK) {
            $mensagem = "Não foi possível enviar a imagem. Tente novamente.";
            $tipo_mensagem = "erro";
        } elseif ($_FILES["foto"]["size"] > $tamanhoMaximo) {
            $mensagem = "A imagem deve ter no máximo 2 MB.";
            $tipo_mensagem = "erro";
        } else {
            $extensao = strtolower(pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION));

            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeReal = finfo_file($finfo, $_FILES["foto"]["tmp_name"]);
            finfo_close($finfo);

            $mimesValidos = ["image/jpeg", "image/png", "image/webp"];

            if (!in_array($extensao, $extensoesPermitidas, true) || !in_array($mimeReal, $mimesValidos, true)) {
                $mensagem = "Formato inválido. Envie uma imagem JPG, PNG ou WEBP.";
                $tipo_mensagem = "erro";
            } else {
                if (!is_dir($pastaUploads)) {
                    mkdir($pastaUploads, 0755, true);
                }

                $nomeArquivo = "usuario-" . $usuarioId . "-" . uniqid() . "." . $extensao;
                $caminhoCompleto = $pastaUploads . $nomeArquivo;
                $caminhoRelativo = "publico/uploads/avatars/" . $nomeArquivo;

                if (move_uploaded_file($_FILES["foto"]["tmp_name"], $caminhoCompleto)) {
                    $stmt = $pdo->prepare("SELECT foto FROM usuarios WHERE id = ?");
                    $stmt->execute([$usuarioId]);
                    $fotoAntiga = $stmt->fetchColumn();

                    if ($fotoAntiga) {
                        $caminhoAntigo = __DIR__ . "/../" . $fotoAntiga;
                        if (is_file($caminhoAntigo)) {
                            unlink($caminhoAntigo);
                        }
                    }

                    $stmt = $pdo->prepare("UPDATE usuarios SET foto = ? WHERE id = ?");
                    $stmt->execute([$caminhoRelativo, $usuarioId]);

                    $_SESSION["usuario_foto"] = $caminhoRelativo;

                    $mensagem = "Foto de perfil atualizada com sucesso.";
                    $tipo_mensagem = "sucesso";
                } else {
                    $mensagem = "Não foi possível salvar a imagem no servidor.";
                    $tipo_mensagem = "erro";
                }
            }
        }
    }

    if ($acao === "inativar") {
        $stmt = $pdo->prepare("UPDATE usuarios SET status = 'inativo' WHERE id = ?");
        $stmt->execute([$usuarioId]);

        $_SESSION = [];
        session_unset();
        session_destroy();

        header("Location: ../login.php?conta=inativada");
        exit;
    }
}

$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$usuarioId]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);
$temFoto = !empty($usuario["foto"]);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <title>Minha conta | SecureLab</title>
    <link rel="icon" type="image/png" href="../publico/img/logo.png">
    <link rel="stylesheet" href="../publico/css/estilo.css?v=4">
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>

    <?php include '../partes/cabecalho-usuario.php'; ?>

    <main class="admin-dashboard">

        <?php if ($mensagem): ?>
            <div class="toast-message <?= $tipo_mensagem ?>">
                <?= htmlspecialchars($mensagem) ?>
            </div>
        <?php endif; ?>

        <section class="admin-page-header">
            <div>
                <span class="section-code">// MINHA CONTA</span>
                <h1>Gerenciar minha conta</h1>
                <p>Visualize e atualize os seus próprios dados cadastrais na plataforma.</p>
            </div>
        </section>

        <div class="account-layout">

            <aside class="account-sidebar">

                <div class="modal-card account-sidebar-card">
                    <div class="account-avatar">
                        <?php if ($temFoto): ?>
                            <img src="../<?= htmlspecialchars($usuario["foto"]) ?>" alt="">
                        <?php else: ?>
                            <i class="bi bi-person-circle" aria-hidden="true"></i>
                        <?php endif; ?>
                    </div>

                    <h3><?= htmlspecialchars($usuario["nome"]) ?></h3>
                    <p><?= htmlspecialchars($usuario["email"]) ?></p>

                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="acao" value="foto">

                        <label for="foto" class="sr-only">Escolher nova foto</label>
                        <input
                            type="file"
                            name="foto"
                            id="foto"
                            accept="image/png, image/jpeg, image/webp"
                            <?= $temFotoColuna ? "" : "disabled" ?>>

                        <?php if (!$temFotoColuna): ?>
                            <small style="color: var(--text-muted); display: block; margin-top: 8px;">
                                Recurso ainda não habilitado no banco de dados.
                            </small>
                        <?php endif; ?>

                        <button type="submit" style="margin-top: 12px;" <?= $temFotoColuna ? "" : "disabled" ?>>
                            <i class="bi bi-upload" aria-hidden="true"></i>
                            Enviar foto
                        </button>
                    </form>
                </div>

            </aside>

            <div class="account-main">

                <div class="modal-card">
                    <span class="section-code">// MEUS DADOS</span>
                    <h2>Editar dados</h2>

                    <form method="POST">
                        <input type="hidden" name="acao" value="editar">

                        <label>Nome completo *</label>
                        <input type="text" name="nome" value="<?= htmlspecialchars($usuario["nome"]) ?>" required>

                        <label>E-mail *</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($usuario["email"]) ?>" required>

                        <label>Nova senha</label>
                        <input type="password" name="nova_senha" placeholder="Deixe em branco para manter a senha atual">

                        <label>Confirmar nova senha</label>
                        <input type="password" name="confirmar_senha">

                        <button type="submit">Salvar alterações</button>
                    </form>
                </div>

                <div class="modal-card">
                    <span class="section-code">// ZONA DE RISCO</span>
                    <h2>Inativar minha conta</h2>

                    <div class="warning-box">
                        Ao inativar sua conta, você perderá o acesso à plataforma imediatamente e
                        será desconectado. Um administrador pode reativar sua conta posteriormente,
                        caso você queira voltar a acessá-la.
                    </div>

                    <form method="POST" id="formInativar">
                        <input type="hidden" name="acao" value="inativar">

                        <button
                            type="button"
                            class="table-button danger"
                            style="margin-top: 18px;"
                            onclick="abrirConfirmacao(document.getElementById('formInativar'))">
                            Inativar minha conta
                        </button>
                    </form>
                </div>

            </div>

        </div>

    </main>

    <div class="confirm-overlay" id="confirmModal">
        <div class="confirm-card">
            <span class="section-code">// CONFIRMAÇÃO</span>

            <h2>Inativar conta</h2>

            <p>
                Tem certeza que deseja inativar sua conta? Você será desconectado e
                não poderá acessar a plataforma até que ela seja reativada.
            </p>

            <div class="confirm-actions">
                <button type="button" class="confirm-cancel" onclick="fecharConfirmacao()">
                    Cancelar
                </button>

                <button type="button" class="confirm-submit danger" id="confirmButton">
                    Inativar
                </button>
            </div>
        </div>
    </div>

    <script>
        let formConfirmacao = null;

        function abrirConfirmacao(form) {
            formConfirmacao = form;
            document.getElementById("confirmModal").classList.add("active");
        }

        function fecharConfirmacao() {
            document.getElementById("confirmModal").classList.remove("active");
            formConfirmacao = null;
        }

        document.getElementById("confirmButton").addEventListener("click", function () {
            if (formConfirmacao) {
                formConfirmacao.submit();
            }
        });
    </script>

    <?php include '../partes/acessibilidade.php'; ?>

</body>

</html>
