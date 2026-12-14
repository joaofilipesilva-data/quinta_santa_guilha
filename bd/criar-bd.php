<?php
// Cria a base bd/quinta.sqlite a partir dos ficheiros SQL (corre-se no terminal, ver README).
// Atenção: apaga tudo e repõe só os dados iniciais.

$ficheiroBD = __DIR__ . '/quinta.sqlite';

try {
    // Se o ficheiro não existir, o SQLite cria-o.
    $bd = new PDO('sqlite:' . $ficheiroBD);
    $bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $bd->exec('PRAGMA foreign_keys = ON');

    // exec() aceita vários comandos SQL separados por ponto e vírgula.
    $bd->exec(file_get_contents(__DIR__ . '/esquema.sql'));
    $bd->exec(file_get_contents(__DIR__ . '/dados.sql'));

    // Contar o que ficou em cada tabela, para confirmar.
    $atividades = $bd->query('SELECT COUNT(*) FROM atividades')->fetchColumn();
    $reservas   = $bd->query('SELECT COUNT(*) FROM reservas')->fetchColumn();
    $escolhas   = $bd->query('SELECT COUNT(*) FROM reserva_atividades')->fetchColumn();

    $mensagem = "Base de dados criada: $atividades atividades, $reservas reservas e $escolhas atividades pedidas.";
} catch (PDOException $erro) {
    http_response_code(500);
    $mensagem = 'Erro ao criar a base de dados: ' . $erro->getMessage();
}

// No terminal mostra texto simples; no browser, uma página mínima.
if (PHP_SAPI === 'cli') {
    echo $mensagem . PHP_EOL;
} else {
    echo '<!DOCTYPE html><meta charset="utf-8"><title>Criar base de dados</title>';
    echo '<p>' . htmlspecialchars($mensagem) . '</p>';
}
