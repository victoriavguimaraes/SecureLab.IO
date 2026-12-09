# SecureLab.IO

> Um espaço de curadoria educativa para quem quer entender cibersegurança.

Existe muita coisa boa sobre segurança da informação na internet, mas ela está espalhada: um vídeo aqui, uma documentação ali, uma ferramenta que ninguém explica para que serve. O **SecureLab.IO** nasceu para juntar isso num lugar só. Cada ferramenta tem uma descrição em português, um vídeo, um nível de dificuldade, uma categoria e o link da documentação oficial — tudo escolhido e organizado por nós, e não despejado de qualquer jeito.

É o nosso Trabalho de Graduação do curso de **Análise e Desenvolvimento de Sistemas da FATEC Araçatuba (2026)**.

> **Nota:** Este projeto é um protótipo (v1.0) feito para apresentar à banca. Ele funciona, mas foi pensado como ponto de partida, e não como produto final. Veja o que vem depois mais abaixo.

---

## Uma ideia que guiou tudo

A frase que escolhemos para a página inicial resume bem:
> *"Aprenda para proteger, não para expor."*

Para saber se defender, é preciso entender como se ataca. Por isso o site fala de ferramentas ofensivas, mas sempre em ambiente controlado e com autorização. A página inicial traz um **código de ética** que pede para obter autorização antes de testar, respeitar a privacidade de terceiros e reportar falhas de forma responsável.

---

## O que tem no site

### Para quem só quer aprender
Depois de criar uma conta (ou entrar com o Google), a pessoa chega ao catálogo de ferramentas. Dá para buscar por nome, filtrar por categoria e por nível (**Básico**, **Intermediário** ou **Avançado**). Na página de cada ferramenta ficam:

- A explicação do que ela faz e em que contexto é usada;
- O vídeo, com um **modo cinema** para assistir em tela grande;
- Uma dica do que vale saber antes, de acordo com o nível;
- O link da documentação oficial;
- Sugestões de outras ferramentas relacionadas.

O catálogo hoje reúne ferramentas como **Nmap**, **Wireshark**, **John the Ripper**, **Hashcat**, **Crunch**, **Sherlock** e a suíte **Aircrack-ng**, organizadas em seis categorias: *Reconhecimento*, *Senhas*, *Redes*, *Aplicações Web*, *Criptografia* e *Uso Ético*.

Cada pessoa também tem a sua **página de conta**, para editar os dados, trocar a foto e desativar o próprio perfil.

### Para quem cuida do catálogo
O **painel administrativo** é onde a curadoria acontece: cadastrar, editar, ativar e inativar ferramentas e categorias, gerenciar administradores e consultar os usuários (essa lista é só de leitura, com a opção de reativar contas desativadas). Todas as telas têm um botão **Visualizar** que mostra os dados sem risco de alterar nada.

---

## Detalhes da interface

- **Terminal interativo:** Um terminal fictício na página inicial que digita comandos sozinho.
- **Acessibilidade:** Botão de alto contraste em todas as telas, que lembra a escolha da pessoa.
- **Rolagem suave:** Escrita à mão (`scroll-suave.js`), porque o `scroll-behavior` do CSS não funciona em computadores com animações reduzidas no Windows.

---

## A demonstração prática

Na apresentação do projeto, fizemos uma demonstração ao vivo de um **ataque de força bruta por máscara** contra um roteador, em ambiente controlado e autorizado. O alvo era uma rede com senha numérica de 8 dígitos, e o ataque a descobriu.

O objetivo era mostrar, na prática, por que uma senha curta e só com números é frágil, mesmo que pareça "segura" para quem a criou. A mesma lógica aparece no catálogo, que explica as ferramentas usadas nesse tipo de teste e o motivo de cada uma existir.

> **Aviso legal:** Tudo foi feito em equipamento e rede de teste, apenas para fins educacionais. Testar a senha de uma rede que não é sua é crime. O projeto existe para mostrar o lado de quem se protege.

