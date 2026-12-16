<?php
// Em GET mostra o formulário; em POST valida tudo no servidor e grava o pedido.
// Depois de gravar faz PRG, para o F5 não gravar o pedido outra vez.

session_start();
date_default_timezone_set('Europe/Lisbon');

$hoje = date('Y-m-d');

$paginaAtual = 'reservar';   // Para o menu marcar esta página.

require __DIR__ . '/inc/meses.php';

// Os grupos do formulário, pela ordem em que aparecem: as épocas e os pacotes no fim.
$nomesGrupos = ['inverno' => 'Inverno', 'primavera' => 'Primavera', 'verao' => 'Verão',
                'outono' => 'Outono', 'todo-o-ano' => 'Todo o ano', 'pacote' => 'Pacotes extra'];

// Funções

// Diz se o texto é uma data "AAAA-MM-DD" que existe.
// O strtotime passa 2027-02-30 para 2 de março: por isso volta-se a escrever a data e compara-se.
function dataValida(string $texto): bool
{
    $segundos = strtotime($texto);
    return $segundos !== false && date('Y-m-d', $segundos) === $texto;
}

// O id da mensagem liga-a ao campo pelo aria-describedby.
function erroCampo(array $erros, string $campo): string
{
    if (!isset($erros[$campo])) {
        return '';
    }
    return '<p id="erro-' . $campo . '" class="campo__erro">' . htmlspecialchars($erros[$campo]) . '</p>';
}

function ariaErro(array $erros, string $campo): string
{
    return isset($erros[$campo]) ? 'aria-invalid="true" aria-describedby="erro-' . $campo . '"' : '';
}

// 1. Atividades da base
$atividades = [];
$porId      = [];   // Indexadas pelo id, para validar depressa.
$porGrupo   = [];   // Agrupadas pela época; os pacotes ficam no grupo 'pacote'.
$erroBd     = '';

try {
    require __DIR__ . '/bd/ligacao.php';

    // As arquivadas no admin não aparecem nem se podem pedir.
    $atividades = $bd->query('SELECT * FROM atividades WHERE arquivada_em IS NULL ORDER BY id')->fetchAll();
    foreach ($atividades as $atividade) {
        $porId[$atividade['id']] = $atividade;
        $grupo = $atividade['tipo'] === 'pacote' ? 'pacote' : $atividade['epoca'];
        $porGrupo[$grupo][] = $atividade;
    }
} catch (RuntimeException $e) {
    // Apanha a base em falta e os erros do PDO.
    $erroBd = 'De momento não é possível fazer pedidos pelo site. Contacte-nos por telefone ou email.';
}

// 2. Valores do formulário
$campos = ['nome', 'email', 'telefone', 'chegada', 'partida', 'hospedes', 'criancas', 'mensagem'];
$dados  = array_fill_keys($campos, '');
$dados['hospedes'] = '2';
$dados['criancas'] = '0';

$escolhidas  = [];
$dias        = [];   // O dia escolhido para cada atividade, pelo id.
$pessoas     = [];   // O número de pessoas de cada pacote, pelo id.
$mesAtividades = 0;
$erros       = [];

