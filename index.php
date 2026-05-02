<?php
    include("conexion.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pacientes</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <h1>Listado de Pacientes</h1>
    <a href="login.php"><button>Iniciar Sesion (Registrar)</button></a>
    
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
                $sql = "SELECT * FROM pacientes";
                $resultado = $conexion->query($sql);
                if($resultado->num_rows > 0){
                    while($fila = $resultado->fetch_assoc()){
                        echo "<tr>";
                        echo "<td>{$fila['nombre']}</td>";
                        echo "<td>{$fila['edad']}</td>";
                        echo "<td>" . ($fila['telefono'] ?? 'Nulo') . "</td>";
                        echo "<td>{$fila['sintomas']}</td>";
                        echo "<td>{$fila['departamento']}</td>";
                        echo "<td>{$fila['seguro']}</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>No hay registros</td></tr>";
                }
            ?>
        </tbody>
    </table>
</body>
</html>