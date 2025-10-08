<?php
$nota = 7.50; 

if ($nota < 5) {
    echo "Insuficiente";
} elseif ($nota >= 5 && $nota < 7) {
    echo "Suficiente";
} elseif ($nota >= 7 && $nota < 9) {
    echo "Notable";
} else {
    echo "Excelente";
}
?>