// 3. POST: validar e gravar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $erroBd === '') {
    foreach ($campos as $campo) {
        $dados[$campo] = trim($_POST[$campo] ?? '');
    }

    // O mês não se grava: serve só para o seletor voltar ao mesmo mês se houver erros.
    $mesAtividades = (int) filter_var($_POST['mes'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 12]]);

    // Quem faz o pedido
    if ($dados['nome'] === '') {
        $erros['nome'] = 'Escreva o seu nome.';
    } elseif (mb_strlen($dados['nome']) > 100) {
        $erros['nome'] = 'O nome tem no máximo 100 caracteres.';
    }

    if ($dados['email'] === '') {
        $erros['email'] = 'Escreva o seu email.';
    } elseif (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
        $erros['email'] = 'Escreva um email válido, por exemplo nome@exemplo.pt.';
    }

    // Opcional; se vier, tem de ter 9 a 15 algarismos.
    if ($dados['telefone'] !== '' && !preg_match('/^\+?([0-9] ?){8,14}[0-9]$/', $dados['telefone'])) {
        $erros['telefone'] = 'Escreva um telefone válido (9 a 15 algarismos).';
    }

    // Datas: no formato AAAA-MM-DD comparam-se como texto (2027-03-10 < 2027-03-13).
    if ($dados['chegada'] === '') {
        $erros['chegada'] = 'Escolha a data de chegada.';
    } elseif (!dataValida($dados['chegada'])) {
        $erros['chegada'] = 'A data de chegada não existe.';
    } elseif ($dados['chegada'] < $hoje) {
        $erros['chegada'] = 'A chegada não pode ser antes de hoje.';
    }

    if ($dados['partida'] === '') {
        $erros['partida'] = 'Escolha a data de partida.';
    } elseif (!dataValida($dados['partida'])) {
        $erros['partida'] = 'A data de partida não existe.';
    } elseif (dataValida($dados['chegada']) && $dados['partida'] <= $dados['chegada']) {
        $erros['partida'] = 'A partida tem de ser depois da chegada.';
    }

    $datasValidas = !isset($erros['chegada']) && !isset($erros['partida']);

    // Pessoas
    $hospedes = filter_var($dados['hospedes'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 4]]);
    $criancas = filter_var($dados['criancas'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 3]]);

    if ($hospedes === false) {
        $erros['hospedes'] = 'Escolha entre 1 e 4 adultos.';
    }
    if ($criancas === false) {
        $erros['criancas'] = 'Escolha entre 0 e 3 crianças.';
    } elseif ($hospedes !== false && $hospedes + $criancas > 4) {
        $erros['criancas'] = 'A casa recebe até 4 pessoas no total, contando com as crianças.';
    }
    $totalPessoas = ($hospedes !== false && $criancas !== false) ? $hospedes + $criancas : 4;

    if (mb_strlen($dados['mensagem']) > 1000) {
        $erros['mensagem'] = 'A mensagem tem no máximo 1000 caracteres.';
    }

    // Atividades e pacotes: atividades[] traz os ids marcados, dia[id] e pessoas[id] os detalhes.
    $diasPedidos    = is_array($_POST['dia'] ?? null) ? $_POST['dia'] : [];
    $pessoasPedidas = is_array($_POST['pessoas'] ?? null) ? $_POST['pessoas'] : [];
    $marcadas       = is_array($_POST['atividades'] ?? null) ? $_POST['atividades'] : [];

    $ultimaNoite = $datasValidas ? date('Y-m-d', strtotime($dados['partida'] . ' -1 day')) : '';
    $paraGravar  = [];   // Linhas para reserva_atividades, já validadas.

    foreach ($marcadas as $valor) {
        $id = filter_var($valor, FILTER_VALIDATE_INT);
        // Um id que não está na base vem de um formulário alterado: ignora-se.
        if ($id === false || !isset($porId[$id]) || in_array($id, $escolhidas, true)) {
            continue;
        }
        $escolhidas[] = $id;
        $atividade    = $porId[$id];
        $dias[$id]    = trim($diasPedidos[$id] ?? '');
        $campoDia     = 'dia-' . $id;

        // O dia: obrigatório, dentro da estadia e num dos meses da atividade.
        if ($dias[$id] === '') {
            $erros[$campoDia] = 'Escolha o dia para "' . $atividade['nome'] . '".';
        } elseif (!dataValida($dias[$id])) {
            $erros[$campoDia] = 'Este dia não existe.';
        } elseif ($datasValidas && ($dias[$id] < $dados['chegada'] || $dias[$id] > $ultimaNoite)) {
            $erros[$campoDia] = 'Escolha um dia da estadia, entre a chegada e a véspera da partida.';
        } elseif (!in_array(date('n', strtotime($dias[$id])), explode(' ', $atividade['meses']), true)) {
            $erros[$campoDia] = 'Esta atividade só acontece em: ' . mb_strtolower(textoMeses($atividade['meses'], $nomesMeses)) . '.';
        }

        $linha = ['atividade_id' => $id, 'dia' => $dias[$id], 'pessoas' => null];

        // Os pacotes pedem também o número de pessoas.
        if ($atividade['tipo'] === 'pacote') {
            $pessoas[$id] = trim($pessoasPedidas[$id] ?? '');
            $numero = filter_var($pessoas[$id], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => $totalPessoas]]);
            if ($numero === false) {
                $erros['pessoas-' . $id] = $totalPessoas === 1
                    ? 'O pedido é para 1 pessoa: escreva 1.'
                    : 'Escolha entre 1 e ' . $totalPessoas . ' pessoas.';
            }
            $linha['pessoas'] = $numero === false ? null : $numero;
        }

        $paraGravar[] = $linha;
    }

    // Gravar numa transação: ou fica gravado tudo, ou nada.
    if (count($erros) === 0) {
        try {
            $bd->beginTransaction();

            $consulta = $bd->prepare(
                'INSERT INTO reservas (nome, email, telefone, chegada, partida, hospedes, criancas, mensagem)
                 VALUES (:nome, :email, :telefone, :chegada, :partida, :hospedes, :criancas, :mensagem)'
            );
            $consulta->execute([
                'nome'     => $dados['nome'],
                'email'    => $dados['email'],
                'telefone' => $dados['telefone'] === '' ? null : $dados['telefone'],
                'chegada'  => $dados['chegada'],
                'partida'  => $dados['partida'],
                'hospedes' => $hospedes,
                'criancas' => $criancas,
                'mensagem' => $dados['mensagem'] === '' ? null : $dados['mensagem'],
            ]);
            $reservaId = (int) $bd->lastInsertId();

            $consulta = $bd->prepare(
                'INSERT INTO reserva_atividades (reserva_id, atividade_id, dia, pessoas)
                 VALUES (:reserva_id, :atividade_id, :dia, :pessoas)'
            );
            foreach ($paraGravar as $linha) {
                $consulta->execute([
                    'reserva_id'   => $reservaId,
                    'atividade_id' => $linha['atividade_id'],
                    'dia'          => $linha['dia'],
                    'pessoas'      => $linha['pessoas'],
                ]);
            }

            $bd->commit();

            // PRG: a mensagem fica na sessão e mostra-se uma só vez.
            $noites = (int) round((strtotime($dados['partida']) - strtotime($dados['chegada'])) / 86400);
            $total  = count($paraGravar);
            $_SESSION['flash'] = 'Pedido n.º ' . $reservaId . ' recebido: '
                . $noites . ($noites === 1 ? ' noite' : ' noites')
                . ', de ' . date('d/m', strtotime($dados['chegada'])) . ' a ' . date('d/m', strtotime($dados['partida']))
                . ($total > 0 ? ', com ' . $total . ($total === 1 ? ' atividade' : ' atividades') : '')
                . '. Respondemos por email com a confirmação.';
            header('Location: reservar.php?enviado=1');
            exit;
        } catch (PDOException $e) {
            $bd->rollBack();
            $erroBd = 'Não foi possível gravar o pedido. Tente outra vez ou contacte-nos por telefone.';
        }
    }
}

