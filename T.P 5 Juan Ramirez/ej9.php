<?php
$monto = "";
$porcentaje = "";
$propina = 0;
$total = 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $monto = floatval($_POST["monto"]);
    $porcentaje = floatval($_POST["porcentaje"]);

    $propina = $monto * ($porcentaje / 100);
    $total = $monto + $propina;
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Calculadora de Propinas</title>
</head>
<body>
  <h2>Calculadora de Propinas</h2>
  <form method="post">
    <label>Monto de la cuenta ($):</label>
    <input type="number" step="0.01" name="monto" value="<?= htmlspecialchars($monto) ?>" required><br><br>

    <label>Porcentaje de propina (%):</label>
    <input type="number" step="0.01" name="porcentaje" value="<?= htmlspecialchars($porcentaje) ?>" required><br><br>

    <button type="submit">Calcular</button>
  </form>

  <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
    <h3>Resultado:</h3>
    <p>Propina: $<?= number_format($propina, 2, ",", ".") ?></p>
    <p>Total a pagar: $<?= number_format($total, 2, ",", ".") ?></p>
  <?php endif; ?>
</body>
</html>
