<?php
$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num = intval($_POST["numero"]);

    if ($num >= 1 && $num <= 12) {
        $resultado .= "<h3>Tabla de multiplicar del $num</h3>";
        $resultado .= "<table border='1' cellpadding='8'>";
        for ($i = 1; $i <= 12; $i++) {
            $resultado .= "<tr><td>$num × $i</td><td>" . ($num * $i) . "</td></tr>";
        }
        $resultado .= "</table>";
    } else {
        $resultado = "<p style='color:red'>⚠️ Ingrese un número entre 1 y 12.</p>";
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Tabla de Multiplicar Dinámica</title>
</head>
<body>
  <h2>Generador de Tabla de Multiplicar</h2>
  <form method="post">
    <label>Ingrese un número (1 a 12):</label>
    <input type="number" name="numero" min="1" max="12" required>
    <button type="submit">Generar</button>
  </form>

  <hr>
  <?= $resultado ?>
</body>
</html>
