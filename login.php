<?php
session_start();
include("conexion.php");

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];
    
    $sql = "SELECT * FROM usuarios WHERE usuario='$usuario' AND contrasena='$contrasena'";
    $resultado = $conexion->query($sql);
    
    if($resultado->num_rows > 0){
        $_SESSION['usuario'] = $usuario;
        header("Location: dashboard.php");
    } else {
        echo "<script>alert('Usuario o contraseña incorrectos');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <form action="login.php" method="post">
        <label>Usuario:</label>
        <input name="usuario" type="text" required>
        <label>Contraseña:</label>
        <input type="password" name="contrasena" required>
        <button type="submit">Iniciar Sesion</button>
    </form>
    <a href="index.php">Volver</a>
</body>
</html>