---

## Como foi feito

- **Linguagem e servidor:** PHP
- **Banco de dados:** MySQL (4 tabelas: `usuarios`, `administradores`, `ferramentas` e `categorias`)
- **Ambiente:** XAMPP (roda em `localhost`)
- **Interface:** HTML, CSS e JavaScript próprios, sem framework
- **Login social:** Google Sign-In

---

## Cuidados com a segurança

Como o tema é segurança, não deixamos isso de lado no próprio site:

- **Senhas:** Guardadas com `password_hash`, nunca em texto puro.
- **Banco de dados:** Consultas feitas com *prepared statements* (`PDO`).
- **Sessões:** Cookies configurados com `HttpOnly`, `SameSite` e `Secure` (quando há HTTPS).
- **Controle de acesso:** Telas do painel e da área do usuário protegidas por verificação de sessão (`seguranca/`).
- **Login com Google:** Token validado no servidor junto ao Google (verificação de emissor, público e e-mail confirmado), além de proteção contra CSRF.
- **Upload de arquivos:** Validação do tipo real (MIME) da foto de perfil, limite de 2 MB e arquivo `.htaccess` na pasta de uploads impedindo a execução de scripts.

---

## Organização das pastas

```text
securelab/
├── index.php         # página inicial pública
├── login.php
├── cadastro.php
├── painel/           # área administrativa
├── area-usuario/     # catálogo, página da ferramenta e conta
├── acoes/            # login com Google e saída do sistema
├── configuracao/     # conexão com o banco, sessão e Google
├── seguranca/        # verificação de acesso
├── partes/           # cabeçalhos, rodapé e acessibilidade
├── publico/          # CSS, JavaScript, imagens e uploads
└── outros/           # script do banco de dados
```

---

## Como rodar na sua máquina

1. Instale o **XAMPP** e inicie os serviços **Apache** e **MySQL**.
2. Copie a pasta `securelab` para dentro do diretório `htdocs`.
3. No **phpMyAdmin** (`http://localhost/phpmyadmin`), crie um banco chamado `securelab` e importe o arquivo `outros/securelab.sql`.
4. Abra `http://localhost/securelab/` no navegador.

> **Configuração do banco:** A conexão usa o padrão do XAMPP (usuário `root`, sem senha). Se o seu MySQL for diferente, ajuste em `configuracao/conexao.php`.

> **Login com Google:** Depende de um *Client ID* liberado para `localhost`. Quem clonar o projeto precisa inserir o próprio *Client ID* em `configuracao/google.php`. O cadastro e o login tradicional funcionam normalmente sem isso.

### Acesso administrativo padrão
- **E-mail:** `victoria@outlook.com`
- **Senha:** `123456`

---

## O que vem depois

Hoje o **SecureLab.IO** é um catálogo: o conteúdo vai da nossa curadoria para quem aprende, num sentido só. Nas próximas versões, queremos transformar isso numa via de mão dupla e fazer do site uma espécie de **fórum educativo**, onde quem estuda também participa, troca conhecimento e ganha mais autonomia dentro da plataforma.

O que já está planejado:

- **Mais funcionalidades para os usuários:** Permitir que contribuam, discutam e compartilhem o que aprenderam, sempre dentro do propósito educativo do site.
- **Recuperação de senha:** Implementar o envio real de e-mail e atualização no banco para a tela *"Esqueci minha senha"*.
- **Expansão de conteúdo:** Preencher as categorias *Aplicações Web*, *Criptografia* e *Uso Ético* com as primeiras ferramentas.

---

## Quem fez

- **Desenvolvedores:** Davi Nogueira e Victória Guimarães
- **Orientação:** Prof. Me. Ronnie Marcos Rillo
- **Instituição:** FATEC Araçatuba — Análise e Desenvolvimento de Sistemas (2026)
