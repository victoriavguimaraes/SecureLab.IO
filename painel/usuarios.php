<?php
require_once "../seguranca/acesso-administrador.php";
require_once "../configuracao/conexao.php";

$mensagem = "";
$tipo_mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["acao"] ?? "") === "ativar") {
    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

    if ($id) {
        $stmt = $pdo->prepare("UPDATE usuarios SET status = 'ativo' WHERE id = ?");
        $stmt->execute([$id]);

        $mensagem = "Usuário reativado com sucesso.";
        $tipo_mensagem = "sucesso";
    }
}

$sql = "SELECT *
        FROM usuarios
        ORDER BY criado_em DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <title>Usuários | SecureLab</title>
    <link rel="icon" type="image/png" href="../publico/img/logo.png">
    <link rel="stylesheet" href="../publico/css/estilo.css?v=4">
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
                <span class="section-code">// USUÁRIOS</span>
                <h1>Visualizar usuários</h1>
                <p>
                    Consulte as contas de usuários cadastradas na plataforma. A edição e a
                    inativação da própria conta são feitas pelo próprio usuário em "Minha conta".
                    Aqui o administrador pode apenas reativar uma conta, caso o acesso precise
                    ser restabelecido.
                </p>
            </div>
        </section>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (count($usuarios) > 0): ?>
                        <?php foreach ($usuarios as $usuario): ?>
                            <tr>
                                <td data-label="Nome"><?= htmlspecialchars($usuario["nome"]) ?></td>
                                <td data-label="E-mail"><?= htmlspecialchars($usuario["email"]) ?></td>
                                <td data-label="Status">
                                    <span class="status-pill <?= $usuario["status"] === "ativo" ? "status-active" : "status-inactive" ?>">
                                        <?= htmlspecialchars($usuario["status"]) ?>
                                    </span>
                                </td>
                                <td data-label="Ações">
                                    <div class="table-actions">
                                        <button
                                            class="table-button"
                                            onclick='abrirVisualizacao(<?= json_encode($usuario, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                            Visualizar
                                        </button>

                                        <?php if ($usuario["status"] !== "ativo"): ?>
                                            <form method="POST" class="action-form">
                                                <input type="hidden" name="acao" value="ativar">
                                                <input type="hidden" name="id" value="<?= $usuario["id"] ?>">

                                                <button type="submit" class="table-button success">
                                                    Reativar
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4">Nenhum usuário cadastrado.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </main>

    <div class="modal-overlay" id="visualizarModal">
        <div class="modal-card">
            <button class="modal-close" onclick="fecharVisualizacao()">×</button>

            <span class="section-code">// DETALHES DO USUÁRIO</span>
            <h2>Visualizar usuário</h2>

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

    <script>
        function abrirVisualizacao(usuario) {
            document.getElementById("viewNome").innerText = usuario.nome;
            document.getElementById("viewEmail").innerText = usuario.email;
            document.getElementById("viewStatus").innerText = usuario.status === "ativo" ? "Ativo" : "Inativo";
            document.getElementById("viewCriadoEm").innerText = usuario.criado_em;

            document.getElementById("visualizarModal").classList.add("active");
        }

        function fecharVisualizacao() {
            document.getElementById("visualizarModal").classList.remove("active");
        }
    </script>

    <script src="../publico/js/modal-fechar-fora.js"></script>

    <?php include '../partes/acessibilidade.php'; ?>

</body>

</html>
