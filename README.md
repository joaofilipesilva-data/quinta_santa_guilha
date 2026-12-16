# Quinta de Santa Guilha

Website de turismo rural da Quinta de Santa Guilha, em Gouveia (Serra da Estrela), com pedidos de reserva guardados numa base de dados e uma área de administração.

Projeto da unidade curricular **Desenvolvimento para a Web**, da Licenciatura em Ciência de Dados para a Gestão (Coimbra Business School | ISCAC), ano letivo 2026/2027.

## Grupo

- André Filipe Souza Kingwell a2024134754
- João Filipe Loureiro da Silva a2024134076

## O projeto

A Quinta de Santa Guilha é uma casa tradicional de granito com cinco hectares de olival, vinha, pomar e nogueiral, na encosta da Serra da Estrela.

O website serve para dar a conhecer a quinta: mostrar a casa, a região e as atividades de cada época do ano. Os visitantes podem pedir uma reserva diretamente, sem depender de plataformas como o Booking ou o Airbnb, e quem reserva pode inscrever-se nas atividades. Os pedidos ficam guardados numa base de dados e são geridos numa área de administração.

## Estrutura do website

O website tem nove páginas públicas e uma área de administração. Seis páginas estão no menu principal, ao lado do botão Reservar; Sobre nós e Perguntas frequentes ficam dentro do item Informações. A área de administração abre pela ligação "Área reservada", no fundo de todas as páginas.

```
Menu: Início | A Casa | A Quinta | O ano na quinta | Região | Galeria | Informações | Reservar

Início                       apresentação da quinta, vídeo de drone e slideshow
├── A Casa                   espaços, comodidades e fotografias da casa
├── A Quinta                 olival, vinha, pomar e nogueiral, com vídeo de drone
├── O ano na quinta          gráfico dos meses, atividades por época e pacotes extra
├── Região                   lugares a visitar e tempos de viagem
├── Galeria                  fotografias da casa, da quinta e da região
├── Informações
│   ├── Sobre nós            história da casa e da família Loureiro
│   └── Perguntas frequentes reservas, estadia, atividades e como chegar
└── Reservar                 pedido de reserva, atividades e contactos

Área reservada (admin)
├── Entrar                   login do administrador
├── Pedidos                  lista dos pedidos de reserva e mudança de estado
└── Atividades               lista, criar, editar, arquivar e reativar atividades da quinta
```

## Funcionalidades

### Básicas

- Nove páginas em português, com menu de navegação e o submenu Informações; no telemóvel e no tablet o menu ocupa o ecrã inteiro
- Design responsivo para telemóvel, tablet e computador
- Página inicial com vídeo de drone, slideshow de fotografias e destaques das outras páginas
- Páginas da casa, da quinta (com vídeo de drone), da região e Sobre nós
- Galeria em que cada fotografia abre em tamanho grande
- Perguntas frequentes organizadas por categorias
- Contactos e mapa
- Formulário de pedido de reserva, validado no servidor (PHP) e guardado numa base de dados SQLite
- Área de administração com login, onde se veem os pedidos guardados e se confirmam, recusam ou voltam a pôr pendentes

### Extras

- Página "O ano na quinta", com um gráfico das horas de luz e do trabalho de cada mês; ao escolher um mês, aparecem só as atividades desse mês
- Inscrição nas atividades e nos pacotes extra no próprio pedido de reserva: o formulário mostra só as atividades do mês escolhido, o calendário de cada atividade só deixa escolher dias da estadia e o servidor confirma que o dia fica dentro da estadia e num mês em que a atividade acontece
- Pacotes extra pagos à parte (Serra com neve, visita guiada à Serra da Estrela, prova de vinhos e visita à queijaria), com o número de pessoas de cada pacote
- Gestão das atividades da quinta no admin: criar, editar, arquivar e reativar; uma atividade arquivada deixa de aparecer no site, mas não se apaga, por isso os pedidos antigos continuam a mostrá-la; uma atividade criada no admin aparece logo em O ano na quinta e no formulário da página Reservar, porque as duas páginas leem as atividades da base de dados. Os pacotes extra não se gerem no admin: têm fotografias e dados dos parceiros e estão escritos à mão em O ano na quinta
- O admin não deixa confirmar um pedido cujas noites coincidam com as de outra reserva já confirmada, e filtra os pedidos por estado

