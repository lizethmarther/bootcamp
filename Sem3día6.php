<?php
session_start();
$conexion = new mysqli("localhost","root","");
$conexion->query("CREATE DATABASE IF NOT EXISTS bootcamp");
$conexion->select_db("bootcamp");
$conexion->query("CREATE TABLE IF NOT EXISTS Usuarios(id INT AUTO_INCREMENT PRIMARY KEY,nombre VARCHAR(50),password VARCHAR(50))");
$conexion->query("INSERT IGNORE INTO Usuarios(id,nombre,password) VALUES(1,'Juan','1234'),(2,'Ana','abcd'),(3,'Luis','pass')");
$conexion->query("CREATE TABLE IF NOT EXISTS Productos(id INT AUTO_INCREMENT PRIMARY KEY,nombre VARCHAR(50),precio DECIMAL(10,2),stock INT)");
$conexion->query("INSERT IGNORE INTO Productos(id,nombre,precio,stock) VALUES(1,'Lapiz',5.50,10),(2,'Cuaderno',15.00,20),(3,'Borrador',3.00,15)");

if(isset($_POST['login'])){
    $n = $conexion->real_escape_string($_POST['nombre']);
    $p = $conexion->real_escape_string($_POST['password']);
    $r = $conexion->query("SELECT * FROM Usuarios WHERE nombre='$n' AND password='$p'");
    if($r->num_rows>0){ $_SESSION['user']=$n; echo "Login correcto<br>"; }
    else{ echo "Usuario o contraseña incorrectos<br>"; }
}

if(isset($_SESSION['user'])){
    echo "Bienvenido ".$_SESSION['user']."<br>";
    if(isset($_POST['agregar'])){
        $nom=$conexion->real_escape_string($_POST['producto']);
        $pre=$_POST['precio'];
        $stk=$_POST['stock'];
        $conexion->query("INSERT INTO Productos(nombre,precio,stock) VALUES('$nom','$pre','$stk')");
        echo "Producto agregado<br>";
    }
    $res=$conexion->query("SELECT * FROM Productos");
    echo "Productos:<br>";
    while($f=$res->fetch_assoc()){ echo $f['id']." ".$f['nombre']." $".$f['precio']." Stock:".$f['stock']."<br>"; }
    echo '<form method="post">Producto:<br><input type="text" name="producto"><br>Precio:<br><input type="number" step="0.01" name="precio"><br>Stock:<br><input type="number" name="stock"><br><input type="submit" name="agregar" value="Agregar"></form>';
}else{
    echo '<form method="post">Nombre:<br><input type="text" name="nombre"><br>Contraseña:<br><input type="password" name="password"><br><input type="submit" name="login" value="Ingresar"></form>';
}
?>