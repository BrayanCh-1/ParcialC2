<?php
    session_start();
    if(!isset($_SESSION['usuario'])){
        header("Location: login.php");
    }
    include("conexion.php");
?>
<!DOCTYPE html>
<html lang="en">
<head >
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
</head>
<body>
    <h1>Bienvenido <?php echo $_SESSION['usuario']; ?></h1>
    <a href="formulario.php"><button>Registrar Paciente</button></a>
    <a href="logout.php"><button>Cerrar Sesion</button></a>

    <h2>Pacientes</h2>
    <table border="1">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Edad</th>
                <th>Telefono</th>
                <th>Sintomas</th>
                <th>Departamento</th>
                <th>Seguro</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $resultado = $conexion->query("SELECT * FROM pacientes");
                while($fila = $resultado->fetch_assoc()){
                    echo "<tr>
                        <td>{$fila['nombre']}</td>
                        <td>{$fila['edad']}</td>
                        <td>{$fila['telefono']}</td>
                        <td>{$fila['sintomas']}</td>
                        <td>{$fila['departamento']}</td>
                        <td>{$fila['seguro']}</td>
                    </tr>";
                }
            ?>
        </tbody>
    </table>
</body>
</html>

<?php
// PROCESAR LOGIN si viene el POST (simil login.php original)
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $usuario = $_POST['usuario'];
    $pass = $_POST['contrasena'];
    
    $sql = "SELECT * FROM usuarios WHERE usuario='$usuario' AND contrasena='$pass'";
    $res = $conexion->query($sql);
    
    if($res->num_rows > 0){
        $_SESSION['usuario'] = $usuario;
    } else {
        header("Location: login.php?error=1");
    }
}
?>