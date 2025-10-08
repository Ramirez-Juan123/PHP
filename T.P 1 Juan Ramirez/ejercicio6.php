<!-- formulario.html --> <form action="respuesta.php" method="post"> Nombre: <input
type="text" name="nombre"> <input type="submit" value="Enviar"> </form> <!--
respuesta.php --> <?php $nombre = $_POST["nombre"]; echo "Hola, $nombre!"; ?>