<?php
$alumnos = array(
    array("Juan", 19, 8.5),
    array("Pepito", 19, 7.0),
    array("Gordis", 18, 9.2),
    array("Juancito", 18, 6.8),
    array("Sofía", 20, 8.5)
);

$sumaNotas = 0;

echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Nombre</th><th>Edad</th><th>Nota</th></tr>";

foreach ($alumnos as $alumno) {
    echo "<tr>";
    echo "<td>$alumno[0]</td>";
    echo "<td>$alumno[1]</td>";
    echo "<td>$alumno[2]</td>";
    echo "</tr>";
    $sumaNotas += $alumno[2];
}
echo "</table>";

$promedio = $sumaNotas / count($alumnos);

echo "<p>Promedio de notas: <b>" . number_format($promedio, 2) . "</b></p>";
?>
