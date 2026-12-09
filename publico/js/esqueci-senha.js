/*
 * "Esqueci minha senha" - apenas visual (demonstração).
 * Não envia nada ao servidor nem consulta o banco de dados.
 */
document.addEventListener("DOMContentLoaded", function () {
    var modal = document.getElementById("esqueciSenhaModal");
    if (!modal) return;

    var etapa1 = document.getElementById("esqueciSenhaEtapa1");
    var etapa2 = document.getElementById("esqueciSenhaEtapa2");
    var form = document.getElementById("esqueciSenhaForm");
    var campoEmail = document.getElementById("esqueciSenhaEmail");
    var erro = document.getElementById("esqueciSenhaErro");
    var botaoEnviar = document.getElementById("esqueciSenhaEnviar");
    var emailEnviado = document.getElementById("esqueciSenhaEmailEnviado");
    var temporizador = null;

    function abrir(evento) {
        evento.preventDefault();

        // Reinicia o modal sempre que abre
        etapa1.style.display = "";
        etapa2.style.display = "none";
        erro.style.display = "none";
        botaoEnviar.disabled = false;
        botaoEnviar.textContent = "Enviar link de recuperação";

        // Aproveita o e-mail já digitado no login, se houver
        var emailLogin = document.querySelector('.auth-card input[name="email"]');
        campoEmail.value = emailLogin ? emailLogin.value : "";

        modal.classList.add("active");
        campoEmail.focus();
    }

    function fechar(evento) {
        if (evento) evento.preventDefault();
        clearTimeout(temporizador);
        modal.classList.remove("active");
    }

    document.getElementById("abrirEsqueciSenha").addEventListener("click", abrir);
    document.getElementById("fecharEsqueciSenha").addEventListener("click", fechar);

    document.addEventListener("keydown", function (evento) {
        if (evento.key === "Escape" && modal.classList.contains("active")) {
            fechar();
        }
    });

    form.addEventListener("submit", function (evento) {
        evento.preventDefault();

        var email = campoEmail.value.trim();
        var valido = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

        if (!valido) {
            erro.style.display = "";
            campoEmail.focus();
            return;
        }

        erro.style.display = "none";
        botaoEnviar.disabled = true;
        botaoEnviar.textContent = "Enviando...";

        // Simula o tempo de resposta de um envio real
        temporizador = setTimeout(function () {
            emailEnviado.textContent = email;
            etapa1.style.display = "none";
            etapa2.style.display = "";
        }, 1100);
    });
});
