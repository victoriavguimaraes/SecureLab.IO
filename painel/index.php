<?php
require_once "../seguranca/acesso-administrador.php";
require_once "../configuracao/conexao.php";

$totalFerramentas = $pdo->query("SELECT COUNT(*) FROM ferramentas")->fetchColumn();

$totalUsuarios = $pdo->query("
    SELECT COUNT(*) 
    FROM usuarios 
")->fetchColumn();

$totalAdmins = $pdo->query("
    SELECT COUNT(*) 
    FROM administradores 
")->fetchColumn();

$totalCategorias = $pdo->query("
    SELECT COUNT(*) 
    FROM categorias 
")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <title>Painel Admin | SecureLab</title>
    <link rel="icon" type="image/png" href="../publico/img/logo.png">
    <link rel="stylesheet" href="../publico/css/estilo.css?v=6">
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>

    <?php include "../partes/cabecalho-painel.php"; ?>

    <main class="admin-dashboard">

        <section class="admin-hero admin-hero-full">

            <div>
                <span class="section-code">
                    // PAINEL ADMINISTRATIVO
                </span>

                <h1>
                    Controle da plataforma
                </h1>

                <p>
                    Gerencie ferramentas, usuários e conteúdos técnicos da SecureLab.
                </p>
            </div>

        </section>

        <section class="admin-stats">

            <div class="admin-stat-card">

                <div class="admin-stat-top">
                    <span class="admin-stat-number">
                        01
                    </span>

                    <span class="admin-stat-tag">
                        ADMINS
                    </span>
                </div>

                <h2><?= $totalAdmins ?></h2>

                <p>
                    administradores ativos
                </p>

            </div>

            <div class="admin-stat-card">

                <div class="admin-stat-top">
                    <span class="admin-stat-number">
                        02
                    </span>

                    <span class="admin-stat-tag">
                        CATEGORIAS
                    </span>
                </div>

                <h2><?= $totalCategorias ?></h2>

                <p>
                    categorias cadastradas
                </p>

            </div>

            <div class="admin-stat-card">

                <div class="admin-stat-top">
                    <span class="admin-stat-number">
                        03
                    </span>

                    <span class="admin-stat-tag">
                        FERRAMENTAS
                    </span>
                </div>

                <h2><?= $totalFerramentas ?></h2>

                <p>
                    ferramentas cadastradas na plataforma
                </p>

            </div>

            <div class="admin-stat-card">

                <div class="admin-stat-top">
                    <span class="admin-stat-number">
                        04
                    </span>

                    <span class="admin-stat-tag">
                        USUÁRIOS
                    </span>
                </div>

                <h2><?= $totalUsuarios ?></h2>

                <p>
                    usuários com acesso liberado
                </p>

            </div>

        </section>

        <section class="admin-actions">

            <a href="administradores.php" class="admin-action-card">

                <span class="section-code">
                    // ADMINISTRADORES
                </span>

                <h3>
                    Administradores
                </h3>

                <p>
                    gerenciar acessos administrativos
                </p>

            </a>

            <a href="categorias.php" class="admin-action-card">

                <span class="section-code">
                    // CATEGORIAS
                </span>

                <h3>
                    Categorias
                </h3>

                <p>
                    organizar categorias das ferramentas
                </p>

            </a>

            <a href="ferramentas.php" class="admin-action-card">

                <span class="section-code">
                    // MANAGE
                </span>

                <h3>
                    Gerenciar arsenal
                </h3>

                <p>
                    editar e controlar ferramentas
                </p>

            </a>

            <a href="usuarios.php" class="admin-action-card">

                <span class="section-code">
                    // USERS
                </span>

                <h3>
                    Usuários
                </h3>

                <p>
                    visualizar contas cadastradas
                </p>

            </a>

        </section>

    </main>


    <?php include '../partes/acessibilidade.php'; ?>

</body>

</html>