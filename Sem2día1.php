<?php
$soldados = [
    ["Joss", "Capitán"],
    ["Gloria", "Teniente"],
    ["Gustavo", "Sargento"],
    ["Mariano", "Soldado"],
    ["Liz", "Soldado"]
];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>.</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0fff0; 
            padding: 50px;
        }
        h2 {
            color: #90ee90; 
            margin-bottom: 20px;
        }
        p {
            color: #006400; 
            font-size: 18px;
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <h2>Semana 2, soldados</h2>

    <?php
    foreach($soldados as $soldado) {
        echo "Nombre: " . $soldado[0] . " ----- Rango: " . $soldado[1] . "<br>";
    }
    ?>
</body>
</html>