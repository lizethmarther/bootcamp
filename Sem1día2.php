<?php
$armafav="Ak";
$rango="Principiante";
$misicom=11;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>,</title>
    <style>
        body {
            background-color: #e6f0fa;
            font-family: Arial, sans-serif;
            padding: 30px;
        }
        .caja {
            background: white;
            padding: 20px;
            border-radius: 10px;
            max-width: 300px;
            margin: auto;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        h2 {
            color: #4a90e2;
            font-size: 20px;
            text-align: center;
        }
        p {
            color: #333;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <div class="caja">
    <?php $armafav="Ak"; 
    $rango="Principiante"; 
    $misicom=11; 
    echo "Mi arma favorita es: " . $armafav . "<br>"; 
    echo "Mi rango es: " . $rango . "<br>"; 
    echo "He completado: " . $misicom . " misiones<br>"; ?></p>
    </div>
</body>
</html>