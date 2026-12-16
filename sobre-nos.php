<?php $paginaAtual = 'sobre-nos'; ?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sobre nós | Quinta de Santa Guilha</title>
  <meta name="description" content="A história da Quinta de Santa Guilha e da família Loureiro.">
  <link rel="icon" href="images/logo-96.png" type="image/png">
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/menu.css">
  <link rel="stylesheet" href="css/rodape.css">
  <link rel="stylesheet" href="css/sobre-nos.css">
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
            <li aria-current="page">Sobre nós</li>
          </ol>
        </nav>
        <h1>Sobre nós</h1>
        <p class="introducao">Uma casa de família, aberta a quem quer conhecer a serra com tempo.</p>
      </div>
    </div>

    <section class="seccao" aria-labelledby="titulo-historia">
      <div class="contentor bloco">
        <div>
          <h2 id="titulo-historia">A casa da família Loureiro</h2>
          <p>A Quinta de Santa Guilha foi a casa de três gerações da família Loureiro. Aqui se cresceu, se trabalhou a terra e se guardaram muitas histórias.</p>
          <p>Quando a casa ficou vazia, a família decidiu recuperá-la em vez de a deixar fechar. A remodelação manteve as paredes de granito, a lareira e as namoradeiras da janela, e trouxe o conforto que faltava para receber hóspedes.</p>
          <blockquote class="sobre__citacao">
            <p>Queremos que quem cá fica sinta a quinta como nós a sentimos: com tempo, com a terra e com a serra à porta.</p>
          </blockquote>
        </div>
        <figure class="bloco__imagem sobre__imagem">
          <img src="images/thumbs/porta-verde.jpg" alt="Porta verde da casa com alpendre de madeira e telha" width="675" height="900" loading="lazy">
          <figcaption>A entrada da casa.</figcaption>
        </figure>
      </div>
    </section>

    <section class="seccao seccao--pedra" aria-labelledby="titulo-geracoes">
      <div class="contentor">
        <h2 id="titulo-geracoes">Três gerações</h2>
        <ol class="geracoes">
          <li>
            <h3>Os avós</h3>
            <p>Plantaram o olival e a vinha e fizeram da quinta o sustento da família.</p>
          </li>
          <li>
            <h3>Os pais</h3>
            <p>Continuaram o trabalho da terra e plantaram o nogueiral.</p>
          </li>
          <li>
            <h3>Hoje</h3>
            <p>A casa foi remodelada e abriu as portas a quem quer passar uns dias no campo.</p>
          </li>
        </ol>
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
