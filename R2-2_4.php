<?php
/*
Ejercicio 4: Genera un array de 10 números consecutivos a partir de un número dado.
*/

$array = [];
$numero = 10;

for($i=0;$i<=9;$i++){
    $array[] = $numero + $i;
}

foreach($array as $patata){
    echo "$patata<br>";
}

?>