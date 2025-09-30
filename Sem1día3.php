<?php
$base=8;
$altura=10;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>dia3</title>
    <style>
        body {
            background-color: #e9f7ef; 
            font-family: Arial, sans-serif;
            padding: 30px;
        }
        .caja {
            background: #ffffff;
            padding: 20px;
            border-radius: 10px;
            max-width: 300px;
            margin: auto;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        h2 {
            color: #27ae60; 
            font-size: 20px;
            text-align: center;
        }
        p {
            color: #2c3e50;
            font-size: 16px;
        }
        span {
            color: #27ae60;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="caja">
        <h2>área de un rectángulo</h2>
        <p><?php echo "Base: <span>" .$base. "</span>"; ?></p>
        <p><?php echo "Altura: <span>" .$altura. "</span>"; ?></p>
        <p><?php echo "El área del rectángulo es de: <span>" . ($base*$altura) . "</span>"; ?></p>
    </div>
</body>
</html>