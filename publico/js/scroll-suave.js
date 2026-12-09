/**
 * Rolagem suave para os links internos da página (menu "Categorias /
 * Catálogo / Sobre" e o botão "Explorar ferramentas").
 *
 * Não uso o CSS scroll-behavior:smooth para isso porque o Chrome/Edge no
 * Windows ignora essa propriedade (rola instantâneo, sem suavizar) quando
 * o sistema está configurado com "menos movimento" — o que acontece, por
 * exemplo, com o modo de economia de energia ligado, mesmo sem o usuário
 * ter pedido isso por acessibilidade. Animando a rolagem manualmente aqui,
 * o efeito funciona sempre, em qualquer configuração de sistema.
 */
document.addEventListener("DOMContentLoaded", function () {
    const DURACAO_MS = 650;
    const COMPENSAR_HEADER_FIXO = 96; // px, mesma medida do scroll-margin-top do CSS

    const links = document.querySelectorAll('a[href^="#"]:not([href="#"])');

    if (!links.length) {
        return;
    }

    links.forEach(function (link) {
        link.addEventListener("click", function (evento) {
            const destinoId = link.getAttribute("href").slice(1);

            // Fecha o menu mobile (se estiver aberto) ANTES de rolar. O menu
            // suspenso usa um desfoque (backdrop-filter) que é pesado para o
            // celular recalcular quadro a quadro; deixando ele aberto durante
            // a rolagem, o aparelho tinha que animar duas coisas pesadas ao
            // mesmo tempo, e a rolagem parecia atrasada/travada no começo.
            const menuCheckbox = document.getElementById("menu-publico");
            if (menuCheckbox && menuCheckbox.checked) {
                menuCheckbox.checked = false;
            }

            // Caso especial do logo: volta ao topo de verdade (Y=0), sem
            // descontar o offset do header — aqui o objetivo é chegar ao
            // início da página mesmo, não "logo abaixo do menu".
            if (destinoId === "topo") {
                evento.preventDefault();

                animarRolagem(window.pageYOffset, 0, DURACAO_MS, function () {
                    if (history.pushState) {
                        history.pushState(null, "", window.location.pathname + window.location.search);
                    }
                });

                return;
            }

            const destino = document.getElementById(destinoId);

            if (!destino) {
                return; // deixa o navegador tratar normalmente
            }

            evento.preventDefault();

            const posicaoAtual = window.pageYOffset;
            const posicaoDestino =
                destino.getBoundingClientRect().top + posicaoAtual - COMPENSAR_HEADER_FIXO;

            animarRolagem(posicaoAtual, posicaoDestino, DURACAO_MS, function () {
                // Atualiza a URL com a âncora ao final, sem saltar a página
                // (history.pushState não move o scroll sozinho).
                if (history.pushState) {
                    history.pushState(null, "", "#" + destinoId);
                } else {
                    window.location.hash = destinoId;
                }
            });
        });
    });

    function facilitarEntradaSaida(t) {
        // easeInOutQuad
        return t < 0.5 ? 2 * t * t : 1 - Math.pow(-2 * t + 2, 2) / 2;
    }

    function animarRolagem(inicio, fim, duracao, aoTerminar) {
        const distancia = fim - inicio;
        const tempoInicial = performance.now();

        function passo(agora) {
            const decorrido = agora - tempoInicial;
            const progresso = Math.min(decorrido / duracao, 1);
            const suavizado = facilitarEntradaSaida(progresso);

            window.scrollTo(0, inicio + distancia * suavizado);

            if (progresso < 1) {
                requestAnimationFrame(passo);
            } else if (aoTerminar) {
                aoTerminar();
            }
        }

        requestAnimationFrame(passo);
    }
});
