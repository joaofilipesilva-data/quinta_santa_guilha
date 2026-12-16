<?php
// Sem id cria uma atividade da quinta (INSERT); com ?id=3 edita-a (UPDATE).
// Os pacotes não se editam aqui: são fixos.
// Depois de gravar, faz PRG para atividades.php.

require __DIR__ . '/inc/so-admin.php';
require __DIR__ . '/../inc/meses.php';

$paginaAtual = 'atividades';

$nomesEpocas = ['inverno' => 'Inverno', 'primavera' => 'Primavera', 'verao' => 'Verão',
                'outono' => 'Outono', 'todo-o-ano' => 'Todo o ano'];

$campos    = ['codigo', 'nome', 'epoca', 'resumo', 'texto', 'levar'];
$dados     = array_fill_keys($campos, '');
$meses     = [];        // Meses escolhidos, como números.
$erros     = [];
$erroBd    = '';
$atividade = null;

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

// 1. Criar ou editar?
$aEditar = isset($_GET['id']);
// FILTER_VALIDATE_INT dá false se o id não for um inteiro positivo.
$id = $aEditar ? filter_var($_GET['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) : false;

try {
    require __DIR__ . '/../bd/ligacao.php';

    if ($aEditar && $id !== false) {
        // Só as atividades da quinta: um pacote dá "não encontrada".
        $consulta = $bd->prepare("SELECT * FROM atividades WHERE id = :id AND tipo = 'quinta'");
        $consulta->execute(['id' => $id]);
        $atividade = $consulta->fetch() ?: null;   // fetch() dá false se não houver linha.
    }
} catch (RuntimeException $e) {
    $erroBd = 'Não foi possível ler a base de dados. ' . $e->getMessage();
}

$naoEncontrada = ($aEditar && $erroBd === '' && $atividade === null);
if ($naoEncontrada) {
    http_response_code(404);
}
$mostrarFormulario = ($erroBd === '' && !$naoEncontrada);

// 2. Preencher ou gravar
if ($mostrarFormulario) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        // A editar, os campos vêm da base.
        if ($aEditar) {
            foreach ($campos as $campo) {
                $dados[$campo] = (string) ($atividade[$campo] ?? '');   // NULL passa a texto vazio.
            }
            $meses = [];
            foreach (explode(' ', $atividade['meses']) as $numero) {
                $meses[] = (int) $numero;
            }
        }
    } else {
        foreach ($campos as $campo) {
            $dados[$campo] = trim($_POST[$campo] ?? '');
        }

        if ($dados['codigo'] === '') {
            $erros['codigo'] = 'Indique o código.';
        } elseif (strlen($dados['codigo']) > 40) {
            $erros['codigo'] = 'O código tem no máximo 40 caracteres.';
        } elseif (!preg_match('/^[a-z0-9]+(-[a-z0-9]+)*$/', $dados['codigo'])) {
            $erros['codigo'] = 'Use só letras minúsculas sem acentos, algarismos e hífenes (ex.: apanha-da-uva).';
        }

        if ($dados['nome'] === '') {
            $erros['nome'] = 'Indique o nome.';
        } elseif (mb_strlen($dados['nome']) > 80) {
            $erros['nome'] = 'O nome tem no máximo 80 caracteres.';
        }

        // Só contam os meses de 1 a 12.
        $recebidos = is_array($_POST['meses'] ?? null) ? $_POST['meses'] : [];
        foreach ($recebidos as $valor) {
            $mes = filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 12]]);
            if ($mes !== false && !in_array($mes, $meses, true)) {
                $meses[] = $mes;
            }
        }
        sort($meses);
        if (count($meses) === 0) {
            $erros['meses'] = 'Escolha pelo menos um mês.';
        }

        if (!isset($nomesEpocas[$dados['epoca']])) {
            $erros['epoca'] = 'Escolha a época.';
        }

        if ($dados['resumo'] === '') {
            $erros['resumo'] = 'Indique o resumo.';
        } elseif (mb_strlen($dados['resumo']) > 200) {
            $erros['resumo'] = 'O resumo tem no máximo 200 caracteres.';
        }
        if ($dados['texto'] === '') {
            $erros['texto'] = 'Indique o texto.';
        } elseif (mb_strlen($dados['texto']) > 1500) {
            $erros['texto'] = 'O texto tem no máximo 1500 caracteres.';
        }
        if (mb_strlen($dados['levar']) > 200) {
            $erros['levar'] = 'O que levar tem no máximo 200 caracteres.';
        }

        if (count($erros) === 0) {
            $valores = [
                'codigo'    => $dados['codigo'],
                'nome'      => $dados['nome'],
                'meses'     => implode(' ', $meses),
                'epoca'     => $dados['epoca'],
                'resumo'    => $dados['resumo'],
                'texto'     => $dados['texto'],
                'levar'     => $dados['levar'] === '' ? null : $dados['levar'],
            ];
            try {
                if ($aEditar) {
                    $consulta = $bd->prepare(
                        'UPDATE atividades
                         SET codigo = :codigo, nome = :nome, meses = :meses, epoca = :epoca,
                             resumo = :resumo, texto = :texto, levar = :levar
                         WHERE id = :id'
                    );
                    $consulta->execute($valores + ['id' => $id]);
                    $_SESSION['flash'] = 'Atividade "' . $dados['nome'] . '" atualizada.';
                } else {
                    $consulta = $bd->prepare(
                        "INSERT INTO atividades (codigo, nome, meses, epoca, tipo, resumo, texto, levar)
                         VALUES (:codigo, :nome, :meses, :epoca, 'quinta', :resumo, :texto, :levar)"
                    );
                    $consulta->execute($valores);
                    $_SESSION['flash'] = 'Atividade "' . $dados['nome'] . '" criada. Já aparece no site.';
                }
                header('Location: atividades.php');
                exit;
            } catch (PDOException $e) {
                // Erro 23000: o código já existe (UNIQUE).
                if ($e->getCode() === '23000') {
                    $erros['codigo'] = 'Já existe uma atividade com o código "' . $dados['codigo'] . '".';
                } else {
                    $erroBd = 'Não foi possível gravar a atividade. ' . $e->getMessage();
                }
            }
        }
    }
}

