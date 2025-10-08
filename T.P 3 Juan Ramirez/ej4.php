<?php
$numeros = array();
for ($i = 0; $i < 10; $i++) {
    $numeros[] = rand(1, 100);
}

echo "Números generados: " . implode(", ", $numeros) . "<br>";

echo "Números pares: ";
foreach ($numeros as $n) {
    if ($n % 2 == 0) {
        echo $n . " ";
    }
}
echo "<br>";

echo "Mayor: " . max($numeros) . "<br>";
echo "Menor: " . min($numeros) . "<br>";
?>
