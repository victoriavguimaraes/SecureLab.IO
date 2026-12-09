<?php
require_once "../seguranca/acesso-administrador.php";
require_once "../configuracao/conexao.php";

$mensagem = "";
$tipo_mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $acao = $_POST["acao"] ?? "";

    if ($acao === "cadastrar") {
        $nome = trim($_POST["nome"]);
        $email = trim($_POST["email"]);
        $senha = $_POST["senha"];
        $confirmarSenha = $_POST["confirmar_senha"];

        if (empty($nome) || empty($email) || empty($senha) || empty($confirmarSenha)) {
            $mensagem = "Preencha todos os campos obrigatórios.";
            $tipo_mensagem = "erro";
        } elseif ($senha !== $confirmarSenha) {
            $mensagem = "As senhas não coincidem.";
            $tipo_mensagem = "erro";
        } else {
            $stmt = $pdo->prepare("SELECT id FROM administradores WHERE email = ?");
            $stmt->execute([$email]);

            if ($stmt->rowCount() > 0) {
                $mensagem = "Este e-mail já está cadastrado.";
                $tipo_mensagem = "erro";
            } else {
                $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

                $stmt = $pdo->prepare("
                    INSERT INTO administradores 
                    (nome, email, senha, status)
                    VALUES (?, ?, ?, 'ativo')
                ");

                $stmt->execute([$nome, $email, $senhaHash]);

                $mensagem = "Administrador cadastrado com sucesso.";
                $tipo_mensagem = "sucesso";
            }
        }
    }

    if ($acao === "editar") {
        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
        $nome = trim($_POST["nome"]);
        $email = trim($_POST["email"]);
        $status = $_POST["status"];
        $novaSenha = $_POST["nova_senha"] ?? "";
        $confirmarSenha = $_POST["confirmar_senha"] ?? "";

        if (!$id || empty($nome) || empty($email)) {
            $mensagem = "Preencha os campos obrigatórios.";
            $tipo_mensagem = "erro";
        } elseif (!empty($novaSenha) && $novaSenha !== $confirmarSenha) {
            $mensagem = "As senhas não coincidem.";
            $tipo_mensagem = "erro";
        } else {
            $stmt = $pdo->prepare("SELECT id FROM administradores WHERE email = ? AND id <> ?");
            $stmt->execute([$email, $id]);

            if ($stmt->rowCount() > 0) {
                $mensagem = "Este e-mail já está sendo usado por outra conta.";
                $tipo_mensagem = "erro";
            } else {
                if (!empty($novaSenha)) {
                    $senhaHash = password_hash($novaSenha, PASSWORD_DEFAULT);

                    $stmt = $pdo->prepare("
                        UPDATE administradores
                        SET nome = ?, email = ?, status = ?, senha = ?
                        WHERE id = ?
                    ");

                    $stmt->execute([$nome, $email, $status, $senhaHash, $id]);
                } else {
                    $stmt = $pdo->prepare("
                        UPDATE administradores
                        SET nome = ?, email = ?, status = ?
                        WHERE id = ?
                    ");

                    $stmt->execute([$nome, $email, $status, $id]);
                }

                $mensagem = "Administrador atualizado com sucesso.";
                $tipo_mensagem = "sucesso";
            }
        }
    }

    if ($acao === "inativar") {
        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

        if ($id && $id != $_SESSION["admin_id"]) {
            $stmt = $pdo->prepare("
                UPDATE administradores 
                SET status = 'inativo' 
                WHERE id = ?
            ");
            $stmt->execute([$id]);

            $mensagem = "Administrador inativado com sucesso.";
            $tipo_mensagem = "sucesso";
        }
    }

    if ($acao === "ativar") {
        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

        if ($id) {
            $stmt = $pdo->prepare("
                UPDATE administradores 
                SET status = 'ativo' 
                WHERE id = ?
            ");

            $stmt->execute([$id]);

            $mensagem = "Administrador ativado com sucesso.";
            $tipo_mensagem = "sucesso";
        }
    }
}

$sql = "SELECT * 
        FROM administradores 
        ORDER BY criado_em DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <title>Administradores | SecureLab</title>
    <link rel="icon" type="image/png" href="../publico/img/logo.png">
    <link rel="stylesheet" href="../publico/css/estilo.css?v=7">
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>

    <?php include "../partes/cabecalho-painel.php"; ?>

    <main class="admin-dashboard">

        <?php if ($mensagem): ?>
            <div class="toast-message <?= $tipo_mensagem ?>">
                <?= htmlspecialchars($mensagem) ?>
            </div>
        <?php endif; ?>

        <section class="admin-page-header">
            <div>
                <span class="section-code">// ADMINISTRADORES</span>
                <h1>Gerenciar administradores</h1>
                <p>Visualize, edite ou inative contas com acesso administrativo.</p>
            </div>

            <button class="admin-page-button" onclick="abrirCadastro()">
                Novo administrador
            </button>
        </section>

        <div class="table-card">
            <table class="tabela-larga">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($admins as $admin): ?>
                        <tr>
                            <td data-label="Nome"><?= htmlspecialchars($admin["nome"]) ?></td>
                            <td data-label="E-mail"><?= htmlspecialchars($admin["email"]) ?></td>
                            <td data-label="Status">
                                <span class="status-pill <?= $admin["status"] === "ativo" ? "status-active" : "status-inactive" ?>">
                                    <?= htmlspecialchars($admin["status"]) ?>
                                </span>
                            </td>
                            <td data-label="Ações">
                                <div class="table-actions">
                                    <button
                                        class="table-button"
                                        onclick='abrirVisualizacao(<?= json_encode($admin, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                        Visualizar
                                    </button>

                                    <button
                                        class="table-button"
                                        onclick='abrirEdicao(<?= json_encode($admin, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                        Editar
                                    </button>

                                    <?php if ($admin["id"] != $_SESSION["admin_id"]): ?>

                                        <?php if ($admin["status"] === "ativo"): ?>

                                            <form method="POST" class="action-form">
                                                <input type="hidden" name="acao" value="inativar">
                                                <input type="hidden" name="id" value="<?= $admin["id"] ?>">

                                                <button
                                                    type="button"
                                                    class="table-button danger"
                                                    onclick="abrirConfirmacao(this.form, 'inativar')">
                                                    Inativar
                                                </button>
                                            </form>

                                        <?php else: ?>

                                            <form method="POST" class="action-form">
                                                <input type="hidden" name="acao" value="ativar">
                                                <input type="hidden" name="id" value="<?= $admin["id"] ?>">

                                                <button
                                                    type="button"
                                                    class="table-button success"
                                                    onclick="abrirConfirmacao(this.form, 'ativar')">
                                                    Ativar
                                                </button>
                                            </form>

                                        <?php endif; ?>

                                    <?php else: ?>
                                        <span class="disabled-action">Conta atual</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </main>

    <div class="modal-overlay" id="adminModal">
        <div class="modal-card">
            <button class="modal-close" onclick="fecharModal()">×</button>

            <span class="section-code" id="modalCode">// NOVO ADMIN</span>
            <h2 id="modalTitle">Cadastrar administrador</h2>

            <form method="POST" id="adminForm">
                <input type="hidden" name="acao" id="acao" value="cadastrar">
                <input type="hidden" name="id" id="adminId">

                <label>Nome completo *</label>
                <input type="text" name="nome" id="nome" required>

                <label>E-mail *</label>
                <input type="email" name="email" id="email" required>

                <div id="statusGroup" style="display: none;">
                    <label>Status</label>
                    <select name="status" id="status">
                        <option value="ativo">Ativo</option>
                        <option value="inativo">Inativo</option>
                    </select>
                </div>

                <label id="senhaLabel">Senha *</label>
                <input type="password" name="senha" id="senha">

                <label id="novaSenhaLabel" style="display: none;">Nova senha</label>
                <input type="password" name="nova_senha" id="novaSenha" style="display: none;">

                <label>Confirmar senha</label>
                <input type="password" name="confirmar_senha" id="confirmarSenha">

                <button type="submit">Salvar</button>
            </form>
        </div>
    </div>

    <div class="modal-overlay" id="visualizarModal">
        <div class="modal-card">
            <button class="modal-close" onclick="fecharVisualizacao()">×</button>

            <span class="section-code">// DETALHES DO ADMINISTRADOR</span>
            <h2>Visualizar administrador</h2>

            <label>Nome completo</label>
            <p id="viewNome"></p>

            <label>E-mail</label>
            <p id="viewEmail"></p>

            <label>Status</label>
            <p id="viewStatus"></p>

            <label>Cadastrado em</label>
            <p id="viewCriadoEm"></p>
        </div>
    </div>

    <div class="confirm-overlay" id="confirmModal">
        <div class="confirm-card">
            <span class="section-code" id="confirmCode">// CONFIRMAÇÃO</span>

            <h2 id="confirmTitle">Confirmar ação</h2>

            <p id="confirmText">
                Deseja realmente executar esta ação?
            </p>

            <div class="confirm-actions">
                <button type="button" class="confirm-cancel" onclick="fecharConfirmacao()">
                    Cancelar
                </button>

                <button type="button" class="confirm-submit" id="confirmButton">
                    Confirmar
                </button>
            </div>
        </div>
    </div>

    <script>
        function abrirCadastro() {
            document.getElementById("adminModal").classList.add("active");

            document.getElementById("modalCode").innerText = "// NOVO ADMIN";
            document.getElementById("modalTitle").innerText = "Cadastrar administrador";

            document.getElementById("acao").value = "cadastrar";
            document.getElementById("adminId").value = "";
            document.getElementById("nome").value = "";
            document.getElementById("email").value = "";

            document.getElementById("statusGroup").style.display = "none";

            document.getElementById("senha").style.display = "block";
            document.getElementById("senhaLabel").style.display = "block";
            document.getElementById("senha").required = true;

            document.getElementById("novaSenha").style.display = "none";
            document.getElementById("novaSenhaLabel").style.display = "none";
            document.getElementById("novaSenha").required = false;

            document.getElementById("confirmarSenha").value = "";
        }

        function abrirVisualizacao(admin) {
            document.getElementById("viewNome").innerText = admin.nome;
            document.getElementById("viewEmail").innerText = admin.email;
            document.getElementById("viewStatus").innerText = admin.status === "ativo" ? "Ativo" : "Inativo";
            document.getElementById("viewCriadoEm").innerText = admin.criado_em;

            document.getElementById("visualizarModal").classList.add("active");
        }

        function fecharVisualizacao() {
            document.getElementById("visualizarModal").classList.remove("active");
        }

        function abrirEdicao(admin) {
            document.getElementById("adminModal").classList.add("active");

            document.getElementById("modalCode").innerText = "// EDITAR ADMIN";
            document.getElementById("modalTitle").innerText = "Editar administrador";

            document.getElementById("acao").value = "editar";
            document.getElementById("adminId").value = admin.id;
            document.getElementById("nome").value = admin.nome;
            document.getElementById("email").value = admin.email;
            document.getElementById("status").value = admin.status;

            document.getElementById("statusGroup").style.display = "block";

            document.getElementById("senha").style.display = "none";
            document.getElementById("senhaLabel").style.display = "none";
            document.getElementById("senha").required = false;
            document.getElementById("senha").value = "";

            document.getElementById("novaSenha").style.display = "block";
            document.getElementById("novaSenhaLabel").style.display = "block";
            document.getElementById("novaSenha").required = false;
            document.getElementById("novaSenha").value = "";

            document.getElementById("confirmarSenha").value = "";
        }

        function fecharModal() {
            document.getElementById("adminModal").classList.remove("active");
        }

        let formConfirmacao = null;

        function abrirConfirmacao(form, acao) {
            formConfirmacao = form;

            const modal = document.getElementById("confirmModal");
            const title = document.getElementById("confirmTitle");
            const text = document.getElementById("confirmText");
            const button = document.getElementById("confirmButton");

            if (acao === "inativar") {
                title.innerText = "Inativar administrador";
                text.innerText = "Essa conta perderá o acesso administrativo até ser ativada novamente.";
                button.innerText = "Inativar";
                button.classList.add("danger");
                button.classList.remove("success");
            } else {
                title.innerText = "Ativar administrador";
                text.innerText = "Essa conta voltará a ter acesso administrativo à plataforma.";
                button.innerText = "Ativar";
                button.classList.add("success");
                button.classList.remove("danger");
            }

            modal.classList.add("active");
        }

        function fecharConfirmacao() {
            document.getElementById("confirmModal").classList.remove("active");
            formConfirmacao = null;
        }

        document.getElementById("confirmButton").addEventListener("click", function() {
            if (formConfirmacao) {
                formConfirmacao.submit();
            }
        });
    </script>


    <script src="../publico/js/modal-fechar-fora.js"></script>

    <?php include '../partes/acessibilidade.php'; ?>

</body>

</html>