<?php
require_once "../seguranca/acesso-usuario.php";
require_once "../configuracao/conexao.php";

$busca = trim($_GET["busca"] ?? "");
$categoria_id = trim($_GET["categoria_id"] ?? "");
$nivel = trim($_GET["nivel"] ?? "");

$sql = "
    SELECT ferramentas.*, categorias.nome AS categoria_nome
    FROM ferramentas
    LEFT JOIN categorias
        ON ferramentas.categoria_id = categorias.id
    WHERE ferramentas.status = 'ativo'
";
$params = [];

if (!empty($busca)) {
    $sql .= " AND (nome LIKE ? OR descricao LIKE ? OR categoria_id LIKE ?)";
    $params[] = "%$busca%";
    $params[] = "%$busca%";
    $params[] = "%$busca%";
}

if (!empty($categoria_id)) {
    $sql .= " AND categoria_id = ?";
    $params[] = $categoria_id;
}

if (!empty($nivel)) {
    $sql .= " AND nivel = ?";
    $params[] = $nivel;
}

$sql .= " ORDER BY nome ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$ferramentas = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmtCategorias = $pdo->prepare("
    SELECT id, nome
    FROM categorias
    ORDER BY nome ASC
");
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
    <link rel="stylesheet" href="../publico/css/estilo.css?v=4">
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>

    <?php include '../partes/cabecalho-usuario.php'; ?>

    <main class="admin-dashboard">

        <section class="admin-page-header">
            <div>
                <span class="section-code">// CATÁLOGO</span>
                <h1>Ferramentas disponíveis</h1>
                <p>Explore ferramentas de cibersegurança, conteúdos técnicos e vídeos explicativos.</p>
            </div>
        </section>

        <section class="filter-panel">

            <form method="GET" class="filter-form">

                <div class="search-field">
                    <label>Pesquisar</label>
                    <input
                        type="text"
                        name="busca"
                        placeholder="Buscar por nome, descrição ou categoria..."
                        value="<?= htmlspecialchars($busca) ?>">
                </div>

                <div class="filter-row">

                    <div>
                        <label>Categoria</label>
                        <select name="categoria_id">
                            <option value="">Todas</option>

                            <?php foreach ($categorias as $cat): ?>
                                <option
                                    value="<?= htmlspecialchars($cat["id"]) ?>"
                                    <?= $categoria_id === $cat["id"] ? "selected" : "" ?>>
                                    <?= htmlspecialchars($cat["nome"]) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label>Nível</label>
                        <select name="nivel">
                            <option value="">Todos</option>
                            <option value="Básico" <?= $nivel === "Básico" ? "selected" : "" ?>>Básico</option>
                            <option value="Intermediário" <?= $nivel === "Intermediário" ? "selected" : "" ?>>Intermediário</option>
                            <option value="Avançado" <?= $nivel === "Avançado" ? "selected" : "" ?>>Avançado</option>
                        </select>
                    </div>

                    <button type="submit">Filtrar</button>

                    <a href="ferramentas.php" class="clear-filter">
                        Limpar
                    </a>

                </div>

            </form>

            <?php if (!empty($busca) || !empty($categoria_id) || !empty($nivel)): ?>

                <p class="result-count">
                    <?= count($ferramentas) ?> ferramenta(s) encontrada(s)
                </p>

            <?php endif; ?>

        </section>

        <section class="admin-actions">

            <?php if (count($ferramentas) > 0): ?>

                <?php foreach ($ferramentas as $ferramenta): ?>

                    <a href="ferramenta.php?id=<?= $ferramenta["id"] ?>" class="admin-action-card">

                        <span class="section-code">
                            // <?= strtoupper(htmlspecialchars($ferramenta["categoria_nome"])) ?>
                        </span>

                        <h3>
                            <?= htmlspecialchars($ferramenta["nome"]) ?>
                        </h3>

                        <p>
                            <?= htmlspecialchars(
                                mb_strimwidth(
                                    $ferramenta["descricao"],
                                    0,
                                    90,
                                    "...",
                                    "UTF-8"
                                )
                            ) ?>
                        </p>

                    </a>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="empty-message">
                    <span class="section-code">
                        // SEM RESULTADOS
                    </span>
                    <p>
                        Nenhuma ferramenta foi encontrada com os filtros selecionados.
                    </p>
                </div>

            <?php endif; ?>

        </section>

    </main>

    <?php include '../partes/acessibilidade.php'; ?>

</body>

</html>