document.addEventListener("DOMContentLoaded", function () {
    const contrastButtons = document.querySelectorAll("[data-contrast-toggle]");

    if (localStorage.getItem("highContrast") === "enabled") {
        document.body.classList.add("high-contrast");
    }

    contrastButtons.forEach(function (button) {
        button.addEventListener("click", function () {
            document.body.classList.toggle("high-contrast");

            if (document.body.classList.contains("high-contrast")) {
                localStorage.setItem("highContrast", "enabled");
            } else {
                localStorage.setItem("highContrast", "disabled");
            }
        });
    });
});