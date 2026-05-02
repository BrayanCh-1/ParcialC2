<?php
    session_start();
    if(!isset($_SESSION['usuario'])){
        header("Location: login.php");
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <h2>Registro de Paciente</h2>
    <form action="registrar.php" method="post">
        Nombre: <input type="text" name="nombre" required><br>
        Edad: <input type="number" name="edad" required><br>
        Telefono (opcional): <input type="text" name="telefono"><br>
        Sintomas: <textarea name="sintomas" required></textarea><br>
        
        <!-- SELECT (Requisito) -->
        Departamento: 
        <select name="departamento" required>
            <option value="San Miguel">San Miguel</option>
            <option value="San Salvador">San Salvador</option>
            <option value="La Union">La Union</option>
        </select><br>
        
        <!-- RADIO (Requisito) -->
        Seguro:
        <input type="radio" name="seguro" value="SI" required> SI
        <input type="radio" name="seguro" value="NO"> NO <br>
        
        <button type="submit">Guardar</button>
    </form>
</body>
</html>