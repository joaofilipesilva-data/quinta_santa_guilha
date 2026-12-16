<?php $paginaAtual = 'quinta'; ?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>A Quinta | Quinta de Santa Guilha</title>
  <meta name="description" content="Cinco hectares de olival, vinha, pomar e nogueiral à volta da casa, em Gouveia.">
  <link rel="icon" href="images/logo-96.png" type="image/png">
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/menu.css">
  <link rel="stylesheet" href="css/rodape.css">
  <link rel="stylesheet" href="css/quinta.css">
  <script src="js/video-ao-ver.js" defer></script>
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
            <li aria-current="page">A Quinta</li>
          </ol>
        </nav>
        <h1>A Quinta</h1>
        <p class="introducao">Cinco hectares de terra trabalhada há três gerações, à volta da casa.</p>
      </div>
    </div>

    <section class="seccao" aria-labelledby="titulo-terra">
      <div class="contentor">
        <div class="bloco">
          <div>
            <h2 id="titulo-terra">Cinco hectares de terra</h2>
            <p>À volta da casa há olival, vinha, pomar e um nogueiral plantado para dar madeira nobre. Junto ao pátio crescem figueiras, e as árvores de fruto vão dando colheita ao longo do ano.</p>
            <p>É uma quinta trabalhada há três gerações, com espaço para passear entre as árvores, provar a fruta da época e ver o sol pôr-se sobre o vale.</p>
          </div>
          <figure class="bloco__imagem">
            <img src="images/thumbs/aerea-quinta.jpg" alt="Vista aérea da quinta com a casa, o pátio de entrada, a vinha e o olival" width="900" height="506" loading="lazy">
          </figure>
        </div>
        <ul class="culturas">
          <li class="cultura">
            <span class="cultura__epoca">Apanha em novembro</span>
            <h3>Olival</h3>
            <p>As oliveiras mais antigas da quinta. A azeitona segue para o lagar e volta em azeite novo.</p>
          </li>
          <li class="cultura">
            <span class="cultura__epoca">Vindima em setembro</span>
            <h3>Vinha</h3>
            <p>Videiras plantadas em socalcos na encosta, viradas para o sol da tarde.</p>
          </li>
          <li class="cultura">
            <span class="cultura__epoca">Fruta de junho a agosto</span>
            <h3>Pomar</h3>
            <p>Cerejeiras, macieiras e figueiras que dão fruta ao longo do verão.</p>
          </li>
          <li class="cultura">
            <span class="cultura__epoca">Apanha em outubro</span>
            <h3>Nogueiral</h3>
            <p>Nogueiras plantadas para dar madeira nobre e, todos os outonos, nozes.</p>
          </li>
        </ul>
      </div>
    </section>

    <section class="seccao" aria-labelledby="titulo-ano">
      <div class="contentor">
        <div class="quinta__ano">
          <img src="images/thumbs/chegada-entardecer.jpg" alt="Pátio da quinta ao entardecer, com a casa e a figueira" width="900" height="675" loading="lazy">
          <div class="quinta__ano-texto">
            <span class="etiqueta">Atividades</span>
            <h2 id="titulo-ano">O ano na quinta</h2>
            <p>Cada mês tem um trabalho diferente na terra. Quem fica na quinta pode participar na apanha da uva, na pisa das uvas, na apanha da azeitona e noutras atividades de cada época.</p>
            <a class="botao botao--claro" href="ano-na-quinta.php">Ver o ano na quinta</a>
          </div>
        </div>
      </div>
    </section>

    <section class="seccao seccao--pedra" aria-labelledby="titulo-vista">
      <div class="contentor">
        <h2 id="titulo-vista">Vista de cima</h2>
        <figure class="quinta__imagem-larga">
          <video poster="images/passeio-quinta.jpg" width="1920" height="1080" muted loop playsinline controls preload="none" data-tocar-ao-ver aria-label="Vídeo de drone à volta da casa, da piscina e dos terrenos da quinta ao fim da tarde">
            <source src="videos/passeio-quinta.mp4" type="video/mp4" media="(min-width: 960px)">
            <source src="videos/passeio-quinta-telemovel.mp4" type="video/mp4">
          </video>
          <figcaption>Uma volta de drone à casa, à piscina e aos terrenos, ao fim da tarde.</figcaption>
        </figure>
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
