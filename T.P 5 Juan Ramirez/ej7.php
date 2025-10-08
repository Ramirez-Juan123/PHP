<?php
$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $accion = $_POST["accion"];
    $texto = trim($_POST["texto"]);

    if ($accion == "codificar") {
        $resultado = "<p><b>Texto codificado en Base64:</b><br>" . base64_encode($texto) . "</p>";
    } elseif ($accion == "decodificar") {
        $resultado = "<p><b>Texto decodificado:</b><br>" . base64_decode($texto) . "</p>";
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Codificador / Decodificador Base64</title>
</head>
<body>
  <h2>Codificador y Decodificador de Texto (Base64)</h2>
  <form method="post">
    <label>Ingrese texto:</label><br>
    <textarea name="texto" rows="4" cols="50" required></textarea><br><br>
    <button type="submit" name="accion" value="codificar">Codificar</button>
    <button type="submit" name="accion" value="decodificar">Decodificar</button>
  </form>

  <hr>
  <?= $resultado ?>
</body>
</html>
