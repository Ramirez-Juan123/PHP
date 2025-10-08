<?php
$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $decimal = intval($_POST["decimal"]);

    $binario = decbin($decimal);   // decimal → binario
    $octal   = decoct($decimal);   // decimal → octal
    $hex     = dechex($decimal);   // decimal → hexadecimal

    $resultado = "
        <p>Decimal: $decimal</p>
        <p>Binario: $binario</p>
        <p>Octal: $octal</p>
        <p>Hexadecimal: " . strtoupper($hex) . "</p>
    ";
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Conversor de Sistemas Numéricos</title>
</head>
<body>
  <h2>Conversor de Decimal a Binario, Octal y Hexadecimal</h2>
  <form method="post">
    <label>Ingrese un número decimal:</label>
    <input type="number" name="decimal" required>
    <button type="submit">Convertir</button>
  </form>

  <hr>
  <?= $resultado ?>
</body>
</html>
