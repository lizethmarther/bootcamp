<?php
session_start();
$c=new mysqli("localhost","root","");
$c->query("CREATE DATABASE IF NOT EXISTS bootcamp");
$c->select_db("bootcamp");

$c->query("DROP TABLE IF EXISTS Productos");
$c->query("CREATE TABLE Productos(
id INT AUTO_INCREMENT PRIMARY KEY,
nombre VARCHAR(50),
precio DECIMAL(10,2),
stock INT,
fecha DATE,
imagen VARCHAR(100)
)");
$c->query("DROP TABLE IF EXISTS Usuarios");
$c->query("CREATE TABLE Usuarios(
id INT AUTO_INCREMENT PRIMARY KEY,
nombre VARCHAR(50),
password VARCHAR(50)
)");
$c->query("INSERT INTO Usuarios(id,nombre,password) VALUES(1,'Juan','1234'),(2,'Ana','abcd'),(3,'Luis','pass')");
$c->query("INSERT INTO Productos(id,nombre,precio,stock,fecha,imagen) VALUES
(1,'Lapiz',5.50,10,'2025-09-29',''),
(2,'Cuaderno',15.00,20,'2025-09-29',''),
(3,'Borrador',3.00,15,'2025-09-29','')");
if(isset($_POST['login'])){
    $u=$c->real_escape_string($_POST['nombre']);
    $p=$c->real_escape_string($_POST['password']);
    $r=$c->query("SELECT * FROM Usuarios WHERE nombre='$u' AND password='$p'");
    if($r->num_rows>0){ $_SESSION['u']=$u; echo "Login correcto<br>"; }
    else{ echo "Usuario o contraseña incorrectos<br>"; }
}
if(isset($_SESSION['u'])){
    echo "Bienvenido ".$_SESSION['u']."<br>";
    if(isset($_POST['agregar'])){
        $n=$c->real_escape_string($_POST['producto']);
        $pr=$_POST['precio'];
        $s=$_POST['stock'];
        $f=$_POST['fecha'];
        $i="";
        if(isset($_FILES['imagen']) && $_FILES['imagen']['error']==0){
            if(!is_dir('uploads')){ mkdir('uploads'); }
            $i='uploads/'.basename($_FILES['imagen']['name']);
            move_uploaded_file($_FILES['imagen']['tmp_name'],$i);
        }
        $c->query("INSERT INTO Productos(nombre,precio,stock,fecha,imagen) VALUES('$n','$pr','$s','$f','$i')");
        echo "Producto agregado<br>";
    }
    $res=$c->query("SELECT * FROM Productos");
    echo "Productos:<br>";
    while($f=$res->fetch_assoc()){
        echo $f['id']." ".$f['nombre']." $".$f['precio']." Stock:".$f['stock']." Fecha:".$f['fecha'];
        if($f['imagen']!=""){ echo " <img src='".$f['imagen']."' width='50'>"; }
        echo "<br>";
    }
    echo '<form method="post" enctype="multipart/form-data">
    Producto:<br><input type="text" name="producto"><br>
    Precio:<br><input type="number" step="0.01" name="precio"><br>
    Stock:<br><input type="number" name="stock"><br>
    Fecha:<br><input type="date" name="fecha"><br>
    Imagen:<br><input type="file" name="imagen"><br>
    <input type="submit" name="agregar" value="Agregar">
    </form>';
}else{
    echo '<form method="post">Nombre:<br><input type="text" name="nombre"><br>Contraseña:<br><input type="password" name="password"><br><input type="submit" name="login" value="Ingresar"></form>';
}
?>