<?php $paginaAtual = 'casa'; ?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>A Casa | Quinta de Santa Guilha</title>
  <meta name="description" content="Casa tradicional de granito com um quarto, para até 4 pessoas, sala de lareira, cozinha equipada e pátio, em Gouveia.">
  <link rel="icon" href="images/logo-96.png" type="image/png">
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/menu.css">
  <link rel="stylesheet" href="css/rodape.css">
  <link rel="stylesheet" href="css/casa.css">
</head>
<body>
  <a class="saltar" href="#conteudo">Saltar para o conteúdo</a>

<?php require __DIR__ . '/inc/cabecalho.php'; ?>

  <main id="conteudo">
    <div class="pagina-topo">
      <div class="contentor">
        <nav class="migalhas" aria-label="Está aqui">
          <ol>
            <li><a href="index.php">Início</a></li>
            <li aria-current="page">A Casa</li>
          </ol>
        </nav>
        <h1>A Casa</h1>
        <p class="introducao">Uma casa tradicional de granito com um quarto, remodelada para receber famílias e amigos sem perder o que tinha de antigo.</p>
      </div>
    </div>

    <section class="seccao" aria-labelledby="titulo-espacos">
      <div class="contentor bloco">
        <div>
          <h2 id="titulo-espacos">Pedra, madeira e lareira</h2>
          <p>Paredes de pedra à vista, tetos forrados a madeira e chão de tijoleira. A remodelação trouxe o conforto de hoje sem apagar a história da casa.</p>
          <p>Na sala, a janela conserva as namoradeiras: os dois bancos de granito, um de cada lado, onde antigamente se conversava e costurava à luz do dia.</p>
          <ul class="casa__resumo">
            <li><strong>Granito</strong> paredes de pedra à vista</li>
            <li><strong>1 quarto</strong> para descansar com conforto</li>
            <li><strong>Lareira</strong> na sala, para o inverno</li>
            <li><strong>Pátio</strong> de lajes à entrada</li>
            <li><strong>5 hectares</strong> de quinta à volta</li>
          </ul>
        </div>
        <figure class="bloco__imagem">
          <img src="images/sala-janela.jpg" alt="Mesa de jantar junto à janela com bancos de pedra, numa parede de granito" width="1600" height="1200" loading="lazy">
          <figcaption>A janela das namoradeiras.</figcaption>
        </figure>
      </div>
    </section>

    <section class="seccao seccao--pedra" aria-labelledby="titulo-comodidades">
      <div class="contentor bloco bloco--invertido">
        <div class="casa__comodidades">
          <h2 id="titulo-comodidades">Comodidades</h2>
          <ul class="lista">
            <li>Sala com lareira de granito</li>
            <li>1 quarto · até 4 pessoas</li>
            <li>Cozinha equipada com forno, placa e frigorífico</li>
            <li>Mesa de jantar para toda a família</li>
            <li>Pátio de lajes à entrada, com figueira</li>
            <li>Estacionamento privado dentro da quinta</li>
            <li>Acesso livre à quinta para passear</li>
          </ul>
        </div>
        <figure class="bloco__imagem">
          <img src="images/cozinha.jpg" alt="Cozinha com armários de madeira, bancada e parede de pedra" width="1600" height="1200" loading="lazy">
          <figcaption>A cozinha, com a parede de pedra original.</figcaption>
        </figure>
      </div>
    </section>

    <section class="seccao" aria-labelledby="titulo-fotos-casa">
      <div class="contentor">
        <h2 id="titulo-fotos-casa">A casa por dentro e por fora</h2>
        <div class="casa__fotos">
          <figure>
            <img src="images/sala-lareira.jpg" alt="Sala com lareira de granito, sofá e paredes de pedra à vista" width="1600" height="1200" loading="lazy">
          </figure>
          <figure>
            <img src="images/thumbs/lareira-aparador.jpg" alt="Recanto da sala com aparador, candeeiro antigo e lareira" width="900" height="675" loading="lazy">
          </figure>
          <figure>
            <img src="images/thumbs/empena-chamine.jpg" alt="Empena de pedra da casa com chaminé de granito" width="900" height="506" loading="lazy">
          </figure>
        </div>
        <p><a href="galeria.php">Ver todas as fotografias na galeria</a></p>
      </div>
    </section>

    <section class="chamada" aria-labelledby="titulo-chamada">
      <div class="contentor">
        <h2 id="titulo-chamada">Venha passar uns dias na quinta</h2>
        <p>Diga-nos as datas e quantas pessoas vêm. Respondemos com a disponibilidade e o preço da estadia.</p>
        <a class="botao botao--claro" href="reservar.php">Reservar</a>
      </div>
    </section>
  </main>

<?php require __DIR__ . '/inc/rodape.php'; ?>
</body>
</html>
