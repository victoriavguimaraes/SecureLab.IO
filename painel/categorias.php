<?php
require_once "../seguranca/acesso-administrador.php";
require_once "../configuracao/conexao.php";

$mensagem = "";
$tipo_mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $acao = $_POST["acao"] ?? "";

    if ($acao === "cadastrar") {
        $nome = trim($_POST["nome"]);

        if (empty($nome)) {
            $mensagem = "Preencha o campo obrigatório.";
            $tipo_mensagem = "erro";
        } else {
            $stmt = $pdo->prepare("SELECT id FROM categorias WHERE nome = ?");
            $stmt->execute([$nome]);

            if ($stmt->rowCount() > 0) {
                $mensagem = "Já existe uma categoria cadastrada com esse nome.";
                $tipo_mensagem = "erro";
            } else {
                $stmt = $pdo->prepare("INSERT INTO categorias (nome, status) VALUES (?, 'ativo')");
                $stmt->execute([$nome]);

                $mensagem = "Categoria cadastrada com sucesso.";
                $tipo_mensagem = "sucesso";
            }
        }
    }

    if ($acao === "editar") {
        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
        $nome = trim($_POST["nome"]);
        $status = $_POST["status"];

        if (!$id || empty($nome)) {
            $mensagem = "Preencha o campo obrigatório.";
            $tipo_mensagem = "erro";
        } else {
            $stmt = $pdo->prepare("SELECT id FROM categorias WHERE nome = ? AND id <> ?");
            $stmt->execute([$nome, $id]);

            if ($stmt->rowCount() > 0) {
                $mensagem = "Já existe uma categoria cadastrada com esse nome.";
                $tipo_mensagem = "erro";
            } else {
                $stmt = $pdo->prepare("UPDATE categorias SET nome = ?, status = ? WHERE id = ?");
                $stmt->execute([$nome, $status, $id]);

                $mensagem = "Categoria atualizada com sucesso.";
                $tipo_mensagem = "sucesso";
            }
        }
    }

    if ($acao === "inativar") {
        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

        if ($id) {
            $stmt = $pdo->prepare("UPDATE categorias SET status = 'inativo' WHERE id = ?");
            $stmt->execute([$id]);

            $mensagem = "Categoria inativada com sucesso.";
            $tipo_mensagem = "sucesso";
        }
    }

    if ($acao === "ativar") {
        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

        if ($id) {
            $stmt = $pdo->prepare("UPDATE categorias SET status = 'ativo' WHERE id = ?");
            $stmt->execute([$id]);

            $mensagem = "Categoria ativada com sucesso.";
            $tipo_mensagem = "sucesso";
        }
    }
}