// 4. Mensagem do PRG: lê-se e apaga-se
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reservar | Quinta de Santa Guilha</title>
  <meta name="description" content="Peça a sua reserva na Quinta de Santa Guilha, em Gouveia, e inscreva-se nas atividades da quinta.">
  <link rel="icon" href="images/logo-96.png" type="image/png">
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/menu.css">
  <link rel="stylesheet" href="css/rodape.css">
  <link rel="stylesheet" href="css/reservar.css">
  <script src="js/reservar.js" defer></script>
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
            <li aria-current="page">Reservar</li>
          </ol>
        </nav>
        <h1>Reservar</h1>
        <p class="introducao">Diga-nos as datas e quantas pessoas vêm. Respondemos com a disponibilidade e o preço da estadia.</p>
      </div>
    </div>

    <div class="seccao">
      <div class="contentor">

<?php if ($flash !== '') { ?>
        <p class="aviso aviso--sucesso" role="status"><?= htmlspecialchars($flash) ?></p>
<?php } ?>
<?php if ($erroBd !== '') { ?>
        <p class="aviso aviso--erro" role="alert"><?= htmlspecialchars($erroBd) ?></p>
<?php } ?>

        <div class="reservar">
          <form class="formulario" action="reservar.php" method="post" novalidate>
            <h2 class="formulario__titulo">Pedido de reserva</h2>
            <p class="formulario__nota">Os campos com <span aria-hidden="true">*</span> são obrigatórios.</p>

