<?php
$dado1 = rand(1, 6);
$dado2 = rand(1, 6);
$suma = $dado1 + $dado2;
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Simulador de Dados</title>
</head>
<body>
  <h2>Lanzamiento de Dados</h2>

  <p>Dado 1: <?= $dado1 ?></p>
  <p>Dado 2: <?= $dado2 ?></p>
  <p>Suma: <strong><?= $suma ?></strong></p>

  <?php if ($dado1 === $dado2): ?>
    <p><strong>¡Doble!</strong></p>
  <?php endif; ?>

  <form method="post">
    <button type="submit">Lanzar otra vez</button>
  </form>
</body>
</html>
