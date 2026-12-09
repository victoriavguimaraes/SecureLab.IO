<?php
require_once "configuracao/sessao.php";

$scriptsHero = [
    '<strong>root@securelab</strong>:~$ iniciar_plataforma

[01] carregando catálogo de ferramentas...
[02] verificando autenticação segura...
[03] preparando vídeos e conteúdos técnicos...
[04] ativando ambiente de estudo controlado...

<span class="ok">[OK]</span> Sistema pronto para aprendizado.

<strong>root@securelab</strong>:~$',

    '<strong>root@securelab</strong>:~$ escanear_rede --modo=estudo

[01] mapeando hosts ativos...
[02] identificando portas abertas...
[03] catalogando serviços conhecidos...
[04] gerando relatório educativo...

<span class="ok">[OK]</span> Nenhuma vulnerabilidade real explorada.

<strong>root@securelab</strong>:~$',

    '<strong>root@securelab</strong>:~$ auditar_senhas --hash=exemplo

[01] carregando dicionário de teste...
[02] testando padrões comuns...
[03] verificando tempo de quebra...
[04] registrando boas práticas...

<span class="ok">[OK]</span> Auditoria concluída em ambiente controlado.

<strong>root@securelab</strong>:~$',
];

$scriptsManifesto = [
    '<span>$</span> cat /etc/securelab/principios.txt

[01] Conhecimento ofensivo é pré-requisito para defesa.
[02] Ferramentas devem ser usadas em ambientes autorizados.
[03] Documentação clara > tutoriais sensacionalistas.
[04] Reprodutibilidade acima de espetáculo.

<span>[OK] Princípios carregados com sucesso.</span>

<span>$</span>',

    '<span>$</span> cat /etc/securelab/etica.txt

[01] Sempre obtenha autorização antes de testar.
[02] Respeite a privacidade dos dados de terceiros.
[03] Reporte falhas de forma responsável.
[04] Aprenda para proteger, não para expor.

<span>[OK] Código de ética carregado com sucesso.</span>

<span>$</span>',

    '<span>$</span> cat /etc/securelab/lgpd.txt

[01] Dados sensíveis exigem proteção reforçada.
[02] Criptografia é a base da confidencialidade.
[03] Consentimento não substitui segurança técnica.
[04] Cibersegurança é conformidade, não burocracia.

<span>[OK] Diretrizes da LGPD carregadas com sucesso.</span>

<span>$</span>',
];
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SecureLab</title>
    <link rel="icon" type="image/png" href="publico/img/logo.png">
    <link rel="stylesheet" href="publico/css/estilo.css?v=5">
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="public-page">

    <span id="topo"></span>

    <?php include 'partes/cabecalho-publico.php'; ?>

    <main>

        <section class="hero">
            <div class="hero-content">
                <span class="status-badge">
                    Plataforma acadêmica de cibersegurança
                </span>

                <h1>
                    Explore o universo da<br>
                    <span>segurança ofensiva</span>
                </h1>

                <p>
                    Uma plataforma web para reunir ferramentas de hacking ético, vídeos explicativos
                    e informações técnicas, com foco em estudo na proteção de dados.
                </p>

                <div class="hero-buttons">
                    <a href="#catalogo" class="btn-primary">Explorar ferramentas</a>
                    <a href="cadastro.php" class="btn-terminal">$ criar_conta</a>
                </div>
            </div>

            <div class="hero-terminal">
                <div class="terminal-bar">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>

                <pre data-scripts="<?= htmlspecialchars(json_encode($scriptsHero, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8') ?>"><strong>root@securelab</strong>:~$ iniciar_plataforma

[01] carregando catálogo de ferramentas...
[02] verificando autenticação segura...
[03] preparando vídeos e conteúdos técnicos...
[04] ativando ambiente de estudo controlado...

<span class="ok">[OK]</span> Sistema pronto para aprendizado.

