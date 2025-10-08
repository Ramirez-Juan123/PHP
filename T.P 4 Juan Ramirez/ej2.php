<?php
$nombres = ["Juan", "Jeremy", "Joel", "Julian", "John", "Jimmy", "Jenaro", "Julieta", "Jose", "Jorge"];

// 2. Pedir al usuario un nombre (por formulario simple)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $buscar = $_POST["nombre"];

    // 3. Buscar sin importar mayúsculas/minúsculas
    $posicion = -1;
    foreach ($nombres as $i => $nombre) {
        if (strcasecmp($nombre, $buscar) == 0) { // compara ignorando mayúsculas/minúsculas
            $posicion = $i;
            break;
        }
    }

    // 4. Mostrar resultado
    if ($posicion != -1) {
        echo "El nombre '$buscar' fue encontrado en la posición $posicion del array.";
    } else {
        echo "El nombre '$buscar' no se encuentra en la lista.";
    }
}
?>

<!-- Formulario para ingresar el nombre -->
<form method="post">
    <label>Ingrese un nombre a buscar:</label>
    <input type="text" name="nombre" required>
    <button type="submit">Buscar</button>
</form>