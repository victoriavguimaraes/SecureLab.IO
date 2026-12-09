<header class="topbar topbar-usuario">
    <a href="ferramentas.php" class="logo">
        <span></span>
        SECURELAB<span class="dot">.IO</span>
    </a>

    <button class="btn-menu-usuario" id="btnMenuUsuario" aria-label="Abrir menu">
        <i class="bi bi-list"></i>
    </button>

    <nav class="menu-usuario" id="menuUsuario">
        <span class="user-greeting">
            <span class="user-avatar-mini">
                <?php if (!empty($_SESSION["usuario_foto"])): ?>
                    <img src="../<?= htmlspecialchars($_SESSION["usuario_foto"]) ?>" alt="">
                <?php else: ?>
                    <i class="bi bi-person-circle" aria-hidden="true"></i>
                <?php endif; ?>
            </span>
            Olá, <?= htmlspecialchars($_SESSION["usuario_nome"]) ?>
        </span>

        <a href="conta.php">Minha conta</a>
        <a href="../acoes/sair.php">Sair</a>
    </nav>
</header>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const botao = document.getElementById("btnMenuUsuario");
    const menu = document.getElementById("menuUsuario");

    if (botao && menu) {
        botao.addEventListener("click", function () {
            menu.classList.toggle("ativo");
        });
    }
});
</script>