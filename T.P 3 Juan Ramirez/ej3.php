<?php
$frase = "Programar en PHP es divertido";

echo "Longitud: " . strlen($frase) . "<br>";

echo "Cantidad de 'e': " . substr_count($frase, "e") . "<br>";

echo "Invertida: " . strrev($frase) . "<br>";

echo "Mayúsculas: " . strtoupper($frase) . "<br>";
?>
