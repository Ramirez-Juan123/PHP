<?php
if (isset($_POST['frase'])) {
    // Pasamos a minúsculas y quitamos espacios al inicio y al final
    $frase = strtolower(trim($_POST['frase']));

    // Contadores
    $vocales = 0;
    $consonantes = 0;

    // Recorremos cada carácter de la frase
    for ($i = 0; $i < strlen($frase); $i++) {
        $char = $frase[$i];

        // Verificamos que sea letra (a-z)
        if (preg_match("/[a-z]/", $char)) {
            // Si es vocal
            if (preg_match("/[aeiou]/", $char)) {
                $vocales++;
            } 
            // Si no es vocal, entonces es consonante
            else {
                $consonantes++;
            }
        }
    }

    // Total de letras
    $total_letras = $vocales + $consonantes;

    // Evitamos dividir por 0
    if ($total_letras > 0) {
        $porcentaje_vocales = ($vocales / $total_letras) * 100;
        $porcentaje_consonantes = ($consonantes / $total_letras) * 100;
    } else {
        $porcentaje_vocales = $porcentaje_consonantes = 0;
    }

    // Mostramos resultados
    echo "Vocales: $vocales<br>";
    echo "Consonantes: $consonantes<br>";
    echo "Porcentaje de vocales: " . round($porcentaje_vocales, 2) . "%<br>";
    echo "Porcentaje de consonantes: " . round($porcentaje_consonantes, 2) . "%<br>";
}
?>

<!-- Formulario -->
<form method="post">
    Frase: <input type="text" name="frase">
    <input type="submit" value="Contar">
</form>
