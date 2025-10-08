<?php
session_start();

// Si no existe número secreto en la sesión, generamos uno nuevo
if (!isset($_SESSION["secreto"])) {
    $_SESSION["secreto"] = rand(1, 50);
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $intento = intval($_POST["intento"]);
    $secreto = $_SESSION["secreto"];

    if ($intento < $secreto) {
        $mensaje = "El número secreto es MAYOR que $intento";
    } elseif ($intento > $secreto) {
        $mensaje = "El número secreto es MENOR que $intento";
    } else {
        $mensaje = "¡Felicitaciones! Adivinaste el número ($secreto).";
        unset($_SESSION["secreto"]); // Reiniciar el juego
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Juego de Adivinanza</title>
</head>
<body>
  <h2>Juego de Adivinanza</h2>
  <p>Adiviná el número entre 1 y 50</p>

  <form method="post">
    <input type="number" name="intento" min="1" max="50" required>
    <button type="submit">Probar</button>
  </form>

  <p><strong><?= $mensaje ?></strong></p>
</body>
</html>