<strong>root@securelab</strong>:~$</pre>
            </div>
        </section>

        <section class="section" id="categorias">
            <div class="section-title categories-title">
                <span class="section-code">// 01 / CATEGORIAS</span>
                <h2>Áreas de operação</h2>
                <p>Cada categoria reúne ferramentas e conteúdos alinhados a uma etapa do estudo em cibersegurança.</p>
            </div>

            <div class="category-grid">
                <div class="category-card">
                    <span>01 / RECON</span>
                    <h3>Reconhecimento</h3>
                    <p>Mapeamento de superfície de ataque e coleta de informações.</p>
                </div>

                <div class="category-card">
                    <span>02 / PASSWORD</span>
                    <h3>Senhas</h3>
                    <p>Auditoria de credenciais, hashes e testes de força de senha.</p>
                </div>

                <div class="category-card">
                    <span>03 / NETWORK</span>
                    <h3>Redes</h3>
                    <p>Análise de tráfego, portas, protocolos e serviços ativos.</p>
                </div>

                <div class="category-card">
                    <span>04 / WEB</span>
                    <h3>Aplicações Web</h3>
                    <p>Estudo de vulnerabilidades em sistemas e APIs HTTP/S.</p>
                </div>

                <div class="category-card">
                    <span>05 / CRYPTO</span>
                    <h3>Criptografia</h3>
                    <p>Análise de cifras, proteção de dados e segurança da informação.</p>
                </div>

                <div class="category-card">
                    <span>06 / ETHICS</span>
                    <h3>Uso Ético</h3>
                    <p>Práticas autorizadas, responsabilidade e limites legais.</p>
                </div>
            </div>
        </section>

        <section class="section" id="catalogo">
            <div class="section-title">
                <span class="section-code">// 02 / EM DESTAQUE</span>
                <h2>Arsenal disponível</h2>
                <a href="login.php">ver todas ›</a>
            </div>

            <div class="tools-grid">
                <div class="tool-card active">
                    <div class="tool-top">
                        <span class="number">#01</span>
                        <span class="stable">STABLE</span>
                    </div>

                    <h3>Nmap</h3>
                    <small>NETWORK MAPPER</small>

                    <p>
                        Scanner de portas e serviços utilizado em auditorias de rede.
                    </p>

                    <div class="tool-footer">
                        <span>v7.94</span>
                        <a href="login.php">detalhes ›</a>
                    </div>
                </div>

                <div class="tool-card">
                    <div class="tool-top">
                        <span class="number">#02</span>
                        <span class="stable">STABLE</span>
                    </div>

                    <h3>Wireshark</h3>
                    <small>PACKET ANALYZER</small>

                    <p>
                        Analisador de protocolos de rede com captura e inspeção de pacotes.
                    </p>

                    <div class="tool-footer">
                        <span>v4.2.0</span>
                        <a href="login.php">detalhes ›</a>
                    </div>
                </div>

                <div class="tool-card">
                    <div class="tool-top">
                        <span class="number">#03</span>
                        <span class="stable">STABLE</span>
                    </div>

                    <h3>John the Ripper</h3>
                    <small>PASSWORD AUDIT</small>

                    <p>
                        Ferramenta para auditoria de senhas em ambientes controlados.
                    </p>

                    <div class="tool-footer">
                        <span>v1.9</span>
                        <a href="login.php">detalhes ›</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="section manifesto" id="sobre">
            <div>
                <span class="section-code">// 03 / MANIFESTO</span>

                <h2>
                    Educação técnica sobre o que move a defesa moderna
                </h2>

                <p>
                    A plataforma centraliza ferramentas, vídeos e conteúdos para auxiliar estudantes e entusiastas
                    na compreensão de práticas de segurança digital de forma ética, organizada e responsável.
                </p>
            </div>

            <div class="terminal-box">
                <div class="terminal-head">
                    <strong>manifesto.sh</strong>
                    <span>root@securelab:~#</span>
                </div>

                <pre data-scripts="<?= htmlspecialchars(json_encode($scriptsManifesto, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8') ?>"><span>$</span> cat /etc/securelab/principios.txt

[01] Conhecimento ofensivo é pré-requisito para defesa.
[02] Ferramentas devem ser usadas em ambientes autorizados.
[03] Documentação clara > tutoriais sensacionalistas.
[04] Reprodutibilidade acima de espetáculo.

<span>[OK] Princípios carregados com sucesso.</span>

<span>$</span></pre>
            </div>
        </section>

    </main>

    <?php include 'partes/rodape.php'; ?>

    <script src="publico/js/terminal-digitando.js?v=5"></script>
    <script src="publico/js/scroll-suave.js?v=5"></script>

    <?php include './partes/acessibilidade.php'; ?>

</body>

</html>