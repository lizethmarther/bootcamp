<?php
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>.</title>
    <style>
        body {
            background-color: #e6f0fa;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .caja {
            background-color: #ffffff;
            padding: 30px 50px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        h1 {
            color: #4a90e2; /* azul pastel */
            font-weight: normal;
        }
    </style>
</head>
<body>
    <div class="caja">
        <h1>
            <?php
            echo "Hola compañeros, este es mi primer código usando php!";
            ?>
        </h1>
    </div>
</body>
</html>