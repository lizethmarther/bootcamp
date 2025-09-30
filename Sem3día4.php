<?php
if (!is_dir('uploads')) {
    mkdir('uploads');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['foto'])) {
    $f = $_FILES['foto'];

    if ($f['error'] !== 0) {
        echo "Error al subir el archivo.<br>";
    } else {
        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));

        if ($ext != 'jpg' && $ext != 'jpeg' && $ext != 'png') {
            echo "Solo se permiten imágenes JPG o PNG.<br>";
        } else {
            if (getimagesize($f['tmp_name']) === false) {
                echo "El archivo no es una imagen válida.<br>";
            } else {
                $dest = 'uploads/' . $f['name'];
                if (move_uploaded_file($f['tmp_name'], $dest)) {
                    echo "Archivo subido con éxito.<br>";
                    echo "Ruta: " . $dest . "<br>";
                } else {
                    echo "No se pudo guardar el archivo.<br>";
                }
            }
        }
    }
    echo "<br><a href='" . $_SERVER['PHP_SELF'] . "'>Volver</a><br>";
    exit;
}
?>
<form method="POST" enctype="multipart/form-data">
    Foto:<br>
    <input type="file" name="foto" accept=".jpg,.jpeg,.png"><br>
    <input type="submit" value="Subir">
</form>