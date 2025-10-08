<?php
// Array con temperaturas promedio de 12 meses (ejemplo en °C)
$temperaturas = [28, 27, 24, 20, 16, 12, 10, 11, 15, 18, 22, 26];

// Nombres de los meses
$meses = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
          "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];

// Calcular valores
$maxTemp = max($temperaturas);
$minTemp = min($temperaturas);

$mesMax = $meses[array_search($maxTemp, $temperaturas)];
$mesMin = $meses[array_search($minTemp, $temperaturas)];

$promedio = array_sum($temperaturas) / count($temperaturas);

// Mostrar resultados
echo "<h3>Analizador de Clima</h3>";
echo "Temperatura máxima: $maxTemp °C en <b>$mesMax</b><br>";
echo "Temperatura mínima: $minTemp °C en <b>$mesMin</b><br>";
echo "Promedio anual: " . number_format($promedio, 2) . " °C<br>";
?>
