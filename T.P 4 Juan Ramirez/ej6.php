<?php
function convertirADolares($pesos) {
    $tasa = 1000; // Ejemplo: 1 USD = 1000 ARS
    return $pesos / $tasa;
}

function convertirAEuros($pesos) {
    $tasa = 1100; // Ejemplo: 1 EUR = 1100 ARS
    return $pesos / $tasa;
}

$resultado = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $monto = floatval($_POST["monto"]);

    $dolares = convertirADolares($monto);
    $euros   = convertirAEuros($monto);

    $resultado = "
        <p>Pesos ingresados: $monto ARS</p>
        <p>Equivalente en dólares: " . number_format($dolares, 2) . " USD</p>
        <p>Equivalente en euros: " . number_format($euros, 2) . " EUR</p>
    ";
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Conversor de Monedas</title>
</head>
<body>
  <h2>Conversor de Pesos a Dólares y Euros</h2>
  <form method="post">
    <label>Monto en pesos:</label>
    <input type="number" step="0.01" name="monto" required>
    <button type="submit">Convertir</button>
  </form>

  <hr>
  <?= $resultado ?>
</body>
</html>
