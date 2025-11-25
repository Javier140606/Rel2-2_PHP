<?php
/*
Ejercicio 10: Array asociativo de frecuencia: Dado un array de palabras, crea un
array asociativo que cuente cuántas veces aparece cada palabra.
*/

$palabras = ["gato", "perro", "gato", "pez"];
$frecuencias = [];

foreach ($palabras as $palabra){
    if (isset($frecuencias[$palabra])){
        $frecuencias[$palabra]++;
}

else {
    $frecuencias[$palabra] = 1;
}
}

print_r($frecuencias);
?>