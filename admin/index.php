<?php
// Lista os pedidos, com filtro por estado, e muda o estado de cada um.
// Não deixa confirmar um pedido nas noites de outra reserva confirmada.

require __DIR__ . '/inc/so-admin.php';

$paginaAtual = 'pedidos';

$estados = ['pendente' => 'Pendente', 'confirmada' => 'Confirmada', 'recusada' => 'Recusada'];
$acoes   = ['confirmada' => 'Confirmar', 'recusada' => 'Recusar', 'pendente' => 'Pôr pendente'];
$pedidos = [];
$erroBd  = '';

// Um estado desconhecido no endereço mostra todos.
$filtro = $_GET['estado'] ?? '';
if (!isset($estados[$filtro])) {
    $filtro = '';
}

// "2026-12-20" passa a "20/12/2026".
function dataPt(string $data): string
{
    return date('d/m/Y', strtotime($data));
}

// Noites entre a chegada e a partida: a noite da partida não conta.
// Um dia tem 86400 segundos; o round acerta os dias da mudança de hora.
function contarNoites(string $chegada, string $partida): int
{
    return (int) round((strtotime($partida) - strtotime($chegada)) / 86400);
}

try {
    require __DIR__ . '/../bd/ligacao.php';
} catch (RuntimeException $e) {
    $erroBd = $e->getMessage();
}

// 1. Ações (só POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $erroBd === '') {
    $acao   = $_POST['acao'] ?? '';
    $id     = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $novo   = $_POST['estado'] ?? '';
    $voltar = $_POST['filtro'] ?? '';   // Para voltar à mesma lista filtrada.

    if ($acao === 'estado') {
        try {
            $pedido = false;
            if ($id !== false) {
                $consulta = $bd->prepare('SELECT id, nome, chegada, partida, estado FROM reservas WHERE id = :id');
                $consulta->execute(['id' => $id]);
                $pedido = $consulta->fetch();
            }

            if ($pedido === false) {
                $_SESSION['flash_erro'] = 'Pedido não encontrado.';
            } elseif (!isset($estados[$novo])) {
                $_SESSION['flash_erro'] = 'Estado desconhecido.';
            } else {
                $ocupado = false;
                if ($novo === 'confirmada') {
                    // Sobrepõem-se se uma chega antes de a outra partir (sem contar o próprio pedido).
                    $consulta = $bd->prepare(
                        "SELECT COUNT(*) FROM reservas
                         WHERE estado = 'confirmada' AND id <> :id
                           AND chegada < :partida AND partida > :chegada"
                    );
                    $consulta->execute(['id' => $id, 'chegada' => $pedido['chegada'], 'partida' => $pedido['partida']]);
                    $ocupado = $consulta->fetchColumn() > 0;
                }

                if ($ocupado) {
                    $_SESSION['flash_erro'] = 'Não é possível confirmar o pedido n.º ' . $id
                        . ': já há outra reserva confirmada nessas noites.';
                } else {
                    $consulta = $bd->prepare('UPDATE reservas SET estado = :estado WHERE id = :id');
                    $consulta->execute(['estado' => $novo, 'id' => $id]);
                    $_SESSION['flash'] = 'Pedido n.º ' . $id . ' de ' . $pedido['nome']
                        . ' passou a "' . mb_strtolower($estados[$novo]) . '".';
                }
            }
        } catch (PDOException $e) {
            $_SESSION['flash_erro'] = 'Não foi possível mudar o estado. ' . $e->getMessage();
        }
    }

    // PRG: recarregar a página não repete a ação.
    header('Location: index.php' . (isset($estados[$voltar]) ? '?estado=' . $voltar : ''));
    exit;
}

// 2. Mensagens do PRG: lêem-se e apagam-se
$flash     = $_SESSION['flash'] ?? '';
$flashErro = $_SESSION['flash_erro'] ?? '';
unset($_SESSION['flash'], $_SESSION['flash_erro']);

