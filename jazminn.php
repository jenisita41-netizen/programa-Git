<!DOCTYPE html>
<html>
<head>
    <title>Mi Página</title>
</head>
<body>
    <h1>Bienvenido</h1>

    <?php
        echo "<p>Hola usuario</p>";
    ?>

</body>
</html>
<form method="post">
    Nombre:
    <input type="text" name="nombre">
    <button type="submit">Enviar</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    echo "<p>Hola, $nombre</p>";
}
?>