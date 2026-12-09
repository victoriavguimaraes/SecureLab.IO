-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 09/12/2026 às 02:26
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `securelab`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `administradores`
--

CREATE TABLE `administradores` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `status` enum('ativo','inativo') DEFAULT 'ativo',
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `administradores`
--

INSERT INTO `administradores` (`id`, `nome`, `email`, `senha`, `status`, `criado_em`) VALUES
(2, 'Victória', 'victoria@outlook.com', '$2y$10$5Ff/gAD6CXH38hpirTIoDuyUlBpXYJM74Yfs2771xyB2BJu/P/tTm', 'ativo', '2026-05-14 20:02:33'),
(4, 'Star', 'star@gmail.com', '$2y$10$khywpWw/ctRgfrwSDPaEq.OFG0D1LS7zf/RnOdIhUqbJlh28U8fr6', 'ativo', '2026-11-18 12:28:27');

-- --------------------------------------------------------

--
-- Estrutura para tabela `categorias`
--

CREATE TABLE `categorias` (
  `id` int(11) NOT NULL,
  `nome` varchar(80) NOT NULL,
  `status` enum('ativo','inativo') DEFAULT 'ativo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `categorias`
--

INSERT INTO `categorias` (`id`, `nome`, `status`) VALUES
(1, 'Reconhecimento', 'ativo'),
(2, 'Senhas', 'ativo'),
(3, 'Redes', 'ativo'),
(4, 'Aplicações Web', 'ativo'),
(5, 'Criptografia', 'ativo'),
(6, 'Uso Ético', 'ativo');

-- --------------------------------------------------------

--
-- Estrutura para tabela `ferramentas`
--

CREATE TABLE `ferramentas` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `descricao` text NOT NULL,
  `nivel` enum('Básico','Intermediário','Avançado') DEFAULT 'Básico',
  `video_url` varchar(255) NOT NULL,
  `link_oficial` varchar(255) DEFAULT NULL,
  `status` enum('ativo','inativo') DEFAULT 'ativo',
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  `categoria_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `ferramentas`
--

INSERT INTO `ferramentas` (`id`, `nome`, `descricao`, `nivel`, `video_url`, `link_oficial`, `status`, `criado_em`, `categoria_id`) VALUES
(1, 'John the Ripper', 'Ferramenta popular de código aberto (open-source) para auditoria de segurança e quebra de senhas (password cracking), projetada para ajudar administradores de sistemas a identificar senhas fracas. Ela funciona com várias criptografias de hash e é amplamente utilizada em Linux, Windows e macOS para testes de penetração.', 'Básico', 'https://www.youtube.com/embed/5DvC2YXJOMc?si=p5eo-QqexWpOcwLl', '', 'ativo', '2026-05-14 00:25:33', 2),
(2, 'Nmap', 'O Network Mapper, ou Nmap , evoluiu desde seu lançamento como um scanner de portas em 1997 para se tornar uma ferramenta onipresente que não apenas relata o status das portas, tenta adivinhar sistemas operacionais e mapeia topologias de rede, mas também detecta vulnerabilidades e realiza testes de força bruta para verificação de senhas.', 'Básico', 'https://youtube.com/embed/usZAILXdOPc', 'https://nmap.org/book/', 'ativo', '2026-05-19 21:12:39', 3),
(4, 'Hashcat', 'O Hashcat é o utilitário open-source de recuperação e quebra de hashes de senhas mais rápido e avançado do mundo, amplamente utilizado por profissionais de segurança da informação, analistas forenses e administradores de sistemas. O seu grande diferencial reside na capacidade de processamento paralelo e alto desempenho por meio do suporte à aceleração por hardware via GPU (usando CUDA e OpenCL), CPUs e FPGAs, permitindo atingir bilhões de comparações de hashes por segundo.\r\n\r\nA ferramenta destaca-se por sua extrema versatilidade, oferecendo compatibilidade com mais de 300 algoritmos e formatos de arquivos (como MD5, SHA-256, NTLM, WPA/WPA2/WPA3, ZIP, RAR e PDF) e múltiplos modos de ataque, incluindo dicionário, força bruta por máscara e regras de mutação em tempo real. No contexto corporativo e prático, é indispensável para realizar auditorias de segurança, testes de intrusão (pentests), validação da robustez de políticas de senhas no Active Directory e recuperação autorizada de arquivos protegidos.', 'Avançado', 'https://youtube.com/embed/j_dnNuZtdyw', 'https://hashcat.net/wiki/', 'ativo', '2026-11-11 20:14:11', 2),
(5, 'Wireshark', 'O Wireshark é o analisador de protocolos de rede mais popular e utilizado no mundo. Ele permite capturar e inspecionar o tráfego que passa por uma rede em tempo real, exibindo os dados em um nível de detalhe extremamente profundo (análise de pacotes / packet sniffing).\r\n\r\nCom o Wireshark, é possível \"enxergar\" o conteúdo dos pacotes, diagnosticar problemas de conectividade, identificar gargalos de desempenho, analisar comportamentos maliciosos e examinar a estrutura interna de centenas de protocolos de comunicação (como HTTP, DNS, TCP, UDP, IP e ICMP).', 'Intermediário', 'https://youtube.com/embed/pp__V4Og1uQ?si=oNR3epR0lGmitIO7', '', 'ativo', '2026-11-11 20:14:48', 3),
(6, 'Airmon-ng', 'O Airmon-ng é um script da suíte de ferramentas Aircrack-ng utilizado em auditorias de segurança de redes sem fios (Wi-Fi). A sua principal função é gerir e configurar placas de rede sem fios, permitindo ativar e desativar o Modo Monitor (também conhecido como RFMON ou Radio Frequency Monitor).\r\n\r\nAo colocar uma placa Wi-Fi em modo monitor, a ferramenta faz com que a placa intercepte e capture todo o tráfego de pacotes no ar que passa num determinado canal, mesmo que os pacotes não sejam destinados ao seu próprio endereço MAC. Além disso, o Airmon-ng é fundamental para identificar e encerrar processos em segundo plano no sistema operacional (como o NetworkManager ou wpa_supplicant) que possam interferir na captura e na injeção de pacotes durante auditorias.', 'Intermediário', 'https://youtube.com/embed/XXpvVy0e5kc?si=NK062YoTM7OmRfnz', '', 'ativo', '2026-11-11 20:15:12', 3),
(8, 'Sherlock', 'O Sherlock é uma ferramenta open-source desenvolvida em Python focada em automação de inteligência de fontes abertas (OSINT). Seu objetivo principal é realizar varreduras rápidas para verificar a existência de um determinado nome de usuário em centenas de plataformas e redes sociais simultaneamente. Por meio de requisições HTTP assíncronas, ele checa as respostas dos servidores para mapear em quais serviços aquele perfil possui registro ativo, gerando relatórios organizados em formato de texto.\r\n\r\nNo contexto acadêmico e de segurança ofensiva ética, a ferramenta é amplamente aplicada na fase inicial de reconhecimento (reconnaissance), permitindo avaliar a pegada digital (digital footprint) de alvos autorizados ou realizar auditorias de privacidade pessoal. A simplicidade de execução via linha de comando e a capacidade de integração com scripts de automação fazem do Sherlock um padrão prático para estudo de coleta de informações públicas, análise de exposição de dados e prevenção contra técnicas de engenharia social.', 'Básico', 'https://www.youtube.com/embed/BIKf59XlC4Y?si=-Z-P5X49_BYIoyjp', '', 'ativo', '2026-11-11 20:19:07', 1),
(9, 'Airodump-ng', 'O airodump-ng é uma ferramenta essencial que faz parte da suíte Aircrack-ng, projetada para a captura de pacotes 802.11 em tempo real e análise de redes sem fio (Wi-Fi). Ao colocar a interface de rede em modo monitor, a ferramenta varre os canais de rádio para identificar pontos de acesso (BSSIDs), nomes de redes (SSIDs), canais de operação, tipos de criptografia (como WPA2, WPA3 ou WEP) e os dispositivos clientes (STAs) associados a cada rede.\r\n\r\nEm ambientes de teste e estudo de segurança, o airodump-ng é utilizado principalmente na fase de mapeamento de tráfego sem fio e para a captura do aperto de mão (handshake WPA/WPA2), que é a troca de chaves ocorrida quando um dispositivo se conecta à rede. Além disso, a ferramenta permite salvar todos os dados capturados em arquivos no formato .cap para posterior análise de pacotes ou auditorias de força da chave de segurança em ambientes', 'Intermediário', 'https://youtube.com/embed/fZFavTnqmQE?si=vnxf-Ip8FOELOG8_', '', 'ativo', '2026-11-11 20:23:29', 3),
(10, 'Airocrack-ng', 'O aircrack-ng é uma das ferramentas mais conhecidas da suíte Aircrack-ng, desenvolvida especificamente para a recuperação e auditoria de chaves de segurança em redes sem fio (Wi-Fi). Ele atua analisando pacotes de dados previamente capturados (como os arquivos .cap gerados pelo airodump-ng) para quebrar senhas dos protocolos WEP, WPA e WPA2-PSK por meio de ataques de dicionário ou força bruta baseada em padrões.\r\n\r\nEm cenários acadêmicos e testes de penetração autorizados, a ferramenta é amplamente utilizada para demonstrar a fragilidade de senhas fracas e a obsolescência de algoritmos de criptografia antigos. Ao processar o aperto de mão (handshake) capturado durante a autenticação de um cliente, o aircrack-ng testa milhares de combinações por segundo contra os hashes de verificação para avaliar a resistência da rede contra acessos não autorizados.', 'Intermediário', 'https://youtube.com/embed/KCpoIOw1voE?si=_HGQYoDmXV23WOcS', '', 'ativo', '2026-11-11 20:24:00', 2),
(11, 'RockYou', 'O RockYou (especificamente o arquivo rockyou.txt) é uma das listas de palavras (wordlists) para ataques de dicionário mais famosas e utilizadas no mundo da cibersegurança. Ela teve origem em um vazamento massivo de dados ocorrido em 2009 na empresa RockYou, resultando na exposição de mais de 32 milhões de senhas em texto puro. Por conter senhas reais utilizadas por usuários do mundo todo, tornou-se o padrão da indústria para testes de auditoria de credenciais.\r\n\r\nEm ambientes educacionais e auditorias de segurança autorizadas, a wordlist é amplamente empregada em conjunto com ferramentas de quebra de hash (como John the Ripper e Hashcat) para demonstrar a vulnerabilidade de senhas fracas ou previsíveis. Ela serve como base essencial para conscientização sobre criação de senhas fortes e para testar a resistência de sistemas de autenticação contra ataques de força bruta baseados em dicionário.', 'Básico', 'https://youtube.com/embed/z78nIxcFEhY?si=Lpazp2W9sG5gEYWw', '', 'ativo', '2026-11-11 20:24:37', 2),
(12, 'Crunch', 'O Crunch é uma ferramenta de linha de comandos desenvolvida para a geração automatizada de listas de palavras (wordlists) personalizadas. Ao contrário de dicionários estáticos pré-existentes, o Crunch cria combinações de caracteres em tempo real com base em regras especificadas pelo utilizador, tais como o comprimento mínimo e máximo da palavra, os conjuntos de caracteres permitidos (letras, números, símbolos) e padrões de estrutura específicos.\r\n\r\nEm contextos académicos e testes de segurança autorizados, o Crunch é amplamente utilizado na fase de preparação para auditorias de palavras-passe. A sua capacidade de gerar combinações altamente direcionadas — ou de direcionar a sua saída diretamente via pipe (|) para ferramentas de auditoria sem a necessidade de guardar ficheiros gigantescos em disco — torna-o essencial para testar a resistência de mecanismos de autenticação contra padrões', 'Intermediário', 'https://youtube.com/embed/4rHGyLY_TqA?si=y71R0sUt0lBmFIpm', '', 'ativo', '2026-11-11 20:25:07', 2),
(13, 'Reaver/WPS', 'O Reaver é uma ferramenta de linha de comandos desenvolvida para realizar ataques de força bruta contra o protocolo WPS (Wi-Fi Protected Setup) de routers sem fio. O protocolo WPS foi criado para facilitar a ligação de novos dispositivos à rede através de um PIN numérico de 8 dígitos. No entanto, o Reaver explora uma falha no design deste protocolo, testando sequências de PINs para recuperar a chave WPA/WPA2-PSK original da rede em poucas horas, independentemente da complexidade da palavra-passe definida pelo utilizador.\r\n\r\nEm ambientes de estudo e testes de penetração autorizados, a ferramenta é amplamente utilizada para demonstrar a fragilidade do mecanismo PIN do WPS e a importância de desativar esta funcionalidade nos encaminhadores domésticos e empresariais. Através de um processo iterativo que analisa as respostas do ponto de acesso a cada tentativa de PIN, o Reaver permite entender na prática o funcionamento dos pacotes EAP-WPS e a importância da implementação de bloqueios por limite de tentativas (WPS lockout).', 'Intermediário', 'https://youtube.com/embed/1_uIY7PVth4?si=avNnvCjLm-p9YKZ0', '', 'ativo', '2026-11-11 20:25:42', 3),
(14, 'Pixie Dust', 'O Pixie Dust (ou Pixie Dust Attack) é uma técnica avançada de exploração direcionada ao protocolo WPS (Wi-Fi Protected Setup) em redes sem fio. Diferente dos ataques de força bruta tradicionais contra o WPS (como o executado pelo Reaver, que testa milhões de combinações online), o Pixie Dust explora falhas na geração de números pseudoaleatórios (PRNG) e na implementação de criptografia de determinados fabricantes de roteadores. Ele permite capturar os hashes da negociação WPS em uma única tentativa e quebrá-los offline, descobrindo o PIN WPS e a senha da rede em questão de segundos.\r\n\r\nEm ambientes educacionais e testes de penetração autorizados, a ferramenta (como o pixiewps) é amplamente estudada para demonstrar a extrema vulnerabilidade de roteadores que utilizam sementes de aleatoriedade fracas na troca de mensagens EAP-WPS. Essa abordagem offline elimina a necessidade de enviar milhares de requisições ao ponto de acesso, evitando o bloqueio por limite de tentativas (WPS lockout) e tornando a auditoria de segurança muito mais rápida e discreta.', 'Avançado', 'https://youtube.com/embed/CcGOPk3fueY?si=Mo77c6iAK4wXFVRD', '', 'ativo', '2026-11-11 20:26:14', 3),
(15, 'Osint', 'O OSINT (Open Source Intelligence, ou Inteligência de Fontes Abertas) refere-se ao conjunto de metodologias, processos e ferramentas utilizados para recolher, analisar e correlacionar informações publicamente disponíveis na internet. Em vez de se focar num único programa, o OSINT abrange a recolha de dados de diversas origens públicas — como redes sociais, registos de domínios (WHOIS), motores de busca, metadados de ficheiros e bases de dados abertas — para transformar dados dispersos em inteligência acionável.\r\n\r\nEm ambientes académicos e auditorias de cibersegurança, o OSINT é a espinha dorsal da fase de reconhecimento (reconnaissance). Ele permite avaliar a pegada digital (digital footprint) de empresas e indivíduos, identificar a exposição indevida de dados sensíveis ou infraestruturas críticas e antecipar potenciais vetores de ataque de engenharia social (como phishing), permitindo reforçar as defesas antes que as vulnerabilidades sejam exploradas por terceiros.', 'Intermediário', 'https://youtube.com/embed/ALjO6t5Xvu4', 'https://www.osinthandbook.com', 'ativo', '2026-11-11 22:58:07', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `google_id` varchar(255) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `senha` varchar(255) DEFAULT NULL,
  `status` enum('ativo','inativo') DEFAULT 'ativo',
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `google_id`, `foto`, `senha`, `status`, `criado_em`) VALUES
(8, 'Davi Nogueira', 'davi@gmail.com', NULL, 'publico/uploads/avatars/usuario-8-6b1051ce137ef.jpeg', '$2y$10$tbEF8tqPbBJ72c5uRlGmBuz6W/vOUlTBc07z5wzQKnGF0B/P03CT.', 'ativo', '2026-11-11 20:27:38'),
(10, 'Victória Guimarães', 'victoria@hotmail.com', NULL, 'publico/uploads/avatars/usuario-10-6b0f2b581df88.jpeg', '$2y$10$2NHT0x7am3svN72X06o6UebTDsq0a4oqL56Ogo9Jpo10xk2evBlty', 'ativo', '2026-12-01 20:16:52');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `administradores`
--
ALTER TABLE `administradores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`) USING BTREE;

--
-- Índices de tabela `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nome` (`nome`);

--
-- Índices de tabela `ferramentas`
--
ALTER TABLE `ferramentas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_ferramentas_categoria` (`categoria_id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`) USING BTREE,
  ADD UNIQUE KEY `google_id` (`google_id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `administradores`
--
ALTER TABLE `administradores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de tabela `ferramentas`
--
ALTER TABLE `ferramentas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `ferramentas`
--
ALTER TABLE `ferramentas`
  ADD CONSTRAINT `fk_ferramentas_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
