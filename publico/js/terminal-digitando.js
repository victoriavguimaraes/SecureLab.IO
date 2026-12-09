/**
 * Efeito de "digitação" para as caixas de terminal (hero, manifesto e
 * telas de autenticação). O texto é revelado caractere a caractere, como
 * se estivesse sendo digitado ao vivo. Ao terminar um comando, a tela
 * simula o comportamento real de um terminal: um "Enter" que limpa a
 * tela (como o comando `clear`) e já começa o próximo comando do zero.
 * Roda em loop para sempre e alterna entre diferentes comandos (via
 * atributo data-scripts).
 *
 * DETALHE DE PERFORMANCE: cada "passo" da digitação só ADICIONA o
 * pedaço novo de HTML ao final do elemento (insertAdjacentHTML), em vez
 * de reescrever o texto inteiro já digitado a cada caractere. Isso evita
 * que o custo cresça conforme o texto fica maior, o que em máquinas mais
 * lentas (ou celular) podia deixar a página pesada e atrapalhar outras
 * animações, como a rolagem suave. Também usa requestAnimationFrame em
 * vez de setTimeout encadeado, para ficar sincronizado com o ritmo real
 * de renderização do navegador em vez de acumular atraso sob carga.
 *
 * A altura de cada caixa é travada (medindo o maior dos comandos daquele
 * terminal) antes de começar a animar, para o card nunca "crescer" ou
 * "encolher" durante a digitação.
 */
document.addEventListener("DOMContentLoaded", function () {
    const alvos = document.querySelectorAll(".hero-terminal pre, .terminal-box pre, .auth-terminal pre");

    if (!alvos.length) {
        return;
    }

    const VELOCIDADE_BASE = 26;        // ms médios por caractere
    const VARIACAO_VELOCIDADE = 22;    // variação para cima/baixo (digitação humana não é constante)
    const CHANCE_PAUSA_LONGA = 0.06;   // chance de uma "pausa pensando" no meio da digitação
    const PAUSA_LONGA_MIN = 120;       // ms
    const PAUSA_LONGA_MAX = 320;       // ms
    const PAUSA_COM_TEXTO_COMPLETO = 3200; // ms parado mostrando o resultado do comando
    const PAUSA_TELA_LIMPA = 350;          // ms com a tela já limpa antes do próximo comando

    alvos.forEach(function (pre, indice) {
        let scripts = [pre.innerHTML.trim()];

        if (pre.dataset.scripts) {
            try {
                const lista = JSON.parse(pre.dataset.scripts);
                if (Array.isArray(lista) && lista.length > 0) {
                    scripts = lista;
                }
            } catch (erro) {
                scripts = [pre.innerHTML.trim()];
            }
        }

        travarAltura(pre, scripts);

        pre.innerHTML = "";
        pre.classList.add("terminal-digitando");

        setTimeout(function () {
            iniciarCiclo(pre, scripts, 0);
        }, indice * 400);
    });

    function travarAltura(pre, scripts) {
        const conteudoOriginal = pre.innerHTML;

        function calcular() {
            let maior = 0;

            pre.style.height = "auto";

            scripts.forEach(function (html) {
                pre.innerHTML = html;
                maior = Math.max(maior, pre.scrollHeight);
            });

            pre.innerHTML = conteudoOriginal;
            pre.style.height = maior + "px";
            pre.style.overflow = "hidden";
        }

        calcular();
        // Em celulares, rolar a página dispara "resize" quando a barra de
        // endereço esconde/aparece. Sem esse controle, isso recalculava o
        // layout do terminal (com reflows forçados) bem no meio da
        // rolagem, competindo por processamento e travando a animação.
        let timeoutResize = null;
        window.addEventListener("resize", function () {
            clearTimeout(timeoutResize);
            timeoutResize = setTimeout(calcular, 200);
        });
    }

    function iniciarCiclo(pre, scripts, indiceScript) {
        const textoAtual = scripts[indiceScript];

        digitar(pre, textoAtual, function () {
            setTimeout(function () {
                pre.classList.remove("cursor-piscando");
                pre.innerHTML = "";

                const proximoIndice = (indiceScript + 1) % scripts.length;

                setTimeout(function () {
                    iniciarCiclo(pre, scripts, proximoIndice);
                }, PAUSA_TELA_LIMPA);
            }, PAUSA_COM_TEXTO_COMPLETO);
        });
    }

    /**
     * Revela "html" dentro de "el", um pedaço por vez, usando
     * requestAnimationFrame para decidir quando cada pedaço deve
     * aparecer (em vez de um setTimeout por caractere). Cada pedaço é
     * ANEXADO ao conteúdo já existente (insertAdjacentHTML), nunca
     * reescrevendo o que já foi digitado — o custo de cada passo não
     * cresce conforme o texto avança.
     */
    function digitar(el, html, aoTerminar) {
        let i = 0;
        let ultimoTempo = null;
        let proximoIntervalo = calcularIntervalo();

        el.classList.add("cursor-piscando");

        function calcularIntervalo() {
            const variacao = (Math.random() * 2 - 1) * VARIACAO_VELOCIDADE;
            let intervalo = Math.max(8, VELOCIDADE_BASE + variacao);

            if (Math.random() < CHANCE_PAUSA_LONGA) {
                intervalo += PAUSA_LONGA_MIN + Math.random() * (PAUSA_LONGA_MAX - PAUSA_LONGA_MIN);
            }

            return intervalo;
        }

        function proximoPedaco() {
            // Tags (<...>) entram de uma vez só — não faz sentido "digitar"
            // uma tag caractere por caractere.
            if (html[i] === "<") {
                const fechamento = html.indexOf(">", i);

                if (fechamento !== -1) {
                    const pedaco = html.slice(i, fechamento + 1);
                    i = fechamento + 1;
                    return pedaco;
                }
            }

            return html[i++];
        }

        function quadro(agora) {
            if (ultimoTempo === null) {
                ultimoTempo = agora;
            }

            // Se o navegador atrasou (aba em segundo plano, dispositivo
            // ocupado etc.), revela de uma vez os pedaços que já deveriam
            // ter aparecido, em vez de acumular um segundo passo por
            // segundo até "estourar" tudo de repente.
            while (agora - ultimoTempo >= proximoIntervalo && i < html.length) {
                el.insertAdjacentHTML("beforeend", proximoPedaco());
                ultimoTempo += proximoIntervalo;
                proximoIntervalo = calcularIntervalo();
            }

            if (i < html.length) {
                requestAnimationFrame(quadro);
            } else if (aoTerminar) {
                aoTerminar();
            }
        }

        requestAnimationFrame(quadro);
    }
});
