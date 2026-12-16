<?php $paginaAtual = 'perguntas-frequentes'; ?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Perguntas frequentes | Quinta de Santa Guilha</title>
  <meta name="description" content="Respostas sobre reservas, estadia, atividades e como chegar à Quinta de Santa Guilha.">
  <link rel="icon" href="images/logo-96.png" type="image/png">
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/menu.css">
  <link rel="stylesheet" href="css/rodape.css">
  <link rel="stylesheet" href="css/perguntas.css">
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
            <li aria-current="page">Perguntas frequentes</li>
          </ol>
        </nav>
        <h1>Perguntas frequentes</h1>
        <p class="introducao">As dúvidas mais comuns sobre reservas, estadia, atividades e como chegar. Se não encontrar a resposta, contacte-nos.</p>
      </div>
    </div>

    <div class="seccao">
      <div class="contentor perguntas">
        <nav aria-label="Categorias">
          <ul class="categorias">
            <li><a href="#reservas">Reservas</a></li>
            <li><a href="#estadia">Estadia</a></li>
            <li><a href="#atividades">Atividades</a></li>
            <li><a href="#como-chegar">Como chegar</a></li>
          </ul>
        </nav>
        <div class="lista-categorias">
          <section class="categoria" id="reservas" aria-labelledby="titulo-reservas">
            <h2 id="titulo-reservas">Reservas</h2>
            <details class="pergunta">
              <summary>Como faço uma reserva?</summary>
              <div class="pergunta__resposta">
                <p>Preencha o formulário da página <a href="reservar.php">Reservar</a> com as datas e o número de pessoas. Respondemos com a disponibilidade e o preço da estadia.</p>
              </div>
            </details>
            <details class="pergunta">
              <summary>Posso reservar por telefone ou WhatsApp?</summary>
              <div class="pergunta__resposta">
                <p>Sim. Pode ligar ou enviar uma mensagem por WhatsApp para o +351 900 000 000.</p>
              </div>
            </details>
            <details class="pergunta">
              <summary>Como é feito o pagamento?</summary>
              <div class="pergunta__resposta">
                <p>As condições de pagamento são indicadas na resposta ao pedido de reserva.</p>
              </div>
            </details>
          </section>
          <section class="categoria" id="estadia" aria-labelledby="titulo-estadia">
            <h2 id="titulo-estadia">Estadia</h2>
            <details class="pergunta">
              <summary>A que horas é a entrada e a saída?</summary>
              <div class="pergunta__resposta">
                <p>A entrada é a partir das 16h00 e a saída até às 11h00. Se precisar de outro horário, diga-nos no pedido de reserva.</p>
              </div>
            </details>
            <details class="pergunta">
              <summary>Posso levar o meu animal de estimação?</summary>
              <div class="pergunta__resposta">
                <p>Pergunte-nos no pedido de reserva. Respondemos conforme a época e o número de hóspedes.</p>
              </div>
            </details>
            <details class="pergunta">
              <summary>A casa tem estacionamento?</summary>
              <div class="pergunta__resposta">
                <p>Sim, há estacionamento privado dentro da quinta, junto ao pátio de entrada.</p>
              </div>
            </details>
          </section>
          <section class="categoria" id="atividades" aria-labelledby="titulo-atividades">
            <h2 id="titulo-atividades">Atividades</h2>
            <details class="pergunta">
              <summary>Quem pode participar nas atividades?</summary>
              <div class="pergunta__resposta">
                <p>As atividades são para quem tem reserva na quinta. Pode escolhê-las no formulário de reserva.</p>
              </div>
            </details>
            <details class="pergunta">
              <summary>Em que alturas há atividades?</summary>
              <div class="pergunta__resposta">
                <p>Há atividades durante todo o ano, conforme o trabalho de cada época. A apanha da uva e a pisa das uvas são em setembro e a apanha da azeitona em novembro. Veja todas em <a href="ano-na-quinta.php">O ano na quinta</a>.</p>
              </div>
            </details>
            <details class="pergunta">
              <summary>Preciso de experiência?</summary>
              <div class="pergunta__resposta">
                <p>Não. Fazemos as atividades consigo e explicamos tudo no momento. Basta trazer roupa e calçado confortáveis.</p>
              </div>
            </details>
          </section>
          <section class="categoria" id="como-chegar" aria-labelledby="titulo-como-chegar">
            <h2 id="titulo-como-chegar">Como chegar</h2>
            <details class="pergunta">
              <summary>Onde fica a quinta?</summary>
              <div class="pergunta__resposta">
                <p>Em Gouveia, no distrito da Guarda, na encosta da Serra da Estrela. A morada completa e o mapa estão na página <a href="reservar.php">Reservar</a>.</p>
              </div>
            </details>
            <details class="pergunta">
              <summary>Quanto tempo demora a viagem?</summary>
              <div class="pergunta__resposta">
                <p>De carro, cerca de 3 horas desde Lisboa e 2 horas desde o Porto.</p>
              </div>
            </details>
            <details class="pergunta">
              <summary>É preciso carro?</summary>
              <div class="pergunta__resposta">
                <p>Recomendamos vir de carro. Os lugares a visitar na serra ficam a 20 minutos ou mais e os transportes são poucos.</p>
              </div>
            </details>
          </section>
        </div>
      </div>
    </div>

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
