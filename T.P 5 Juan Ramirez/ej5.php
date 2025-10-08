<?php
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);

    // Validar formato de email
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Extraer dominio
        $partes = explode("@", $email);
        $dominio = strtolower(end($partes));

        $permitidos = ["gmail.com", "hotmail.com", "yahoo.com"];

        if (in_array($dominio, $permitidos)) {
            $mensaje = "<p style='color:green'> Email válido y dominio permitido.</p>";
        } else {
            $mensaje = "<p style='color:red'>El dominio '$dominio' no está permitido.</p>";
        }
    } else {
        $mensaje = "<p style='color:red'>El formato del email no es válido.</p>";
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Validador de Email</title>
</head>
<body>
  <h2>Validador de Direcciones de Email</h2>
  <form method="post">
    <label>Ingrese su email:</label>
    <input type="email" name="email" required>
    <button type="submit">Validar</button>
  </form>

  <hr>
  <?= $mensaje ?>
</body>
</html>
