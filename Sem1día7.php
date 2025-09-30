<?php
function opera($a, $b, $operacion) {
    switch ($operacion) {
        case "suma": 
            return $a + $b;
        case "resta": 
            return $a - $b;
        case "multiplicacion": 
            return $a * $b;
        case "division": 
            return ($b != 0) ? $a / $b : "Error: división por 0";
        default: 
            return "Operación no válida";
    }
}

$resultado = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $a = isset($_POST["a"]) ? (float)$_POST["a"] : 0;
    $b = isset($_POST["b"]) ? (float)$_POST["b"] : 0;
    $operacion = isset($_POST["operacion"]) ? $_POST["operacion"] : "";

    $resultado = opera($a, $b, $operacion);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calculadora</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #fff0f5;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            height: 100vh;
            margin: 0;
        }

        h2 {
            color: #ffb6c1;
        }

        form {
            background-color: #ffe4e1;
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        input, select {
            padding: 8px 10px;
            margin: 5px 0;
            border-radius: 8px;
            border: 1px solid #ffb6c1;
            outline: none;
        }

        input[type="submit"] {
            background-color: #ffb6c1;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #ff69b4;
        }

        .resultado {
            margin-top: 20px;
            font-size: 1.2em;
            color: #ff69b4;
        }
    </style>
</head>
<body>
    <h2>calculadora</h2>

    <form method="post">
        Número 1: <input type="number" step="any" name="a" required><br>
        Número 2: <input type="number" step="any" name="b" required><br>
        Operación: 
        <select name="operacion" required>
            <option value="suma">Suma</option>
            <option value="resta">Resta</option>
            <option value="multiplicacion">Multiplicación</option>
            <option value="division">División</option>
        </select><br><br>
        <input type="submit" value="Calcular">
    </form>

    <?php if ($resultado !== ""): ?>
        <div class="resultado">= <?php echo $resultado; ?></div>
    <?php endif; ?>
</body>
</html>