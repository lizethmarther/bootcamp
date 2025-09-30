<?php
// Sem3día3
$conexion = new mysqli("localhost", "root", "");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$conexion->query("CREATE DATABASE IF NOT EXISTS bootcamp");

$conexion->select_db("bootcamp");

$conexion->query("
CREATE TABLE IF NOT EXISTS soldados (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  rango  VARCHAR(100) NOT NULL
)");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 
    $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : '';
    $rango  = isset($_POST['rango'])  ? $_POST['rango']  : '';

    echo "Consulta vulnerable:<br>";
    echo "INSERT INTO soldados (nombre, rango) VALUES ('$nombre', '$rango')<br><br>";

    $nombre = $conexion->real_escape_string($nombre);
    $rango  = $conexion->real_escape_string($rango);

    $sql = "INSERT INTO soldados (nombre, rango) VALUES ('$nombre', '$rango')";

    if ($conexion->query($sql) === TRUE) {
        echo "El registro fue guardado correctamente<br>";
    } else {
        echo "Error al guardar el registro: " . $conexion->error . "<br>";
    }

    echo "<br>Puedes volver al formulario:<br>";
    echo "<a href='" . htmlspecialchars($_SERVER['PHP_SELF']) . "'>Volver</a><br>";
    $conexion->close();
    exit;
}
?>

<form method="post" action="">
    Nombre:<br>
    <input type="text" name="nombre" required><br>
    Rango:<br>
    <input type="text" name="rango" required><br>
    <input type="submit" value="Enviar">
</form>