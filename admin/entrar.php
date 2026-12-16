<?php
// Login: se o email e a palavra-passe estiverem certos, guarda o admin na sessão.

require __DIR__ . '/config.php';
require __DIR__ . '/inc/sessao.php';

if (!empty($_SESSION['admin'])) {
    header('Location: index.php');
    exit;
}

$email = '';
$erro  = '';
$aviso = isset($_GET['saiu']) ? 'Sessão terminada.' : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $passe = $_POST['palavra_passe'] ?? ''; // A palavra-passe não leva trim: os espaços contam.

    if ($email === '' || $passe === '') {
        $erro = 'Preencha o email e a palavra-passe.';
    } elseif (strtolower($email) !== ADMIN_EMAIL || !password_verify($passe, ADMIN_PASSE)) {
        // Mensagem igual para os dois casos: não revela se o email existe.
        $erro = 'Email ou palavra-passe incorretos.';
    } else {
        // Novo id de sessão depois do login, para um id antigo deixar de servir.
        session_regenerate_id(true);
        $_SESSION['admin'] = ADMIN_EMAIL;
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>Entrar · Admin | Quinta de Santa Guilha</title>
  <link rel="icon" href="../images/logo-96.png" type="image/png">
  <link rel="stylesheet" href="../css/base.css">
  <link rel="stylesheet" href="../css/admin.css">
</head>
<body class="admin admin--entrar">
  <main id="conteudo" class="entrar">
    <h1>Administração</h1>
    <p class="entrar__subtitulo">Quinta de Santa Guilha · acesso reservado</p>

<?php if ($aviso !== '') { ?>
    <p class="aviso aviso--sucesso" role="status"><?= htmlspecialchars($aviso) ?></p>
<?php } ?>

    <form action="entrar.php" method="post" class="cartao-admin">
      <div class="campo">
        <label for="email">Email <span class="campo__obrigatorio" aria-hidden="true">*</span></label>
        <input type="email" id="email" name="email" required autocomplete="username"
               value="<?= htmlspecialchars($email) ?>"<?= $erro !== '' ? ' aria-invalid="true" aria-describedby="erro-entrar"' : '' ?>>
      </div>
      <div class="campo">
        <label for="palavra_passe">Palavra-passe <span class="campo__obrigatorio" aria-hidden="true">*</span></label>
        <input type="password" id="palavra_passe" name="palavra_passe" required autocomplete="current-password"<?= $erro !== '' ? ' aria-invalid="true" aria-describedby="erro-entrar"' : '' ?>>
      </div>

<?php if ($erro !== '') { ?>
      <p id="erro-entrar" class="aviso aviso--erro" role="alert"><?= htmlspecialchars($erro) ?></p>
<?php } ?>

      <button type="submit" class="botao">Entrar</button>
    </form>
    <p><a href="../index.php">← Voltar ao site</a></p>
  </main>
</body>
</html>