<?php if (count($erros) > 0) { ?>
            <p class="aviso aviso--erro" role="alert">O pedido não foi enviado. Corrija os campos assinalados.</p>
<?php } ?>

            <div class="campo campo--largo">
              <label for="nome">Nome <span class="campo__obrigatorio" aria-hidden="true">*</span></label>
              <input type="text" id="nome" name="nome" autocomplete="name" placeholder="O seu nome" required maxlength="100"
                     value="<?= htmlspecialchars($dados['nome']) ?>" <?= ariaErro($erros, 'nome') ?>>
              <?= erroCampo($erros, 'nome') ?>
            </div>
            <div class="campo">
              <label for="email">Email <span class="campo__obrigatorio" aria-hidden="true">*</span></label>
              <input type="email" id="email" name="email" autocomplete="email" placeholder="nome@exemplo.pt" required
                     value="<?= htmlspecialchars($dados['email']) ?>" <?= ariaErro($erros, 'email') ?>>
              <?= erroCampo($erros, 'email') ?>
            </div>
            <div class="campo">
              <label for="telefone">Telefone <span class="campo__nota">(opcional)</span></label>
              <input type="tel" id="telefone" name="telefone" autocomplete="tel" inputmode="tel" placeholder="+351 912 345 678"
                     pattern="\+?([0-9] ?){8,14}[0-9]" title="Escreva 9 a 15 algarismos, com espaços opcionais."
                     value="<?= htmlspecialchars($dados['telefone']) ?>" <?= ariaErro($erros, 'telefone') ?>>
              <?= erroCampo($erros, 'telefone') ?>
            </div>
            <div class="campo">
              <label for="chegada">Chegada <span class="campo__obrigatorio" aria-hidden="true">*</span></label>
              <input type="date" id="chegada" name="chegada" required min="<?= $hoje ?>"
                     value="<?= htmlspecialchars($dados['chegada']) ?>" <?= ariaErro($erros, 'chegada') ?>>
              <?= erroCampo($erros, 'chegada') ?>
            </div>
            <div class="campo">
              <label for="partida">Partida <span class="campo__obrigatorio" aria-hidden="true">*</span></label>
              <input type="date" id="partida" name="partida" required min="<?= $hoje ?>"
                     value="<?= htmlspecialchars($dados['partida']) ?>" <?= ariaErro($erros, 'partida') ?>>
              <?= erroCampo($erros, 'partida') ?>
            </div>
            <div class="campo">
              <label for="hospedes">Adultos <span class="campo__obrigatorio" aria-hidden="true">*</span></label>
              <select id="hospedes" name="hospedes" required
                      aria-describedby="ajuda-hospedes<?= isset($erros['hospedes']) ? ' erro-hospedes' : '' ?>"<?= isset($erros['hospedes']) ? ' aria-invalid="true"' : '' ?>>
