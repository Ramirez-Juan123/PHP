<?php
$num = 5; 

echo "<h2>Tabla de multiplicar del $num</h2>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>Operación</th><th>Resultado</th></tr>";

for ($i = 1; $i <= 10; $i++) {
    echo "<tr>";
    echo "<td>$num x $i</td>";
    echo "<td>" . ($num * $i) . "</td>";
    echo "</tr>";
}

echo "</table>";
?>