$stmt = $pdo->prepare("SELECT * FROM categorias ORDER BY nome ASC");
$stmt->execute();
$categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <title>Categorias | SecureLab</title>
    <link rel="icon" type="image/png" href="../publico/img/logo.png">
    <link rel="stylesheet" href="../publico/css/estilo.css?v=6">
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
                <span class="section-code">// CATEGORIAS</span>
                <h1>Gerenciar categorias</h1>
                <p>Cadastre, edite, ative ou inative as categorias usadas para organizar as ferramentas.</p>
            </div>

            <button class="admin-page-button" onclick="abrirCadastro()">
                Nova categoria
            </button>
        </section>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (count($categorias) > 0): ?>
                        <?php foreach ($categorias as $categoria): ?>
                            <tr>
                                <td data-label="Nome"><?= htmlspecialchars($categoria["nome"]) ?></td>
                                <td data-label="Status">
                                    <span class="status-pill <?= $categoria["status"] === "ativo" ? "status-active" : "status-inactive" ?>">
                                        <?= htmlspecialchars($categoria["status"]) ?>
                                    </span>
                                </td>
                                <td data-label="Ações">
                                    <div class="table-actions">
                                        <button
                                            class="table-button"
                                            onclick='abrirVisualizacao(<?= json_encode($categoria, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                            Visualizar
                                        </button>

                                        <button
                                            class="table-button"
                                            onclick='abrirEdicao(<?= json_encode($categoria, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                            Editar
                                        </button>

                                        <?php if ($categoria["status"] === "ativo"): ?>
                                            <form method="POST" class="action-form">
                                                <input type="hidden" name="acao" value="inativar">
                                                <input type="hidden" name="id" value="<?= $categoria["id"] ?>">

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
                                                <input type="hidden" name="id" value="<?= $categoria["id"] ?>">

                                                <button
                                                    type="button"
                                                    class="table-button success"
                                                    onclick="abrirConfirmacao(this.form, 'ativar')">
                                                    Ativar
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3">Nenhuma categoria cadastrada.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </main>

    <div class="modal-overlay" id="categoriaModal">
        <div class="modal-card">
            <button class="modal-close" onclick="fecharModal()">×</button>

            <span class="section-code" id="modalCode">// NOVA CATEGORIA</span>
            <h2 id="modalTitle">Cadastrar categoria</h2>

            <form method="POST">
                <input type="hidden" name="acao" id="acao" value="cadastrar">
                <input type="hidden" name="id" id="categoriaId">

                <label>Nome da categoria *</label>
                <input type="text" name="nome" id="nome" required>

                <div id="statusGroup" style="display: none;">
                    <label>Status</label>
                    <select name="status" id="status">
                        <option value="ativo">Ativo</option>
                        <option value="inativo">Inativo</option>
                    </select>
                </div>

                <button type="submit">Salvar</button>
            </form>
        </div>
    </div>

    <div class="modal-overlay" id="visualizarModal">
        <div class="modal-card">
            <button class="modal-close" onclick="fecharVisualizacao()">×</button>

            <span class="section-code">// DETALHES DA CATEGORIA</span>
            <h2>Visualizar categoria</h2>

            <label>Nome</label>
            <p id="viewNome"></p>

            <label>Status</label>
            <p id="viewStatus"></p>
        </div>
    </div>

    <div class="confirm-overlay" id="confirmModal">
        <div class="confirm-card">
            <span class="section-code">// CONFIRMAÇÃO</span>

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
        let formConfirmacao = null;

        function abrirCadastro() {
            document.getElementById("categoriaModal").classList.add("active");

            document.getElementById("modalCode").innerText = "// NOVA CATEGORIA";
            document.getElementById("modalTitle").innerText = "Cadastrar categoria";

            document.getElementById("acao").value = "cadastrar";
            document.getElementById("categoriaId").value = "";
            document.getElementById("nome").value = "";

            document.getElementById("statusGroup").style.display = "none";
        }

        function abrirVisualizacao(categoria) {
            document.getElementById("viewNome").innerText = categoria.nome;
            document.getElementById("viewStatus").innerText = categoria.status === "ativo" ? "Ativo" : "Inativo";

            document.getElementById("visualizarModal").classList.add("active");
        }

        function fecharVisualizacao() {
            document.getElementById("visualizarModal").classList.remove("active");
        }

        function abrirEdicao(categoria) {
            document.getElementById("categoriaModal").classList.add("active");

            document.getElementById("modalCode").innerText = "// EDITAR CATEGORIA";
            document.getElementById("modalTitle").innerText = "Editar categoria";

            document.getElementById("acao").value = "editar";
            document.getElementById("categoriaId").value = categoria.id;
            document.getElementById("nome").value = categoria.nome;
            document.getElementById("status").value = categoria.status;

            document.getElementById("statusGroup").style.display = "block";
        }

        function fecharModal() {
            document.getElementById("categoriaModal").classList.remove("active");
        }

        function abrirConfirmacao(form, acao) {
            formConfirmacao = form;

            const modal = document.getElementById("confirmModal");
            const title = document.getElementById("confirmTitle");
            const text = document.getElementById("confirmText");
            const button = document.getElementById("confirmButton");

            if (acao === "inativar") {
                title.innerText = "Inativar categoria";
                text.innerText = "As ferramentas dessa categoria continuarão existindo, mas a categoria deixará de aparecer como opção para novos cadastros.";
                button.innerText = "Inativar";
                button.classList.add("danger");
                button.classList.remove("success");
            } else {
                title.innerText = "Ativar categoria";
                text.innerText = "Essa categoria voltará a aparecer como opção ao cadastrar ou editar ferramentas.";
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

        document.getElementById("confirmButton").addEventListener("click", function () {
            if (formConfirmacao) {
                formConfirmacao.submit();
            }
        });
    </script>

    <script src="../publico/js/modal-fechar-fora.js"></script>

    <?php include '../partes/acessibilidade.php'; ?>

</body>

</html>
