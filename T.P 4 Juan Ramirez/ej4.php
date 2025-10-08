<?php
// Parámetros
$filas = 4;
$columnas = 4;

// Generar matriz y acumular suma
$matriz = [];
$suma = 0;

for ($i = 0; $i < $filas; $i++) {
    for ($j = 0; $j < $columnas; $j++) {
        $valor = mt_rand(1, 50); // número aleatorio entre 1 y 50
        $matriz[$i][$j] = $valor;
        $suma += $valor;
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Matriz 4x4</title>
  <style>
    body { font-family: system-ui, Arial, sans-serif; margin: 24px; }
    table { border-collapse: collapse; }
    td { border: 1px solid #ccc; padding: 10px 14px; text-align: center; }
    caption { font-weight: 600; margin-bottom: 8px; }
    tfoot td { font-weight: 700; }
  </style>
</head>
<body>
  <table>
    <caption>Matriz 4×4 (1–50)</caption>
    <tbody>
      <?php for ($i = 0; $i < $filas; $i++): ?>
        <tr>
          <?php for ($j = 0; $j < $columnas; $j++): ?>
            <td><?= $matriz[$i][$j] ?></td>
          <?php endfor; ?>
        </tr>
      <?php endfor; ?>
    </tbody>
    <tfoot>
      <tr>
        <td colspan="<?= $columnas ?>">Suma total: <?= $suma ?></td>
      </tr>
    </tfoot>
  </table>
</body>
</html>
