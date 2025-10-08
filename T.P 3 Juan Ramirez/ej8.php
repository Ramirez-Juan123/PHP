<?php
function celsiusAFahrenheit($c) {
    return ($c * 9/5) + 32;
}

function celsiusAKelvin($c) {
    return $c + 273.15;
}

$celsius = 25;

$fahrenheit = celsiusAFahrenheit($celsius);
$kelvin = celsiusAKelvin($celsius);

echo "$celsius °C equivalen a $fahrenheit °F y $kelvin K.";
?>
