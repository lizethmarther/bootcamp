<?php
$conexion = new mysqli('localhost', 'root', '', 'ejercito');

if ($_POST) {
    $nombre = $_POST['nombre'];
    $rango = $_POST['rango'];
    $edad = $_POST['edad'];

    $conexion->query("INSERT INTO soldados (nombre, rango, edad) VALUES ('$nombre', '$rango', $edad)");
    echo "Soldado registrado.<br>";
}
?>

<form method='POST'>
Nombre: <input type='text' name='nombre'><br>
Rango: <input type='text' name='rango'><br>
Edad: <input type='number' name='edad'><br>
<input type='submit' value='Registrar'>
</form>

<?php
$resultado = $conexion->query("SELECT * FROM soldados");
while ($fila = $resultado->fetch_assoc()) {
    echo $fila['nombre'] . " - " . $fila['rango'] . " - " . $fila['edad'] . " años<br>";
}
?>