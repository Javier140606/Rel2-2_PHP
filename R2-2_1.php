<?php
/*
Ejercicio 1: Suma de elementos de un array. Crea un array de números enteros y
utiliza un bucle para sumar todos los elementos.
*/

$array_numeros = [10, 20, 30, 40];

$suma = 0;

foreach ($array_numeros as $num){
    $suma += $num;
}

echo $suma;

?>