## Esquemas

Os esquemas foram feitos no [draw.io](https://app.diagrams.net) com a biblioteca de formas Mockups. O ficheiro original está em [`docs/mockups/quinta_santa_guilha.drawio`](docs/mockups/quinta_santa_guilha.drawio) e tem quatro separadores: a página inicial e a página Reservar, cada uma em telemóvel e em computador. Na mesma pasta está a exportação em PNG de cada separador.

Para abrir o ficheiro: em app.diagrams.net, escolher Ficheiro, Abrir de, Dispositivo.

No telemóvel, a página inicial aparece em três ecrãs (o topo, a parte seguinte e o menu aberto) e a página Reservar em dois. As notas a laranja explicam o que fazem alguns elementos.

### Página inicial em telemóvel

![Página inicial em telemóvel](docs/mockups/inicio-mobile.png)

### Página inicial em computador

![Página inicial em computador](docs/mockups/inicio-desktop.png)

### Reservar em telemóvel

![Página Reservar em telemóvel](docs/mockups/reservar-mobile.png)

### Reservar em computador

![Página Reservar em computador](docs/mockups/reservar-desktop.png)

## Código

As páginas são feitas em HTML e CSS, com design responsivo para telemóvel, tablet e computador. O slideshow, o vídeo de A Quinta, o filtro por mês e o formulário de reserva usam quatro ficheiros pequenos de JavaScript. A página Reservar e a área de administração são feitas em PHP, com uma base de dados SQLite.

### Tecnologias

- **HTML5**: estrutura e conteúdo das páginas.
- **CSS3**: estilos, layout responsivo, menu do telemóvel e perguntas frequentes.
- **JavaScript**: slideshow, vídeo que só toca quando está visível, filtro por mês e formulário de reserva, sem bibliotecas externas. O site funciona com o JavaScript desligado.
- **PHP 8**: cabeçalho e rodapé partilhados por todas as páginas (`require` de `inc/`), página Reservar (validação e gravação do pedido) e área de administração.
- **SQLite**, através do PDO do PHP: base de dados num só ficheiro (`bd/quinta.sqlite`), sem servidor de base de dados.

### Requisitos

- PHP 8 com as extensões `pdo_sqlite` e `mbstring` (vêm com a instalação normal do PHP).
- Um navegador moderno.

Não é necessário instalar dependências, Node.js ou npm.

### Como correr o site

A base de dados já vem criada no projeto (`bd/quinta.sqlite`), com as atividades e 8 pedidos de exemplo. Basta arrancar o servidor do PHP no terminal, na pasta do site:

```bash
php -S localhost:8000
```

Depois abrir <http://localhost:8000> no navegador.

Para voltar à base de dados do início, por exemplo para apagar os pedidos de teste, corre-se `php bd/criar-bd.php`. O script apaga as tabelas e volta a pôr só os dados de exemplo: os pedidos feitos entretanto e as atividades criadas no admin perdem-se.

### Área de administração

Em <http://localhost:8000/admin/>, ou pela ligação "Área reservada" no fundo de todas as páginas. Dados de teste:

- Email: `admin@quintasantaguilha.pt`
- Palavra-passe: `quinta2026`

Não há tabela de administradores: o email e o hash da palavra-passe (`password_hash`) são constantes em `admin/config.php`.

### Base de dados

Três tabelas. A tabela `reserva_atividades` liga as outras duas: cada linha diz que um pedido escolheu uma atividade, num dia. Um pedido pode ter várias atividades e uma atividade pode estar em vários pedidos.

| Tabela | Colunas | Ligações |
|---|---|---|
| `atividades` | id, codigo (único), nome, meses ("9 10"), epoca, tipo (quinta ou pacote), descricao (pacotes), resumo, texto, levar | |
| `reservas` | id, nome, email, telefone, chegada, partida, hospedes, criancas, mensagem, estado (pendente, confirmada ou recusada) | |
| `reserva_atividades` | id, reserva_id, atividade_id, dia, pessoas (só nos pacotes) | reserva_id aponta para `reservas`; atividade_id aponta para `atividades` |

As regras dos dados estão na própria base: `NOT NULL`, `CHECK` (por exemplo, a partida depois da chegada e até 4 pessoas no total), `UNIQUE` e `FOREIGN KEY`. As atividades não se apagam: arquivam-se (coluna `arquivada_em`), para os pedidos antigos continuarem ligados a elas pela `FOREIGN KEY`.

A tabela `atividades` tem dois tipos: as atividades da quinta e os pacotes extra.

- **Atividades da quinta:** o admin cria, edita, arquiva e reativa. A página O ano na quinta e o formulário de reserva leem da base só as que não estão arquivadas.
- **Pacotes extra:** estão na base porque fazem parte do pedido de reserva. O formulário mostra-os como opções e cada pedido guarda os que escolheu. Não se editam no admin, porque são parcerias fixas, com fotografias e preços dos parceiros: estão escritos à mão em O ano na quinta e entram na base pelo `bd/dados.sql`.

### Páginas PHP

| Página | O que faz |
|---|---|
| `reservar.php` | Mostra o formulário de pedido de reserva. Envia o formulário para si própria: valida tudo no servidor, mostra os erros junto a cada campo e grava o pedido e as atividades numa transação. Depois de gravar, redireciona (PRG), para o F5 não repetir o pedido. |
| `admin/entrar.php` | Login com email e palavra-passe (`password_verify`). |
| `admin/sair.php` | Termina a sessão (só por POST). |
| `admin/index.php` | Lista os pedidos, com filtro por estado, e permite confirmar, recusar ou pôr pendente, com um botão para cada estado. Não deixa confirmar um pedido que se sobreponha a outra reserva confirmada. |
| `admin/atividades.php` | Lista as atividades da quinta, com o número de pedidos de cada uma, e arquiva ou reativa cada uma. |
| `admin/editar-atividade.php` | Cria (`editar-atividade.php`) ou edita (`editar-atividade.php?id=3`) uma atividade da quinta. O que se cria aparece logo em O ano na quinta e no formulário da página Reservar. |

### Estrutura de ficheiros

```
quinta_santa_guilha/
├── index.php                  Início
├── casa.php                   A Casa
├── quinta.php                 A Quinta
├── ano-na-quinta.php          O ano na quinta (atividades da base)
├── regiao.php                 Região
├── galeria.php                Galeria
├── sobre-nos.php              Sobre nós
├── perguntas-frequentes.php   Perguntas frequentes
├── reservar.php               Reservar (pedido de reserva)
├── inc/
│   ├── cabecalho.php          cabeçalho e menu, incluídos em todas as páginas
│   ├── rodape.php             rodapé, incluído em todas as páginas
│   └── meses.php              nomes dos meses, partilhados por reservar.php e ano-na-quinta.php
├── admin/
│   ├── config.php             email e hash da palavra-passe do administrador
│   ├── entrar.php, sair.php   login e logout
│   ├── index.php              pedidos
│   ├── atividades.php         lista, arquivar e reativar atividades
│   ├── editar-atividade.php   criar e editar uma atividade da quinta
│   └── inc/                   sessão, proteção das páginas e menu
├── bd/
│   ├── esquema.sql            tabelas
│   ├── dados.sql              catálogo de atividades e 8 pedidos de exemplo
│   ├── criar-bd.php           recria a base: php bd/criar-bd.php
│   ├── ligacao.php            ligação PDO partilhada
│   └── quinta.sqlite          a base de dados
├── css/
│   ├── base.css               cores, letra, botões e secções comuns
│   ├── menu.css               cabeçalho e menu
│   ├── rodape.css             rodapé
│   ├── admin.css              área de administração
│   └── (um ficheiro por página)
├── js/
│   ├── slides.js              slideshow da página inicial
│   ├── video-ao-ver.js        vídeo de A Quinta, que só toca quando está no ecrã
│   ├── ano-na-quinta.js       filtro por mês de O ano na quinta
│   └── reservar.js            filtra as atividades pelo mês e mostra os campos da marcada
├── docs/mockups/              esquemas do draw.io
├── fonts/
├── images/
└── videos/                    vídeos de drone da página inicial e de A Quinta
```

Os elementos interativos feitos com JavaScript:

- Slideshow da página inicial: troca a fotografia e a legenda com os botões, com as setas esquerda e direita do teclado, deslizando o dedo no telemóvel ou carregando nos pontos por baixo. A fotografia seguinte e a anterior ficam já descarregadas, para a troca ser imediata (`js/slides.js`)
- Vídeo de A Quinta: só descarrega e toca quando aparece no ecrã (com `IntersectionObserver`) e pára quando sai. Há uma versão em 1080p para computador e outra mais leve para telemóvel. Quem prefere menos movimento ou tem a poupança de dados ligada vê só a imagem inicial (`js/video-ao-ver.js`)
- Filtro por mês em O ano na quinta: cada atividade indica os seus meses em `data-meses` e o script esconde as que não são do mês escolhido (`js/ano-na-quinta.js`)
- Formulário de reserva: ao escolher o mês das atividades, mostra só as atividades e os pacotes desse mês (cada um indica os seus meses em `data-meses`); o mês é preenchido pela data de chegada e só se podem escolher os meses da estadia; os campos de cada atividade ou pacote (dia, pessoas) só aparecem quando ela está marcada; os escondidos ficam desativados e não vão no pedido. A data de partida não pode ser antes da chegada, e o calendário do dia de cada atividade só deixa escolher dias da estadia (`js/reservar.js`). Sem JavaScript, os campos ficam todos visíveis e o PHP valida tudo na mesma

Os elementos interativos feitos só com HTML e CSS:

- Menu do telemóvel em ecrã inteiro: caixa de seleção escondida e o seletor `:checked`
- Submenu Informações e respostas das perguntas frequentes: elemento `<details>`
- Fotografias da galeria: cada miniatura é uma ligação para a fotografia grande
- Janela de cada atividade (só texto) e de cada pacote extra (com fotografia e descrição): seletor `:target`

Os elementos feitos em PHP:

- Validação do pedido de reserva: tudo o que o HTML indica (`required`, `type="email"`, `pattern`, `min`) é verificado outra vez no servidor, e ainda o dia de cada atividade
- Atividades da página Reservar geradas a partir da base de dados
- Login do administrador com sessão e palavra-passe guardada só como hash

## Fotografias

As fotografias e os vídeos da casa, da quinta e da região são de autoria própria.

As fotografias dos pacotes extra são dos parceiros de cada pacote, e o crédito aparece também na legenda de cada janela em "O ano na quinta":

| Fotografia | Pacote | Fonte |
|---|---|---|
| `images/serra-neve-ski.jpg` | Serra com neve: ski e trenó | [Estância de Ski Serra da Estrela](https://skiserradaestrela.com/) |
| `images/serra-estrela-vale.jpg` | Visita guiada à Serra da Estrela | [Alexandre H, no Tripadvisor](https://www.tripadvisor.pt/Attraction_Review-g580265-d13493966-Reviews-Vale_Glaciar_do_Zezere-Serra_da_Estrela_Guarda_District_Central_Portugal.html) |
| `images/madre-de-agua.jpg` | Prova de vinhos | [Quinta Madre de Água](https://www.portugalbywine.com/pt/experiencias/info/quinta-madre-de-agua-prova-de-vinhos_1360/) |
| `images/queijaria-vale-da-estrela.jpg` | Visita à queijaria | [Vale da Estrela](https://www.valedaestrela.pt/vale-visitar-turismo/) |

## Referências

Websites que serviram de referência e o que se aproveitou de cada um.

| Website | O que se aproveitou |
|---|---|
| [São Lourenço do Barrocal](https://barrocal.pt/) | Vídeo em ecrã inteiro na abertura da página inicial. A página de atividades, em que cada atividade tem fotografia, título e uma frase, e o calendário de eventos ao longo do ano deram a ideia para "O ano na quinta". |
| [Craveiral Farmhouse](https://www.craveiral.pt/) | Abertura da página inicial com uma imagem grande e botão Reservar destacado no topo. |
| [Quinta da Estrela](https://quintadaestrela.com/pt-pt/) | Website de uma quinta de turismo rural da mesma região, a Serra da Estrela. |
