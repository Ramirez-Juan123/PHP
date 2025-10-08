<?php
function generarPassword($longitud) {
    $caracteres = "abcdefghijklmnopqrstuvwxyz".
                  "ABCDEFGHIJKLMNOPQRSTUVWXYZ".
                  "0123456789".
                  "!@#$%^&*()-_=+[]{};:,.<>?";

    $password = "";
    $ultimoChar = "";

    for ($i = 0; $i < $longitud; $i++) {
        do {
            $char = $caracteres[random_int(0, strlen($caracteres) - 1)];
        } while ($char === $ultimoChar); // evitar repetidos consecutivos

        $password .= $char;
        $ultimoChar = $char;
    }

    return $password;
}

// Pruebas
echo "Password de 8:  " . generarPassword(8) . "<br>";
echo "Password de 12: " . generarPassword(12) . "<br>";
echo "Password de 16: " . generarPassword(16) . "<br>";
?>
