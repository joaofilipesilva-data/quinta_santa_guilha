<?php
// Liga à base de dados e deixa a variável $bd pronta a usar.
// Não escreve nada: cada página decide como mostrar os erros.

$ficheiroBD = __DIR__ . '/quinta.sqlite';

// Sem isto, o PDO criava um ficheiro vazio.
if (!file_exists($ficheiroBD)) {
    throw new RuntimeException('A base de dados ainda não foi criada. Corra: php bd/criar-bd.php');
}

$bd = new PDO('sqlite:' . $ficheiroBD);
$bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);       // Erros SQL passam a exceções.
$bd->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);  // Cada linha vem com os nomes das colunas.
$bd->exec('PRAGMA foreign_keys = ON');  // O SQLite só verifica as FOREIGN KEY se lho pedirmos.
