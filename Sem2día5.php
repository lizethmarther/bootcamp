<?php
$conexion = new mysqli('localhost', 'root', '', 'ejercito');

if ($conexion->connect_error) {
    die('Error de conexión: ' . $conexion->connect_error);
} else {
    echo 'Conexión exitosa';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Conexión</title>
    <style>
        body {
            background-color: #fdeef4;
            font-family: Arial, sans-serif;
            padding: 20px;
            color: #e84393;
        }
    </style>
</head>
<body>
</body>
</html>