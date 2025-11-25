<?php
/*
Ejercicio 2: Encontrar el número máximo y mínimo: Utiliza un bucle para encontrar
el número más grande y más pequeño de un array de enteros.
*/

$array = [10, 20, 5, 50, 1, 30];
$max = $array[0];
$min = $array[0];

foreach($array as $num){
    if($min > $num){
        $min = $num;
    }

    if($max < $num){
        $max = $num;
    }
} 

echo "Mínimo: $min. Maximo: $max.";

?>