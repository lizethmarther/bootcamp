<?php
session_start();

if ($_POST && !empty($_POST['nombre'])) {
    $_SESSION['usuario'] = $_POST['nombre'];
    header('Location: pagina.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Login</title>
<style>
    body {
        background-color: #e6f0ff; /* azul pastel */
        font-family: Arial, sans-serif;
        padding: 30px;
    }
    input[type="text"], input[type="submit"] {
        padding: 5px;
        margin: 5px 0;
    }
    input[type="submit"] {
        background-color: #87cefa;
        color: white;
        border: none;
        cursor: pointer;
    }
    input[type="submit"]:hover {
        background-color: #4682b4;
    }
</style>
</head>
<body>

<h2>Iniciar sesión</h2>
<form method="POST">
Nombre: <input type="text" name="nombre" required><br>
<input type="submit" value="Entrar">
</form>

</body>
</html>