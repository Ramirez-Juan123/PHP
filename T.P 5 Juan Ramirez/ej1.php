<?php
function esPrimo($num) {
    if ($num < 2) return false;
    for ($i = 2; $i <= sqrt($num); $i++) {
        if ($num % $i == 0) return false;
    }
    return true;
}

$primos = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $inicio = intval($_POST["inicio"]);
    $fin    = intval($_POST["fin"]);

    for ($n = $inicio; $n <= $fin; $n++) {
        if (esPrimo($n)) {
            $primos[] = $n;
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Números Primos en un Rango</title>
</head>
<body>
  <h2>Buscar números primos</h2>
  <form method="post">
    <label>Desde: </label>
    <input type="number" name="inicio" required>
    <label>Hasta: </label>
    <input type="number" name="fin" required>
    <button type="submit">Calcular</button>
  </form>

  <?php if (!empty($primos)): ?>
    <h3>Primos encontrados:</h3>
    <p><?= implode(", ", $primos) ?></p>
    <p>Total: <?= count($primos) ?></p>
  <?php elseif ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
    <p>No se encontraron números primos en este rango.</p>
  <?php endif; ?>
</body>
</html>
