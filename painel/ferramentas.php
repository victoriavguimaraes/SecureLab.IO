<?php
require_once "../seguranca/acesso-administrador.php";
require_once "../configuracao/conexao.php";

$mensagem = "";
$tipo_mensagem = "";
$temLinkOficial = colunaExiste($pdo, "ferramentas", "link_oficial");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $acao = $_POST["acao"] ?? "";

    if ($acao === "cadastrar") {
        $nome = trim($_POST["nome"]);
        $descricao = trim($_POST["descricao"]);
        $categoria_id = trim($_POST["categoria_id"]);
        $nivel = $_POST["nivel"];
        $video_url = trim($_POST["video_url"]);
        $link_oficial = trim($_POST["link_oficial"] ?? "");

        if (empty($nome) || empty($descricao) || empty($video_url)) {
            $mensagem = "Preencha os campos obrigatórios.";
            $tipo_mensagem = "erro";
        } elseif ($temLinkOficial) {
            $stmt = $pdo->prepare("
                INSERT INTO ferramentas 
                (nome, descricao, categoria_id, nivel, video_url, link_oficial, status)
                VALUES (?, ?, ?, ?, ?, ?, 'ativo')
            ");

            $stmt->execute([$nome, $descricao, $categoria_id, $nivel, $video_url, $link_oficial]);

            $mensagem = "Ferramenta cadastrada com sucesso.";
            $tipo_mensagem = "sucesso";
        } else {
            $stmt = $pdo->prepare("
                INSERT INTO ferramentas 
                (nome, descricao, categoria_id, nivel, video_url, status)
                VALUES (?, ?, ?, ?, ?, 'ativo')
            ");

            $stmt->execute([$nome, $descricao, $categoria_id, $nivel, $video_url]);

            $mensagem = "Ferramenta cadastrada com sucesso.";
            $tipo_mensagem = "sucesso";
        }
    }

    if ($acao === "editar") {
        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
        $nome = trim($_POST["nome"]);
        $descricao = trim($_POST["descricao"]);
        $categoria_id = trim($_POST["categoria_id"]);
        $nivel = $_POST["nivel"];
        $video_url = trim($_POST["video_url"]);
        $link_oficial = trim($_POST["link_oficial"] ?? "");
        $status = $_POST["status"];

        if (!$id || empty($nome) || empty($descricao) || empty($video_url)) {
            $mensagem = "Preencha os campos obrigatórios.";
            $tipo_mensagem = "erro";
        } elseif ($temLinkOficial) {
            $stmt = $pdo->prepare("
                UPDATE ferramentas
                SET nome = ?, descricao = ?, categoria_id = ?, nivel = ?, video_url = ?, link_oficial = ?, status = ?
                WHERE id = ?
            ");

            $stmt->execute([$nome, $descricao, $categoria_id, $nivel, $video_url, $link_oficial, $status, $id]);

            $mensagem = "Ferramenta atualizada com sucesso.";
            $tipo_mensagem = "sucesso";
        } else {
            $stmt = $pdo->prepare("
                UPDATE ferramentas
                SET nome = ?, descricao = ?, categoria_id = ?, nivel = ?, video_url = ?, status = ?
                WHERE id = ?
            ");

            $stmt->execute([$nome, $descricao, $categoria_id, $nivel, $video_url, $status, $id]);

            $mensagem = "Ferramenta atualizada com sucesso.";
            $tipo_mensagem = "sucesso";
        }
    }

    if ($acao === "inativar") {
        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

        if ($id) {
            $stmt = $pdo->prepare("
                UPDATE ferramentas
                SET status = 'inativo'
                WHERE id = ?
            ");

            $stmt->execute([$id]);

            $mensagem = "Ferramenta inativada com sucesso.";
            $tipo_mensagem = "sucesso";
        }
    }

    if ($acao === "ativar") {
        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

        if ($id) {
            $stmt = $pdo->prepare("
                UPDATE ferramentas
                SET status = 'ativo'
                WHERE id = ?
            ");

            $stmt->execute([$id]);

            $mensagem = "Ferramenta ativada com sucesso.";
            $tipo_mensagem = "sucesso";
        }
    }
}

$sql = "
    SELECT 
        ferramentas.*,
        categorias.nome AS categoria_nome

    FROM ferramentas

    LEFT JOIN categorias
        ON ferramentas.categoria_id = categorias.id

    ORDER BY ferramentas.criado_em DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$ferramentas = $stmt->fetchAll(PDO::FETCH_ASSOC);

$sqlCategorias = "SELECT id, nome 
                FROM categorias 
                WHERE status = 'ativo' 
                ORDER BY nome ASC";

$stmtCategorias = $pdo->prepare($sqlCategorias);
$stmtCategorias->execute();
$categorias = $stmtCategorias->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <title>Ferramentas | SecureLab</title>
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
                <span class="section-code">// FERRAMENTAS</span>
                <h1>Gerenciar ferramentas</h1>
                <p>Cadastre, edite, ative ou inative ferramentas exibidas na plataforma.</p>
            </div>

            <button class="admin-page-button" onclick="abrirCadastro()">
                Nova ferramenta
            </button>
        </section>

        <div class="table-card">
            <table class="tabela-larga">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Categoria</th>
                        <th>Nível</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (count($ferramentas) > 0): ?>
                        <?php foreach ($ferramentas as $ferramenta): ?>
                            <tr>
                                <td data-label="Nome"><?= htmlspecialchars($ferramenta["nome"]) ?></td>
                                <td data-label="Categoria">
                                    <?= htmlspecialchars($ferramenta["categoria_nome"] ?? "Sem categoria") ?>
                                </td>
                                <td data-label="Nível"><?= htmlspecialchars($ferramenta["nivel"]) ?></td>
                                <td data-label="Status">
                                    <span class="status-pill <?= $ferramenta["status"] === "ativo" ? "status-active" : "status-inactive" ?>">
                                        <?= htmlspecialchars($ferramenta["status"]) ?>
                                    </span>
                                </td>
                                <td data-label="Ações">
                                    <div class="table-actions">
                                        <button
                                            class="table-button"
                                            onclick='abrirVisualizacao(<?= json_encode($ferramenta, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                            Visualizar
                                        </button>

                                        <button
                                            class="table-button"
                                            onclick='abrirEdicao(<?= json_encode($ferramenta, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                            Editar
                                        </button>

                                        <?php if ($ferramenta["status"] === "ativo"): ?>
                                            <form method="POST" class="action-form">
                                                <input type="hidden" name="acao" value="inativar">
                                                <input type="hidden" name="id" value="<?= $ferramenta["id"] ?>">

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
                                                <input type="hidden" name="id" value="<?= $ferramenta["id"] ?>">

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
                            <td colspan="5">Nenhuma ferramenta cadastrada.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </main>

    <div class="modal-overlay" id="ferramentaModal">
        <div class="modal-card">
            <button class="modal-close" onclick="fecharModal()">×</button>

            <span class="section-code" id="modalCode">// NOVA FERRAMENTA</span>
            <h2 id="modalTitle">Cadastrar ferramenta</h2>

            <form method="POST">
                <input type="hidden" name="acao" id="acao" value="cadastrar">
                <input type="hidden" name="id" id="ferramentaId">

                <label>Nome da ferramenta *</label>
                <input type="text" name="nome" id="nome" required>

                <label>Descrição *</label>
                <textarea name="descricao" id="descricao" required></textarea>

                <label>Categoria</label>
                <select name="categoria_id" id="categoria_id">
                    <option value="">Selecione uma categoria</option>

                    <?php foreach ($categorias as $categoria): ?>
                        <option value="<?= htmlspecialchars($categoria["id"]) ?>">
                            <?= htmlspecialchars($categoria["nome"]) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label>Nível</label>
                <select name="nivel" id="nivel">
                    <option value="Básico">Básico</option>
                    <option value="Intermediário">Intermediário</option>
                    <option value="Avançado">Avançado</option>
                </select>

                <label>URL do vídeo *</label>
                <input
                    type="text"
                    name="video_url"
                    id="video_url"
                    placeholder="https://www.youtube.com/embed/ID_DO_VIDEO"
                    required>

                <label>Link da documentação oficial</label>
                <input
                    type="text"
                    name="link_oficial"
                    id="link_oficial"
                    placeholder="https://nmap.org/docs.html (opcional)"
                    <?= $temLinkOficial ? "" : "disabled" ?>>
                <?php if (!$temLinkOficial): ?>
                    <small style="color: var(--text-muted); display: block; margin-top: -14px;">
                        Disponível após rodar o arquivo atualizacoes_banco.sql no banco de dados.
                    </small>
                <?php endif; ?>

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

            <span class="section-code">// DETALHES DA FERRAMENTA</span>
            <h2>Visualizar ferramenta</h2>

            <label>Nome</label>
            <p id="viewNome"></p>

            <label>Categoria</label>
            <p id="viewCategoria"></p>

            <label>Nível</label>
            <p id="viewNivel"></p>

            <label>Descrição</label>
            <p id="viewDescricao"></p>

            <label>URL do vídeo</label>
            <div class="view-field-com-icone">
                <p id="viewVideo"></p>
                <a id="viewVideoLink" href="#" target="_blank" rel="noopener noreferrer" class="view-field-icone-botao" title="Assistir no YouTube">
                    <i class="bi bi-youtube" aria-hidden="true"></i>
                </a>
            </div>

            <label>Link da documentação oficial</label>
            <p id="viewLinkOficial"></p>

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
            document.getElementById("ferramentaModal").classList.add("active");

            document.getElementById("modalCode").innerText = "// NOVA FERRAMENTA";
            document.getElementById("modalTitle").innerText = "Cadastrar ferramenta";

            document.getElementById("acao").value = "cadastrar";
            document.getElementById("ferramentaId").value = "";
            document.getElementById("nome").value = "";
            document.getElementById("descricao").value = "";
            document.getElementById("categoria_id").value = "";
            document.getElementById("nivel").value = "Básico";
            document.getElementById("video_url").value = "";
            document.getElementById("link_oficial").value = "";

            document.getElementById("statusGroup").style.display = "none";
        }

        function urlAssistirYoutube(url) {
            if (!url) {
                return url;
            }

            const embedMatch = url.match(/youtube\.com\/embed\/([^?&/]+)/);
            if (embedMatch) {
                return "https://www.youtube.com/watch?v=" + embedMatch[1];
            }

            const shortMatch = url.match(/youtu\.be\/([^?&/]+)/);
            if (shortMatch) {
                return "https://www.youtube.com/watch?v=" + shortMatch[1];
            }

            return url;
        }

        function abrirVisualizacao(ferramenta) {
            document.getElementById("viewNome").innerText = ferramenta.nome;
            document.getElementById("viewCategoria").innerText = ferramenta.categoria_nome || "Sem categoria";
            document.getElementById("viewNivel").innerText = ferramenta.nivel;
            document.getElementById("viewDescricao").innerText = ferramenta.descricao;
            document.getElementById("viewVideo").innerText = ferramenta.video_url;
            document.getElementById("viewVideoLink").href = urlAssistirYoutube(ferramenta.video_url);
            document.getElementById("viewLinkOficial").innerText = ferramenta.link_oficial || "Não informado";
            document.getElementById("viewStatus").innerText = ferramenta.status === "ativo" ? "Ativo" : "Inativo";

            document.getElementById("visualizarModal").classList.add("active");
        }

        function fecharVisualizacao() {
            document.getElementById("visualizarModal").classList.remove("active");
        }

        function abrirEdicao(ferramenta) {
            document.getElementById("ferramentaModal").classList.add("active");

            document.getElementById("modalCode").innerText = "// EDITAR FERRAMENTA";
            document.getElementById("modalTitle").innerText = "Editar ferramenta";

            document.getElementById("acao").value = "editar";
            document.getElementById("ferramentaId").value = ferramenta.id;
            document.getElementById("nome").value = ferramenta.nome;
            document.getElementById("descricao").value = ferramenta.descricao;
            document.getElementById("categoria_id").value = ferramenta.categoria_id;
            document.getElementById("nivel").value = ferramenta.nivel;
            document.getElementById("video_url").value = ferramenta.video_url;
            document.getElementById("link_oficial").value = ferramenta.link_oficial || "";
            document.getElementById("status").value = ferramenta.status;

            document.getElementById("statusGroup").style.display = "block";
        }

        function fecharModal() {
            document.getElementById("ferramentaModal").classList.remove("active");
        }

        function abrirConfirmacao(form, acao) {
            formConfirmacao = form;

            const modal = document.getElementById("confirmModal");
            const title = document.getElementById("confirmTitle");
            const text = document.getElementById("confirmText");
            const button = document.getElementById("confirmButton");

            if (acao === "inativar") {
                title.innerText = "Inativar ferramenta";
                text.innerText = "Essa ferramenta deixará de aparecer para os usuários da plataforma.";
                button.innerText = "Inativar";
                button.classList.add("danger");
                button.classList.remove("success");
            } else {
                title.innerText = "Ativar ferramenta";
                text.innerText = "Essa ferramenta voltará a aparecer para os usuários da plataforma.";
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