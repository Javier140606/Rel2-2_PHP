<?php
/*
Ejercicio 12: Acceder a los valores de un array asociativo anidado: Dado un array
asociativo que contiene información sobre varias personas, accede al nombre y la
edad de cada persona.
*/

$personas = [
    "persona1" => ["nombre" => "Juan", "edad" => 25],
    "persona2" => ["nombre" => "Ana", "edad" => 30]
];

foreach ($personas as $clavePersona => $datosPersona) {
    
    echo "--- ID: " . $clavePersona . " ---<br>"; 
    
    foreach ($datosPersona as $claveDato => $valorDato) {
        
        echo " &nbsp; &nbsp; " . $claveDato . ": " . $valorDato . "<br>";
    }
}
?>