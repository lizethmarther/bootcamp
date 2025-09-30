<?php
$conexion = new mysqli('localhost', 'root', '', 'ejercito');

if ($conexion->connect_error) {
    die('Error de conexión: ' . $conexion->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $rango = $_POST['rango'];
    $edad = $_POST['edad'];

    $conexion->query("INSERT INTO soldados (nombre, rango, edad) VALUES ('$nombre', '$rango', $edad)");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>dia6</title>
    <style>
        body {
            background-color: #e6ffe6; 
            font-family: Arial, sans-serif;
            padding: 30px;
        }
        h2 {
            color: #4CAF50;
        }
        input[type="text"], input[type="number"], input[type="submit"] {
            padding: 5px;
            margin: 5px 0;
        }
        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

<h2>agregar soldado</h2>
<form method="POST" action="">
    Nombre: <input type="text" name="nombre" required><br>
    Rango: <input type="text" name="rango" required><br>
    Edad: <input type="number" name="edad" required><br>
    <input type="submit" value="Agregar">
</form>

<h2>lista de soldados</h2>
<?php
$resultado = $conexion->query("SELECT * FROM soldados");

while($fila = $resultado->fetch_assoc()) {
    echo $fila['nombre'] . " - " . $fila['rango'] . " - " . $fila['edad'] . " años<br>";
}
?>
</body>
</html>