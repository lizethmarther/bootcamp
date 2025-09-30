<?php
$mision= 48;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado de Misión</title>
    <style>
        body {
            background-color: #eafaf1; 
            font-family: Arial, sans-serif;
            padding: 30px;
        }
        .caja {
            background: #ffffff;
            padding: 20px;
            border-radius: 10px;
            max-width: 350px;
            margin: auto;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        h2 {
            color: #2ecc71;
            font-size: 20px;
            text-align: center;
        }
        p {
            font-size: 16px;
            color: #2c3e50;
        }
        .ok {
            color: #27ae60;
            font-weight: bold;
        }
        .fail {
            color: #e74c3c;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="caja">
        <h2>¿misión completada?</h2>
        <p>
        <?php $mision= 48; 
        echo "tu número de misión es " . $mision . " por lo que...<br>"; 
        if ($mision<70){ 
            echo "lo siento, reprobaste la misión" . "<br>"; }
         elseif ($mision>=70) { 
            echo "muy buen trabajo, aprobaste la misión" . "<br>"; } ?>
        </p>
    </div>
</body>
</html>