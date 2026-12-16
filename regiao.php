<?php $paginaAtual = 'regiao'; ?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Região | Quinta de Santa Guilha</title>
  <meta name="description" content="Lugares a visitar perto de Gouveia, na Serra da Estrela, e tempos de viagem a partir da quinta.">
  <link rel="icon" href="images/logo-96.png" type="image/png">
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/menu.css">
  <link rel="stylesheet" href="css/rodape.css">
  <link rel="stylesheet" href="css/regiao.css">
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
            <li aria-current="page">Região</li>
          </ol>
        </nav>
        <h1>Região</h1>
        <p class="introducao">Gouveia é uma das portas do Parque Natural da Serra da Estrela. Daqui sobe-se ao planalto e às lagoas, e descem-se as estradas até às aldeias de granito.</p>
      </div>
    </div>

    <section class="seccao" aria-labelledby="titulo-lugares">
      <div class="contentor">
        <h2 id="titulo-lugares">Lugares a visitar</h2>
        <ul class="lugares">
          <li class="lugar">
            <h3>Centro de Gouveia</h3>
            <p>Museu Abel Manta, jardins e restaurantes.</p>
            <a class="lugar__trajeto" href="https://www.google.com/maps/dir/?api=1&amp;origin=40.4855751%2C-7.599237&amp;destination=Centro%20de%20Gouveia%2C%20Portugal&amp;travelmode=driving" target="_blank" rel="noopener noreferrer" aria-label="Ver trajeto da Quinta de Santa Guilha para o Centro de Gouveia no Google Maps">Ver trajeto</a>
            <span class="lugar__tempo">5 min</span>
          </li>
          <li class="lugar">
            <h3>Linhares da Beira</h3>
            <p>Aldeia histórica com castelo medieval.</p>
            <a class="lugar__trajeto" href="https://www.google.com/maps/dir/?api=1&amp;origin=40.4855751%2C-7.599237&amp;destination=Linhares%20da%20Beira%2C%20Portugal&amp;travelmode=driving" target="_blank" rel="noopener noreferrer" aria-label="Ver trajeto da Quinta de Santa Guilha para Linhares da Beira no Google Maps">Ver trajeto</a>
            <span class="lugar__tempo">20 min</span>
          </li>
          <li class="lugar">
            <h3>Folgosinho</h3>
            <p>Aldeia serrana de casas de granito.</p>
            <a class="lugar__trajeto" href="https://www.google.com/maps/dir/?api=1&amp;origin=40.4855751%2C-7.599237&amp;destination=Folgosinho%2C%20Portugal&amp;travelmode=driving" target="_blank" rel="noopener noreferrer" aria-label="Ver trajeto da Quinta de Santa Guilha para Folgosinho no Google Maps">Ver trajeto</a>
            <span class="lugar__tempo">20 min</span>
          </li>
          <li class="lugar">
            <h3>Vale do Rossim</h3>
            <p>Lagoa com praia fluvial, a mais de 1400 metros de altitude.</p>
            <a class="lugar__trajeto" href="https://www.google.com/maps/dir/?api=1&amp;origin=40.4855751%2C-7.599237&amp;destination=Vale%20do%20Rossim%2C%20Portugal&amp;travelmode=driving" target="_blank" rel="noopener noreferrer" aria-label="Ver trajeto da Quinta de Santa Guilha para o Vale do Rossim no Google Maps">Ver trajeto</a>
            <span class="lugar__tempo">30 min</span>
          </li>
          <li class="lugar">
            <h3>Manteigas</h3>
            <p>Vila no vale glaciar do Zêzere.</p>
            <a class="lugar__trajeto" href="https://www.google.com/maps/dir/?api=1&amp;origin=40.4855751%2C-7.599237&amp;destination=Manteigas%2C%20Portugal&amp;travelmode=driving" target="_blank" rel="noopener noreferrer" aria-label="Ver trajeto da Quinta de Santa Guilha para Manteigas no Google Maps">Ver trajeto</a>
            <span class="lugar__tempo">45 min</span>
          </li>
          <li class="lugar">
            <h3>Torre</h3>
            <p>O ponto mais alto de Portugal continental.</p>
            <a class="lugar__trajeto" href="https://www.google.com/maps/dir/?api=1&amp;origin=40.4855751%2C-7.599237&amp;destination=40.3214%2C-7.6128&amp;travelmode=driving" target="_blank" rel="noopener noreferrer" aria-label="Ver trajeto da Quinta de Santa Guilha para a Torre da Serra da Estrela no Google Maps">Ver trajeto</a>
            <span class="lugar__tempo">1 h</span>
          </li>
        </ul>
        <p class="regiao__nota">Tempos aproximados de carro a partir da quinta.</p>
      </div>
    </section>

    <section class="seccao seccao--pedra" aria-labelledby="titulo-sabores">
      <div class="contentor">
        <div class="bloco">
          <div>
            <h2 id="titulo-sabores">À mesa na serra</h2>
            <p>A cozinha da região é feita de produtos da serra e do vale. Nos restaurantes de Gouveia e das aldeias à volta há sempre:</p>
          </div>
          <figure class="bloco__imagem regiao__imagem">
            <img src="images/por-do-sol.jpg" alt="A casa de granito ao pôr do sol, com o sol a descer sobre o vale" width="1600" height="1200" loading="lazy">
          </figure>
        </div>
        <ul class="sabores">
          <li>
            <h3>Queijo da Serra</h3>
            <p>Feito com leite de ovelha, amanteigado no inverno.</p>
          </li>
          <li>
            <h3>Borrego</h3>
            <p>Assado no forno, como se faz nas aldeias da serra.</p>
          </li>
          <li>
            <h3>Vinho do Dão</h3>
            <p>A região demarcada fica mesmo ao lado de Gouveia.</p>
          </li>
        </ul>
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
