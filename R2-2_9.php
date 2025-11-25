<?php
/*
Ejercicio 9: Eliminar duplicados en un array: Dado un array, utiliza un bucle
para eliminar los valores duplicados.
*/

$numeros = [1, 2, 3, 1, 4, 5, 4];

$unicos = array_unique($numeros);

echo "Array Original: ";
print_r($numeros);

echo "<br>Array Unico: ";
print_r($unicos);
    
?>