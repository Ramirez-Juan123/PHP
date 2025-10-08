<?php
// Generar array con 10 números aleatorios
$numeros = [];
for ($i = 0; $i < 10; $i++) {
    $numeros[] = rand(1, 100);
}

// Mostrar array original
echo "<h3>Array original:</h3>";
echo implode(" - ", $numeros);

// Ordenamiento manual (burbuja)
$n = count($numeros);
for ($i = 0; $i < $n - 1; $i++) {
    for ($j = 0; $j < $n - $i - 1; $j++) {
        if ($numeros[$j] > $numeros[$j + 1]) {
            // Intercambiar valores
            $temp = $numeros[$j];
            $numeros[$j] = $numeros[$j + 1];
            $numeros[$j + 1] = $temp;
        }
    }
}

// Mostrar array ordenado
echo "<h3>Array ordenado:</h3>";
echo implode(" - ", $numeros);
?>
