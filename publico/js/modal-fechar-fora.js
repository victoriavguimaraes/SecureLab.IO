document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".modal-overlay").forEach(function (overlay) {
        overlay.addEventListener("click", function (evento) {
            if (evento.target === overlay) {
                overlay.classList.remove("active");
            }
        });
    });
});
