<?php
function factorial($n) {
    if ($n == 0 || $n == 1) {
        return 1; 
    } else {
        return $n * factorial($n - 1); 
    }
}

echo "5! = " . factorial(5) . "<br>"; 
echo "7! = " . factorial(7) . "<br>"; 
?>