$titulo = $naoEncontrada ? 'Atividade não encontrada' : ($aEditar ? 'Editar atividade' : 'Nova atividade');
// Envia para o mesmo endereço, para não perder o ?id=.
$destino = $aEditar ? 'editar-atividade.php?id=' . $id : 'editar-atividade.php';
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title><?= $titulo ?> · Admin | Quinta de Santa Guilha</title>
  <link rel="icon" href="../images/logo-96.png" type="image/png">
  <link rel="stylesheet" href="../css/base.css">
  <link rel="stylesheet" href="../css/admin.css">
</head>
<body class="admin">
  <a class="saltar" href="#conteudo">Saltar para o conteúdo</a>

<?php require __DIR__ . '/inc/menu.php'; ?>

  <main id="conteudo" class="contentor admin-conteudo">
    <p><a href="atividades.php">← Voltar às atividades</a></p>
    <h1><?= $titulo ?></h1>

<?php if ($naoEncontrada) { ?>
    <p>Não existe nenhuma atividade com este número. Pode ter sido apagada.</p>
<?php } ?>
<?php if ($erroBd !== '') { ?>
    <p class="aviso aviso--erro" role="alert"><?= htmlspecialchars($erroBd) ?></p>
<?php } elseif (count($erros) > 0) { ?>
    <p class="aviso aviso--erro" role="alert">A atividade não foi gravada. Corrija os campos assinalados.</p>
<?php } ?>

