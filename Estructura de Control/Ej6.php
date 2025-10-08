<?php
function contarMayoresYMenores($edades) {
    $mayores = 0;
    $menores = 0;

    foreach ($edades as $edad) {
        if ($edad >= 18) {
            $mayores++;
        } else {
            $menores++;
        }
    }

    echo "Mayores de edad: $mayores <br>";
    echo "Menores de edad: $menores <br>";
}

$listaEdades = [18, 19, 18, 25, 16, 30, 14, 20];
contarMayoresYMenores($listaEdades);
?>
