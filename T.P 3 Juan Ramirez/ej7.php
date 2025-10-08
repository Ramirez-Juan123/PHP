<?php
function validarEmail($email) {
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return true;
    } else {
        return false;
    }
}

$emails = [
    "Juancito@gmail.com",
    "Juancito.gmail",
    "Gordis@gmail.com@",
    "correo@correo@.com.com",
    "Correo@gmail.com"
];

foreach ($emails as $email) {
    if (validarEmail($email)) {
        echo "El email '$email' es válido.<br>";
    } else {
        echo "El email '$email' NO es válido.<br>";
    }
}
?>