<?php if ($mostrarFormulario) { ?>
    <form action="<?= $destino ?>" method="post" class="cartao-admin formulario-admin" novalidate>
      <p class="formulario-admin__nota">Os campos com <span aria-hidden="true">*</span> são obrigatórios.</p>

      <div class="campo">
        <label for="nome">Nome <span class="campo__obrigatorio" aria-hidden="true">*</span></label>
        <input type="text" id="nome" name="nome" required maxlength="80"
               value="<?= htmlspecialchars($dados['nome']) ?>" <?= ariaErro($erros, 'nome') ?>>
        <?= erroCampo($erros, 'nome') ?>
      </div>

      <div class="campo">
        <label for="codigo">Código <span class="campo__obrigatorio" aria-hidden="true">*</span></label>
        <input type="text" id="codigo" name="codigo" required maxlength="40"
               pattern="[a-z0-9]+(-[a-z0-9]+)*" placeholder="apanha-da-uva" aria-describedby="ajuda-codigo<?= isset($erros['codigo']) ? ' erro-codigo' : '' ?>"
               value="<?= htmlspecialchars($dados['codigo']) ?>"<?= isset($erros['codigo']) ? ' aria-invalid="true"' : '' ?>>
        <p id="ajuda-codigo" class="campo__ajuda">Só letras minúsculas sem acentos, algarismos e hífenes.</p>
        <?= erroCampo($erros, 'codigo') ?>
      </div>

      <fieldset class="meses"<?= isset($erros['meses']) ? ' aria-describedby="erro-meses"' : '' ?>>
        <legend>Meses em que acontece <span class="campo__obrigatorio" aria-hidden="true">*</span></legend>
        <div class="meses__grelha">
<?php foreach ($nomesMeses as $numero => $nome) { ?>
          <label><input type="checkbox" name="meses[]" value="<?= $numero ?>"<?= in_array($numero, $meses, true) ? ' checked' : '' ?>> <?= $nome ?></label>
<?php } ?>
        </div>
        <?= erroCampo($erros, 'meses') ?>
      </fieldset>

      <div class="campo">
        <label for="epoca">Época <span class="campo__obrigatorio" aria-hidden="true">*</span></label>
        <select id="epoca" name="epoca" required <?= ariaErro($erros, 'epoca') ?>>
          <option value="">Escolha a época</option>
<?php foreach ($nomesEpocas as $valor => $nome) { ?>
          <option value="<?= $valor ?>"<?= $dados['epoca'] === $valor ? ' selected' : '' ?>><?= $nome ?></option>
<?php } ?>
        </select>
        <?= erroCampo($erros, 'epoca') ?>
      </div>

      <div class="campo">
        <label for="resumo">Resumo <span class="campo__obrigatorio" aria-hidden="true">*</span> <span class="campo__nota">(frase do cartão em O ano na quinta)</span></label>
        <input type="text" id="resumo" name="resumo" required maxlength="200"
               value="<?= htmlspecialchars($dados['resumo']) ?>" <?= ariaErro($erros, 'resumo') ?>>
        <?= erroCampo($erros, 'resumo') ?>
      </div>

      <div class="campo">
        <label for="texto">Texto de "Ver como é" <span class="campo__obrigatorio" aria-hidden="true">*</span> <span class="campo__nota">(cada linha é um parágrafo)</span></label>
        <textarea id="texto" name="texto" rows="5" required maxlength="1500" <?= ariaErro($erros, 'texto') ?>><?= htmlspecialchars($dados['texto']) ?></textarea>
        <?= erroCampo($erros, 'texto') ?>
      </div>

      <div class="campo">
        <label for="levar">O que levar <span class="campo__nota">(opcional)</span></label>
        <input type="text" id="levar" name="levar" maxlength="200"
               value="<?= htmlspecialchars($dados['levar']) ?>" <?= ariaErro($erros, 'levar') ?>>
        <?= erroCampo($erros, 'levar') ?>
      </div>

      <div class="formulario-admin__botoes">
        <button type="submit" class="botao"><?= $aEditar ? 'Guardar alterações' : 'Criar atividade' ?></button>
        <a href="atividades.php">Cancelar</a>
      </div>
    </form>
<?php } ?>
  </main>
</body>
</html>
