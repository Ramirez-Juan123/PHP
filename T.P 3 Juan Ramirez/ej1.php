<?php
function mayorDeTres($a, $b, $c) {
    $mayor = $a;

    if ($b > $mayor) {
        $mayor = $b;
    }

    if ($c > $mayor) {
        $mayor = $c;
    }

    return $mayor;
}

echo mayorDeTres(-10, 133, 4);
?>