<?php for ($n = 1; $n <= 4; $n++) { ?>
                <option value="<?= $n ?>"<?= $dados['hospedes'] === (string) $n ? ' selected' : '' ?>><?= $n ?> <?= $n === 1 ? 'adulto' : 'adultos' ?></option>
<?php } ?>
              </select>
              <p id="ajuda-hospedes" class="campo__ajuda">Até 4 pessoas no total, com as crianças.</p>
              <?= erroCampo($erros, 'hospedes') ?>
            </div>
            <div class="campo">
              <label for="criancas">Crianças <span class="campo__nota">(opcional)</span></label>
              <select id="criancas" name="criancas" <?= ariaErro($erros, 'criancas') ?>>
<?php for ($n = 0; $n <= 3; $n++) { ?>
                <option value="<?= $n ?>"<?= $dados['criancas'] === (string) $n ? ' selected' : '' ?>><?= $n ?></option>
<?php } ?>
              </select>
              <?= erroCampo($erros, 'criancas') ?>
            </div>

<?php // Os botões Reservar de O ano na quinta abrem aqui (reservar.php#pacotes). ?>
            <fieldset class="atividades-escolha" id="pacotes">
              <legend>Atividades e pacotes <span class="campo__nota">(opcional)</span></legend>
              <p class="atividades-escolha__nota">
                Marque o que lhe interessa e escolha o dia, dentro da estadia. Veja tudo em <a href="ano-na-quinta.php">O ano na quinta</a>.
              </p>
              <div class="campo" id="campo-mes" hidden>
                <label for="mes-estadia">Mês das atividades</label>
                <select id="mes-estadia" name="mes">
                  <option value="">Escolha o mês</option>
<?php foreach ($nomesMeses as $numero => $nomeMes) { ?>
                  <option value="<?= $numero ?>"<?= $mesAtividades === $numero ? ' selected' : '' ?>><?= $nomeMes ?></option>
<?php } ?>
                </select>
              </div>
              <p class="atividades-escolha__aviso" id="aviso-mes" hidden>As atividades aparecem depois de escolher o mês.</p>

              <div id="lista-atividades">

