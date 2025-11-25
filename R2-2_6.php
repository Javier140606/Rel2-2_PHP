<?php
/*
Ejercicio 6: Contar elementos mayores que un número: Dado un array de números,
cuenta cuántos son mayores que 5.
*/

$array = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
$contador = 0;

foreach($array as $patata){
    if ($patata > 5){
        $contador++;
    }
}
echo "$contador";
?>