<?php
function esPalindromo($texto) {
    // Pasar todo a minúsculas
    $texto = strtolower($texto);

    // Eliminar espacios en blanco
    $texto = str_replace(" ", "", $texto);

    // Dar vuelta el texto
    $reverso = strrev($texto);

    // Comparar original con el reverso
    return $texto === $reverso;
}

// Pruebas
var_dump(esPalindromo("Anita lava la tina")); // true
var_dump(esPalindromo("PHP")); // true
var_dump(esPalindromo("Hola mundo")); // false
?>
