<?php
if ($_POST) {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $edad = $_POST['edad'];

    if (empty($nombre)) {
        echo "El nombre es obligatorio.<br>";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "El correo no es válido.<br>";
    }
    if (!is_numeric($edad) || $edad < 18) {
        echo "Debes tener 18 años o más.<br>";
    }

    if (!empty($nombre) && filter_var($email, FILTER_VALIDATE_EMAIL) && is_numeric($edad) && $edad >= 18) {
        echo "Registro válido: $nombre - $email - $edad años";
    }
}
?>
<form method="POST">
Nombre: <input type="text" name="nombre"><br>
Email: <input type="text" name="email"><br>
Edad: <input type="number" name="edad"><br>
<input type="submit" value="Enviar">
</form>