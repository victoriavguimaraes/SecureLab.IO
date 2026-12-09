<?php
$raizPublica = (
    strpos($_SERVER['PHP_SELF'], '/painel/') !== false ||
    strpos($_SERVER['PHP_SELF'], '/area-usuario/') !== false
) ? '../' : '';

$nomeArquivoAtual = basename($_SERVER['PHP_SELF']);
$estaNaHome = $nomeArquivoAtual === 'index.php' || $nomeArquivoAtual === '';
$prefixoAncora = $estaNaHome ? '' : ($raizPublica . 'index.php');

$logado = isset($_SESSION['tipo_login']);
$linkArea = $logado
    ? ($_SESSION['tipo_login'] === 'admin' ? $raizPublica . 'painel/index.php' : $raizPublica . 'area-usuario/ferramentas.php')
    : $raizPublica . 'login.php';

$linkLogo = $estaNaHome ? '#topo' : ($raizPublica . 'index.php');
?>

<header class="site-header">
    <a href="<?= $linkLogo ?>" class="logo-link" aria-label="Página inicial SecureLab">
        <div class="logo">
            <span></span>
            SECURELAB<span class="dot">.IO</span>
        </div>
    </a>

    <input type="checkbox" id="menu-publico" class="menu-publico-check" aria-hidden="true">
    <label for="menu-publico" class="menu-publico-botao" aria-label="Abrir menu de navegação">
        <i class="bi bi-list"></i>
    </label>

    <nav class="menu menu-publico-links" aria-label="Menu principal">
        <a href="<?= $prefixoAncora ?>#categorias">Categorias</a>
        <a href="<?= $prefixoAncora ?>#catalogo">Catálogo</a>
        <a href="<?= $prefixoAncora ?>#sobre">Sobre</a>

        <?php if ($logado): ?>
            <a href="<?= $linkArea ?>" class="menu-mobile-only">Minha área</a>
            <a href="<?= $raizPublica ?>acoes/sair.php" class="menu-mobile-only destaque">Sair</a>
        <?php else: ?>
            <a href="<?= $raizPublica ?>login.php" class="menu-mobile-only">Entrar</a>
            <a href="<?= $raizPublica ?>cadastro.php" class="menu-mobile-only destaque">Criar conta</a>
        <?php endif; ?>
    </nav>

    <div class="header-actions">
        <?php if ($logado): ?>
            <a href="<?= $linkArea ?>" class="login-link">Minha área</a>
            <a href="<?= $raizPublica ?>acoes/sair.php" class="btn-light">Sair</a>
        <?php else: ?>
            <a href="<?= $raizPublica ?>login.php" class="login-link">Entrar</a>
            <a href="<?= $raizPublica ?>cadastro.php" class="btn-light">Criar conta</a>
        <?php endif; ?>
    </div>
</header>
