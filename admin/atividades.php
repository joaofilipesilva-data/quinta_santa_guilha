<?php
// Lista, arquiva e reativa as atividades da quinta (criar e editar é em editar-atividade.php).
// Os pacotes não aparecem: são fixos e não se editam no admin.
// Arquivar em vez de apagar: a atividade deixa de aparecer no site,
// mas os pedidos antigos continuam a mostrá-la.

require __DIR__ . '/inc/so-admin.php';

$paginaAtual = 'atividades';

$nomesMeses  = [1 => 'Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
$nomesEpocas = ['inverno' => 'Inverno', 'primavera' => 'Primavera', 'verao' => 'Verão',
                'outono' => 'Outono', 'todo-o-ano' => 'Todo o ano'];

$atividades = [];
$erroBd     = '';

try {
    require __DIR__ . '/../bd/ligacao.php';
} catch (RuntimeException $e) {
    $erroBd = $e->getMessage();
}

// 1. Ações (só POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $erroBd === '') {
    $acao = $_POST['acao'] ?? '';
    $id   = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if ($acao === 'arquivar' || $acao === 'reativar') {
        $atividade = false;
        try {
            // Buscar o nome antes de mudar, para a mensagem.
            if ($id !== false) {
                $consulta = $bd->prepare("SELECT nome FROM atividades WHERE id = :id AND tipo = 'quinta'");
                $consulta->execute(['id' => $id]);
                $atividade = $consulta->fetch();
            }

            if ($atividade === false) {
                $_SESSION['flash_erro'] = 'Atividade não encontrada.';
            } elseif ($acao === 'arquivar') {
                // Guarda a data em que foi arquivada.
                $consulta = $bd->prepare("UPDATE atividades SET arquivada_em = datetime('now', 'localtime') WHERE id = :id");
                $consulta->execute(['id' => $id]);
                $_SESSION['flash'] = 'Atividade "' . $atividade['nome'] . '" arquivada. Deixa de aparecer no site.';
            } else {
                $consulta = $bd->prepare('UPDATE atividades SET arquivada_em = NULL WHERE id = :id');
                $consulta->execute(['id' => $id]);
                $_SESSION['flash'] = 'Atividade "' . $atividade['nome'] . '" reativada. Volta a aparecer no site.';
            }
        } catch (PDOException $e) {
            $_SESSION['flash_erro'] = 'Não foi possível mudar a atividade. ' . $e->getMessage();
        }
    }

    header('Location: atividades.php');
    exit;
}

// 2. Mensagens do PRG
$flash     = $_SESSION['flash'] ?? '';
$flashErro = $_SESSION['flash_erro'] ?? '';
unset($_SESSION['flash'], $_SESSION['flash_erro']);

// 3. Lista, com o número de pedidos de cada atividade
// LEFT JOIN: as atividades nunca pedidas aparecem com 0.
// As ativas primeiro e as arquivadas no fim.
if ($erroBd === '') {
    try {
        $atividades = $bd->query(
            "SELECT a.*, COUNT(ra.id) AS total_pedidos
             FROM atividades a
             LEFT JOIN reserva_atividades ra ON ra.atividade_id = a.id
             WHERE a.tipo = 'quinta'
             GROUP BY a.id
             ORDER BY a.arquivada_em IS NOT NULL, a.nome"
        )->fetchAll();
    } catch (PDOException $e) {
        $erroBd = 'Não foi possível ler as atividades. ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>Atividades · Admin | Quinta de Santa Guilha</title>
  <link rel="icon" href="../images/logo-96.png" type="image/png">
  <link rel="stylesheet" href="../css/base.css">
  <link rel="stylesheet" href="../css/admin.css">
</head>
<body class="admin">
  <a class="saltar" href="#conteudo">Saltar para o conteúdo</a>

<?php require __DIR__ . '/inc/menu.php'; ?>

  <main id="conteudo" class="contentor admin-conteudo">
    <div class="admin-conteudo__cabeca">
      <h1>Atividades</h1>
      <a class="botao" href="editar-atividade.php">+ Nova atividade</a>
    </div>
    <p class="admin-conteudo__nota">As atividades aparecem em O ano na quinta e no formulário de reserva. As arquivadas deixam de aparecer no site, mas continuam nos pedidos antigos. Os pacotes extra estão escritos à mão no código.</p>

<?php if ($flash !== '') { ?>
    <p class="aviso aviso--sucesso" role="status"><?= htmlspecialchars($flash) ?></p>
<?php } ?>
<?php if ($flashErro !== '') { ?>
    <p class="aviso aviso--erro" role="alert"><?= htmlspecialchars($flashErro) ?></p>
<?php } ?>
<?php if ($erroBd !== '') { ?>
    <p class="aviso aviso--erro" role="alert"><?= htmlspecialchars($erroBd) ?></p>
<?php } ?>

<?php if (count($atividades) > 0) { ?>
    <div class="tabela-contentor">
      <table class="tabela">
        <caption class="visualmente-oculto">Atividades da quinta</caption>
        <thead>
          <tr>
            <th scope="col">Nome</th>
            <th scope="col">Código</th>
            <th scope="col">Meses</th>
            <th scope="col">Época</th>
            <th scope="col">Pedidos</th>
            <th scope="col">Estado</th>
            <th scope="col">Ações</th>
          </tr>
        </thead>
        <tbody>
<?php foreach ($atividades as $atividade) {
        $arquivada = $atividade['arquivada_em'] !== null; ?>
          <tr<?= $arquivada ? ' class="tabela__linha--arquivada"' : '' ?>>
            <td><strong><?= htmlspecialchars($atividade['nome']) ?></strong></td>
            <td><code><?= htmlspecialchars($atividade['codigo']) ?></code></td>
<?php   // "9 10" passa a "Set, Out".
        $meses = [];
        foreach (explode(' ', $atividade['meses']) as $numero) {
            $meses[] = $nomesMeses[(int) $numero];
        } ?>
            <td><?= count($meses) === 12 ? 'Todo o ano' : implode(', ', $meses) ?></td>
            <td><?= $nomesEpocas[$atividade['epoca']] ?></td>
            <td><?= $atividade['total_pedidos'] ?></td>
            <td><span class="estado estado--<?= $arquivada ? 'arquivada' : 'ativa' ?>"><?= $arquivada ? 'Arquivada' : 'Ativa' ?></span></td>
            <td>
              <div class="tabela__acoes">
                <a class="botao botao--pequeno botao--contorno" href="editar-atividade.php?id=<?= $atividade['id'] ?>">Editar<span class="visualmente-oculto"> <?= htmlspecialchars($atividade['nome']) ?></span></a>
                <form action="atividades.php" method="post">
                  <input type="hidden" name="acao" value="<?= $arquivada ? 'reativar' : 'arquivar' ?>">
                  <input type="hidden" name="id" value="<?= $atividade['id'] ?>">
                  <button type="submit" class="botao botao--pequeno <?= $arquivada ? 'botao--contorno' : 'botao--perigo' ?>"><?= $arquivada ? 'Reativar' : 'Arquivar' ?><span class="visualmente-oculto"> <?= htmlspecialchars($atividade['nome']) ?></span></button>
                </form>
              </div>
            </td>
          </tr>
<?php } ?>
        </tbody>
      </table>
    </div>
<?php } ?>
  </main>
</body>
</html>
