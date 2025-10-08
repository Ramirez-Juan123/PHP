<?php
$fechaActual = date("d/m/Y");
echo "Fecha actual: $fechaActual<br>";

$finDeAño = new DateTime(date("Y") . "-12-31"); 
$hoy = new DateTime(); 
$diferencia = $hoy->diff($finDeAño); 
echo "Faltan " . $diferencia->days . " días para fin de año.<br>";

$fechaNacimiento = "2006-08-06"; 
$fechaNac = new DateTime($fechaNacimiento);
$edad = $fechaNac->diff($hoy)->y; 
echo "Edad: $edad años";
?>
