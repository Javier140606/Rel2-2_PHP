<?php
/*
Ejercicio 7: Promedio de valores: Calcula el promedio de los valores de un array.
*/
$array = [5, 10, 15, 20, 25];
$suma = 0;
$contador = 0;

foreach($array as $patata){
    $suma += $patata;
    $contador++;
}

$promedio = $suma / $contador;

echo "$promedio ";

?>