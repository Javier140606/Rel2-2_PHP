<?php
/*
Ejercicio 5: Concatenar valores de un array: Dado un array de strings, utiliza un
bucle para concatenar todos los valores en una sola variable de tipo cadena de texto.
*/

$array = ["Mesa", "Silla", "Ordenador"];

$lista = "";

foreach($array as $strings){
    $lista .= $strings;
}

echo $lista;
?>