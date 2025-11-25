<?php
/*
Ejercicio 11: Imprimir los valores de un array asociativo de productos y precios.
Dado un array asociativo, imprime todos los productos y sus respectivos precios.
*/

$productos = [
    "Camiseta" => 20,
    "Pantalón" => 35,
    "Zapatos" => 50
];

foreach ($productos as $producto => $precio) {
    
    echo "Producto: $producto, Precio: $precio €<br>";
}

?>