<?php // O título só aparece se, além dos pacotes, houver atividades da quinta. ?>
<?php if (count($atividades) > count($porGrupo['pacote'] ?? [])) { ?>
              <p class="atividades-escolha__titulo">Atividades da quinta</p>
<?php } ?>
<?php
// Um div por grupo (para o JavaScript o esconder quando fica vazio) e, dentro, as suas atividades.
foreach ($nomesGrupos as $grupo => $nomeGrupo) {
    if (!isset($porGrupo[$grupo])) {
        continue;
    } ?>
              <div class="atividades-escolha__grupo">
<?php if ($grupo === 'pacote') { ?>
                <p class="atividades-escolha__titulo">Pacotes extra <span class="campo__nota">(pagos à parte)</span></p>
<?php } else { ?>
                <p class="atividades-escolha__epoca"><?= $nomeGrupo ?></p>
<?php } ?>
<?php
    foreach ($porGrupo[$grupo] as $atividade) {
        $id      = (int) $atividade['id'];
        $marcada = in_array($id, $escolhidas, true);
        $ePacote = $grupo === 'pacote';
?>
                <div class="opcao" data-meses="<?= htmlspecialchars($atividade['meses']) ?>">
                  <label class="opcao__marcar">
                    <input type="checkbox" name="atividades[]" value="<?= $id ?>"<?= $marcada ? ' checked' : '' ?>>
                    <span><?= htmlspecialchars($atividade['nome']) ?> <small><?= htmlspecialchars(textoMeses($atividade['meses'], $nomesMeses)) ?></small></span>
                  </label>
                  <div class="opcao__detalhes">
                    <div class="campo">
                      <label for="dia-<?= $id ?>">Dia <span class="campo__obrigatorio" aria-hidden="true">*</span><span class="visualmente-oculto"> para <?= htmlspecialchars($atividade['nome']) ?></span></label>
                      <input type="date" id="dia-<?= $id ?>" name="dia[<?= $id ?>]" min="<?= $hoje ?>"
                             value="<?= htmlspecialchars($dias[$id] ?? '') ?>" <?= ariaErro($erros, 'dia-' . $id) ?>>
                      <?= erroCampo($erros, 'dia-' . $id) ?>
                    </div>
<?php if ($ePacote) { ?>
                    <div class="campo">
                      <label for="pessoas-<?= $id ?>">Pessoas <span class="campo__obrigatorio" aria-hidden="true">*</span><span class="visualmente-oculto"> para <?= htmlspecialchars($atividade['nome']) ?></span></label>
                      <input type="number" id="pessoas-<?= $id ?>" name="pessoas[<?= $id ?>]" min="1" max="4" inputmode="numeric"
                             value="<?= htmlspecialchars($pessoas[$id] ?? '2') ?>" <?= ariaErro($erros, 'pessoas-' . $id) ?>>
                      <?= erroCampo($erros, 'pessoas-' . $id) ?>
                    </div>
<?php   if ($atividade['descricao'] !== null && $atividade['descricao'] !== '') { ?>
                    <p class="opcao__nota opcao__largo"><?= htmlspecialchars($atividade['descricao']) ?></p>
<?php   } ?>
<?php } ?>
                  </div>
                </div>
<?php } ?>
              </div>
<?php } ?>
              </div>
            </fieldset>

            <div class="campo campo--largo">
              <label for="mensagem">Mensagem <span class="campo__nota">(opcional)</span></label>
              <textarea id="mensagem" name="mensagem" rows="4" maxlength="1000" placeholder="Vêm com crianças ou animais? Tem alguma pergunta?" <?= ariaErro($erros, 'mensagem') ?>><?= htmlspecialchars($dados['mensagem']) ?></textarea>
              <?= erroCampo($erros, 'mensagem') ?>
            </div>
            <div class="formulario__botoes">
              <button type="submit" class="botao">Enviar pedido</button>
            </div>
            <p class="formulario__aviso">O pedido não fica confirmado até respondermos com a disponibilidade.</p>
          </form>

          <aside class="contactos" aria-labelledby="titulo-contactos">
            <h2 id="titulo-contactos" class="visualmente-oculto">Contactos</h2>
            <dl>
              <dt>Morada</dt>
              <dd>Quinta de Santa Guilha<br>6290-329 Gouveia, Guarda</dd>
              <dt>Telefone</dt>
              <dd><a href="tel:+351900000000">+351 900 000 000</a></dd>
              <dt>Email</dt>
              <dd><a href="mailto:reservasquintadesantaguilha@gmail.com">reservasquintadesantaguilha@gmail.com</a></dd>
              <dt>Como chegar</dt>
              <dd>De carro, cerca de 3 horas desde Lisboa e 2 horas desde o Porto.</dd>
            </dl>
            <div class="contactos__mapa">
              <iframe class="mapa" src="https://www.google.com/maps?q=Quinta%20de%20Santa%20Guilha%2C%20Gouveia%2C%20Portugal&amp;ll=40.4855751%2C-7.599237&amp;z=17&amp;output=embed" title="Mapa da Quinta de Santa Guilha, em Gouveia" loading="lazy"></iframe>
              <a href="https://www.google.com/maps/place/Quinta+de+Santa+Guilha/@40.4855746,-7.6095367,15z/data=!3m1!4b1!4m6!3m5!1s0xd3cdbe5e22af1f5:0x988d49d3d70666bd!8m2!3d40.4855751!4d-7.599237!16s%2Fg%2F11zh8s72pn?hl=en-US&amp;entry=ttu&amp;g_ep=EgoyMDI2MTAyMC4wIKXMDSoASAFQAw%3D%3D">Abrir no mapa</a>
            </div>
          </aside>
        </div>
      </div>
    </div>
  </main>

<?php require __DIR__ . '/inc/rodape.php'; ?>
</body>
</html>
