<?php
/*
Ejercicio 3: Imprimir elementos pares: Dado un array de números, imprime solo los
números pares.
*/

$array = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];

foreach ($array as $num){
    if($num % 2 == 0){
        echo "$num ";
    }
}
?>