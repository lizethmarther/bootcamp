<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Página Principal</title>
<style>
    body {
        background-color: #e6f0ff;
        font-family: Arial, sans-serif;
        padding: 30px;
    }
    input[type="submit"] {
        background-color: #87cefa;
        color: white;
        border: none;
        padding: 5px 10px;
        cursor: pointer;
    }
    input[type="submit"]:hover {
        background-color: #4682b4;
    }
</style>
</head>
<body>

<?php
if (isset($_SESSION['usuario'])) {
    echo "<h2>Hola, " . $_SESSION['usuario'] . " 👋</h2>";
    echo '<form method="POST" action="cerrar.php">
            <input type="submit" value="Cerrar sesión">
          </form>';
} else {
    echo "<h2>Acceso denegado.</h2>";
    echo "<a href='login.php'>Ir al login</a>";
}
?>

</body>
</html>