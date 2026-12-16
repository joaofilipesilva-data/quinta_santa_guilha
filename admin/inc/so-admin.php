<?php
// No topo das páginas protegidas: sem sessão de admin, vai para entrar.php.
// Sem o exit, a página era enviada na mesma.

require __DIR__ . '/sessao.php';

if (empty($_SESSION['admin'])) {
    header('Location: entrar.php');
    exit;
}
