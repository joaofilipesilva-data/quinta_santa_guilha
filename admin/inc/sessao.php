<?php
// Sessão do admin, separada da da página Reservar: cookie próprio, só para a pasta admin/.
// httponly: o JavaScript não lê o cookie. samesite Lax: não vai em formulários de outros sites.

$caminhoAdmin = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/';

session_name('quinta_admin');
session_set_cookie_params([
    'path'     => $caminhoAdmin,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();
