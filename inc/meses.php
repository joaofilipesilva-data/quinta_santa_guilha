<?php
// Nomes dos meses e a função que os escreve por extenso (reservar.php, ano-na-quinta.php e admin).

$nomesMeses = [1 => 'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho',
               'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];

// Escreve os meses por extenso: "9 10" dá "Setembro e outubro".
function textoMeses(string $meses, array $nomesMeses): string
{
    $numeros = explode(' ', $meses);
    if (count($numeros) === 12) {
        return 'Todo o ano';
    }
    $palavras = [];
    foreach ($numeros as $numero) {
        $palavras[] = mb_strtolower($nomesMeses[(int) $numero]);
    }
    $ultima = array_pop($palavras);
    $texto  = count($palavras) > 0 ? implode(', ', $palavras) . ' e ' . $ultima : $ultima;
    return mb_strtoupper(mb_substr($texto, 0, 1)) . mb_substr($texto, 1);
}
