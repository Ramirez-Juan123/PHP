<?php
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $peso = floatval($_POST["peso"]);
    $altura = floatval($_POST["altura"]);

    if ($peso > 0 && $altura > 0) {
        $imc = $peso / ($altura * $altura);

        if ($imc < 18.5) {
            $categoria = "Bajo peso";
        } elseif ($imc < 25) {
            $categoria = "Normal";
        } elseif ($imc < 30) {
            $categoria = "Sobrepeso";
        } else {
            $categoria = "Obesidad";
        }

        $mensaje = "
            <p>Tu IMC es: <b>" . number_format($imc, 2) . "</b></p>
            <p>Categoría: <b>$categoria</b></p>
        ";
    } else {
        $mensaje = "<p style='color:red'>⚠️ Ingrese valores válidos de peso y altura.</p>";
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Calculadora de IMC</title>
</head>
<body>
  <h2>Calculadora de Índice de Masa Corporal (IMC)</h2>
  <form method="post">
    <label>Peso (kg):</label>
    <input type="number" step="0.1" name="peso" required>
    <br><br>
    <label>Altura (m):</label>
    <input type="number" step="0.01" name="altura" required>
    <br><br>
    <button type="submit">Calcular</button>
  </form>

  <hr>
  <?= $mensaje ?>
</body>
</html>
