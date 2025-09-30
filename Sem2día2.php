<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mini reto día 2 semana 2</title>
    <style>
        body {
            background-color: #e6f0ff; 
            font-family: Arial, sans-serif;
        }
        h2 {
            color: #4682b4; 
        }
    </style>
</head>
<body>
    <h2>Mini reto día 2 semana 2</h2>
    <form method="POST" action="">
        Nombre: <input type="text" name="nombre" required><br>
        Edad: <input type="number" name="edad" required><br>
        Arma favorita: <input type="text" name="arma" required><br>
        <input type="submit" value="Registrar">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nombre = $_POST['nombre'];
        $edad = $_POST['edad'];
        $arma = $_POST['arma'];
        echo "Soldado $nombre, de $edad años, su arma favorita es $arma, registrado con éxito". "<br>";
    }
    ?>
</body>
</html>