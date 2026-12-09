<?php
require_once "../seguranca/acesso-usuario.php";
require_once "../configuracao/conexao.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: ferramentas.php");
    exit;
}

$sql = "
    SELECT 
        ferramentas.*,
        categorias.nome AS categoria_nome
    FROM ferramentas
    LEFT JOIN categorias
        ON ferramentas.categoria_id = categorias.id
    WHERE ferramentas.id = ? 
      AND ferramentas.status = 'ativo'
";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$ferramenta = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$ferramenta) {
    header("Location: ferramentas.php");
    exit;
}

$relacionadas = [];

if (!empty($ferramenta["categoria_id"])) {
    $sqlRelacionadas = "
        SELECT id, nome, nivel
        FROM ferramentas
        WHERE categoria_id = ?
          AND status = 'ativo'
          AND id <> ?
        ORDER BY nome
        LIMIT 3
    ";
    $stmt = $pdo->prepare($sqlRelacionadas);
    $stmt->execute([$ferramenta["categoria_id"], $ferramenta["id"]]);
    $relacionadas = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($ferramenta["nome"]) ?> | SecureLab</title>
    <link rel="icon" type="image/png" href="../publico/img/logo.png">
    <link rel="stylesheet" href="../publico/css/estilo.css?v=4">
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>

    <?php include '../partes/cabecalho-usuario.php'; ?>

    <main class="admin-dashboard">

        <div class="page-back">
            <a href="ferramentas.php">Voltar para ferramentas</a>
        </div>

        <section class="admin-page-header">
            <div>
                <span class="section-code">
                    // <?= strtoupper(htmlspecialchars($ferramenta["categoria_nome"] ?? "SEM CATEGORIA")) ?>
                </span>

                <h1>
                    <?= htmlspecialchars($ferramenta["nome"]) ?>
                </h1>

                <p>
                    Informações técnicas, descrição e vídeo explicativo da ferramenta selecionada.
                </p>
            </div>
        </section>

        <section class="tool-view-layout">

            <article class="tool-info-card">

                <div class="tool-meta">
                    <span class="level-badge">
                        <?= htmlspecialchars($ferramenta["nivel"]) ?>
                    </span>
                </div>

                <h2>Descrição</h2>

                <p>
                    <?= nl2br(htmlspecialchars($ferramenta["descricao"])) ?>
                </p>

                <?php
                $dicasPreRequisito = [
                    "Básico" => "Não é necessário conhecimento prévio: noções gerais de redes ou sistemas operacionais já ajudam bastante.",
                    "Intermediário" => "Recomendado ter familiaridade básica com terminal/linha de comando e conceitos de redes.",
                    "Avançado" => "Recomendado ter experiência prévia com testes de segurança e boa base em redes e sistemas operacionais.",
                ];
                $dicaAtual = $dicasPreRequisito[$ferramenta["nivel"]] ?? null;
                ?>

                <?php if ($dicaAtual): ?>
                    <div class="warning-box">
                        <strong>Pré-requisitos:</strong>
                        <?= htmlspecialchars($dicaAtual) ?>
                    </div>
                <?php endif; ?>

                <div class="warning-box">
                    <strong>Uso ético e LGPD:</strong>
                    utilize esta ferramenta apenas em ambientes autorizados, para fins de estudo,
                    testes de segurança e proteção de sistemas. Usar ferramentas de segurança contra
                    sistemas ou dados de terceiros sem autorização é crime e pode violar a Lei Geral
                    de Proteção de Dados (LGPD) — o objetivo aqui é aprender a proteger dados, não
                    expô-los.
                </div>

            </article>

            <aside class="tool-video-card">
                <span class="section-code">// VÍDEO EXPLICATIVO</span>

                <div class="video-box" id="videoBox">
                    <iframe
                        src="<?= htmlspecialchars($ferramenta["video_url"]) ?>"
                        title="Vídeo explicativo"
                        frameborder="0"
                        allowfullscreen>
                    </iframe>
                </div>

                <div class="video-actions">
                    <button type="button" class="btn-cinema" id="btnCinema">
                        <i class="bi bi-arrows-fullscreen"></i>
                        Modo cinema
                    </button>

                    <?php if (!empty($ferramenta["link_oficial"])): ?>
                        <a
                            href="<?= htmlspecialchars($ferramenta["link_oficial"]) ?>"
                            class="btn-cinema"
                            target="_blank"
                            rel="noopener noreferrer">
                            <i class="bi bi-box-arrow-up-right"></i>
                            Documentação oficial
                        </a>
                    <?php endif; ?>
                </div>
            </aside>

        </section>

        <?php if (count($relacionadas) > 0): ?>
            <section class="admin-page-header" style="margin-top: 40px;">
                <div>
                    <span class="section-code">// CONTINUE APRENDENDO</span>
                    <h2 style="font-size: 24px; margin-top: 14px;">Ferramentas relacionadas</h2>
                </div>
            </section>

            <section class="admin-actions">
                <?php foreach ($relacionadas as $rel): ?>
                    <a href="ferramenta.php?id=<?= $rel["id"] ?>" class="admin-action-card">
                        <span class="section-code">// <?= strtoupper(htmlspecialchars($rel["nivel"])) ?></span>
                        <h3><?= htmlspecialchars($rel["nome"]) ?></h3>
                    </a>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>

    </main>

    <div class="cinema-backdrop" id="cinemaBackdrop"></div>

    <script>
        (function () {
            const btnCinema = document.getElementById("btnCinema");
            const backdrop = document.getElementById("cinemaBackdrop");

            function sairModoCinema() {
                document.body.classList.remove("cinema-mode");
                btnCinema.innerHTML = '<i class="bi bi-arrows-fullscreen"></i> Modo cinema';
            }

            btnCinema.addEventListener("click", function () {
                const ativo = document.body.classList.toggle("cinema-mode");
                btnCinema.innerHTML = ativo
                    ? '<i class="bi bi-fullscreen-exit"></i> Sair do modo cinema'
                    : '<i class="bi bi-arrows-fullscreen"></i> Modo cinema';
            });

            backdrop.addEventListener("click", sairModoCinema);

            document.addEventListener("keydown", function (evento) {
                if (evento.key === "Escape") {
                    sairModoCinema();
                }
            });
        })();
    </script>

    <?php include '../partes/acessibilidade.php'; ?>

</body>

</html>