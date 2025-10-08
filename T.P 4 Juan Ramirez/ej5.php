<?php
// Si el usuario envió la frase
if (isset($_POST['frase'])) {
    $frase = trim($_POST['frase']);
    $fraseMinus = strtolower($frase); // pasamos a minúsculas

    // Inicializamos contadores
    $vocales = 0;
    $consonantes = 0;

    // Recorremos cada carácter
    for ($i = 0; $i < strlen($fraseMinus); $i++) {
        $char = $fraseMinus[$i];

        // Solo aceptamos letras normales (a-z)
        if (preg_match("/[a-z]/", $char)) {
            if (preg_match("/[aeiou]/", $char)) {
                $vocales++;
            } else {
                $consonantes++;
            }
        }
    }

    // Totales
    $totalLetras = $vocales + $consonantes;

    if ($totalLetras > 0) {
        $porcentajeVocales = ($vocales / $totalLetras) * 100;
        $porcentajeConsonantes = ($consonantes / $totalLetras) * 100;
    } else {
        $porcentajeVocales = $porcentajeConsonantes = 0;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Contador de Vocales y Consonantes</title>
</head>
<body>
    <h2>Contador de Vocales y Consonantes</h2>
    <form method="post">
        <input type="text" name="frase" placeholder="Escribe una frase" size="40" required>
        <button type="submit">Analizar</button>
    </form>

    <?php if (!empty($frase)): ?>
        <h3>Resultados</h3>
        <p><strong>Frase:</strong> <?= htmlspecialchars($frase, ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong>Vocales:</strong> <?= $vocales ?></p>
        <p><strong>Consonantes:</strong> <?= $consonantes ?></p>
        <p><strong>Porcentaje de vocales:</strong> <?= round($porcentajeVocales, 2) ?>%</p>
        <p><strong>Porcentaje de consonantes:</strong> <?= round($porcentajeConsonantes, 2) ?>%</p>
    <?php endif; ?>
</body>
</html>
