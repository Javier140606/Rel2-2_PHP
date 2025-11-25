<?php
/*
Ejercicio 8: Búsqueda de un valor: Crea una función que reciba un array y un valor,
y devuelva true si el valor está en el array, o false si no lo está.
*/

function BuscarValor($array, $valor){
    foreach ($array as $elemento){
        if ($elemento == $valor)
            return true;
    }
            return false;
}

$array = [1, 2, 3];

echo "Buscando el 1 ";
var_dump(BuscarValor($array, 1));

echo "<br>Buscando el 2 ";
var_dump(BuscarValor($array, 2));

echo "<br>Buscando el 3 ";
var_dump(BuscarValor($array, 3));
?>