// 3. Lista
// LEFT JOIN: aparecem também os pedidos sem atividades.
// GROUP_CONCAT junta as atividades de cada pedido num só texto.
if ($erroBd === '') {
    try {
        $sql = "SELECT r.*,
                       GROUP_CONCAT(a.nome || ' (' || strftime('%d/%m', ra.dia) || ')', ', ') AS atividades
                FROM reservas r
                LEFT JOIN reserva_atividades ra ON ra.reserva_id = r.id
                LEFT JOIN atividades a ON a.id = ra.atividade_id";
        if ($filtro !== '') {
            $sql .= ' WHERE r.estado = :estado';
        }
        // Do último pedido para o primeiro.
        $sql .= ' GROUP BY r.id ORDER BY r.id DESC';

        $consulta = $bd->prepare($sql);
        $consulta->execute($filtro !== '' ? ['estado' => $filtro] : []);
        $pedidos = $consulta->fetchAll();
    } catch (PDOException $e) {
        $erroBd = 'Não foi possível ler os pedidos. ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>Pedidos · Admin | Quinta de Santa Guilha</title>
  <link rel="icon" href="../images/logo-96.png" type="image/png">
  <link rel="stylesheet" href="../css/base.css">
  <link rel="stylesheet" href="../css/admin.css">
</head>
<body class="admin">
  <a class="saltar" href="#conteudo">Saltar para o conteúdo</a>

<?php require __DIR__ . '/inc/menu.php'; ?>

  <main id="conteudo" class="contentor admin-conteudo">
    <h1>Pedidos de reserva</h1>

<?php if ($flash !== '') { ?>
    <p class="aviso aviso--sucesso" role="status"><?= htmlspecialchars($flash) ?></p>
<?php } ?>
<?php if ($flashErro !== '') { ?>
    <p class="aviso aviso--erro" role="alert"><?= htmlspecialchars($flashErro) ?></p>
<?php } ?>
<?php if ($erroBd !== '') { ?>
    <p class="aviso aviso--erro" role="alert"><?= htmlspecialchars($erroBd) ?></p>
<?php } ?>

    <nav aria-label="Filtrar por estado">
      <ul class="filtro">
        <li><a href="index.php"<?= $filtro === '' ? ' aria-current="page"' : '' ?>>Todos</a></li>
<?php foreach ($estados as $valor => $nome) { ?>
        <li><a href="index.php?estado=<?= $valor ?>"<?= $filtro === $valor ? ' aria-current="page"' : '' ?>><?= $nome ?></a></li>
<?php } ?>
      </ul>
    </nav>

<?php if ($erroBd === '' && count($pedidos) === 0) { ?>
    <p>Não há pedidos<?= $filtro !== '' ? ' neste estado' : '' ?>.</p>
<?php } elseif (count($pedidos) > 0) { ?>
    <div class="tabela-contentor">
      <table class="tabela">
        <caption class="visualmente-oculto">Pedidos de reserva, por data de chegada</caption>
        <thead>
          <tr>
            <th scope="col">N.º</th>
            <th scope="col">Hóspede</th>
            <th scope="col">Estadia</th>
            <th scope="col">Pessoas</th>
            <th scope="col">Atividades</th>
            <th scope="col">Estado</th>
            <th scope="col">Ações</th>
          </tr>
        </thead>
        <tbody>
<?php foreach ($pedidos as $pedido) { ?>
          <tr>
            <td><?= $pedido['id'] ?></td>
            <td>
              <strong><?= htmlspecialchars($pedido['nome']) ?></strong><br>
              <a href="mailto:<?= htmlspecialchars($pedido['email']) ?>"><?= htmlspecialchars($pedido['email']) ?></a>
<?php   if ($pedido['telefone'] !== null) { ?>
              <br><?= htmlspecialchars($pedido['telefone']) ?>
<?php   } ?>
<?php   if ($pedido['mensagem'] !== null) { ?>
              <p class="tabela__mensagem">“<?= htmlspecialchars($pedido['mensagem']) ?>”</p>
<?php   } ?>
            </td>
            <td><?= dataPt($pedido['chegada']) ?> a <?= dataPt($pedido['partida']) ?><br>
<?php   $noites = contarNoites($pedido['chegada'], $pedido['partida']); ?>
              <?= $noites ?> <?= $noites === 1 ? 'noite' : 'noites' ?></td>
            <td><?= $pedido['hospedes'] ?> <?= $pedido['hospedes'] == 1 ? 'adulto' : 'adultos' ?><?php if ($pedido['criancas'] > 0) { ?> + <?= $pedido['criancas'] ?> <?= $pedido['criancas'] == 1 ? 'criança' : 'crianças' ?><?php } ?></td>
            <td><?= $pedido['atividades'] !== null ? htmlspecialchars($pedido['atividades']) : '—' ?></td>
            <td><span class="estado estado--<?= $pedido['estado'] ?>"><?= $estados[$pedido['estado']] ?></span></td>
            <td>
              <div class="tabela__acoes">
<?php   // Um botão para cada estado, menos o estado em que o pedido já está.
        foreach ($acoes as $valor => $texto) {
            if ($valor === $pedido['estado']) {
                continue;
            } ?>
                <form action="index.php" method="post">
                  <input type="hidden" name="acao" value="estado">
                  <input type="hidden" name="id" value="<?= $pedido['id'] ?>">
                  <input type="hidden" name="estado" value="<?= $valor ?>">
                  <input type="hidden" name="filtro" value="<?= $filtro ?>">
                  <button type="submit" class="botao botao--pequeno<?= $valor === 'confirmada' ? '' : ' botao--contorno' ?>"><?= $texto ?><span class="visualmente-oculto"> o pedido n.º <?= $pedido['id'] ?></span></button>
                </form>
<?php   } ?>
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
