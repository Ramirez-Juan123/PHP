<?php
function esParOImpar($numero) {
    if ($numero % 2 == 0) {
        return "Par";
    } else {
        return "Impar";
    }
}

$numero = 3;
echo "El número $numero es " . esParOImpar($numero);
?>
