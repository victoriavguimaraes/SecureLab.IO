<button
    type="button"
    class="floating-accessibility"
    data-contrast-toggle
    aria-label="Ativar ou desativar modo de alto contraste"
    title="Alto contraste">

    <i class="bi bi-circle-half"></i>

</button>

<?php
$caminhoJs = "publico/js/acessibilidade.js";

if (
    strpos($_SERVER['PHP_SELF'], '/painel/') !== false ||
    strpos($_SERVER['PHP_SELF'], '/area-usuario/') !== false
) {
    $caminhoJs = "../publico/js/acessibilidade.js";
}
?>

<script src="<?= $caminhoJs ?>"></script>