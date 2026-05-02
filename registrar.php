<?php
    session_start();
    if(!isset($_SESSION['usuario'])){
        header("Location: login.php");
    }
    include("conexion.php");

    $nombre = $_POST['nombre'];
    $edad = $_POST['edad'];
    $telefono = $_POST['telefono'] ?: null;  // Si está vacío, guarda NULL (permite nulos)
    $sintomas = $_POST['sintomas'];
    $departamento = $_POST['departamento'];
    $seguro = $_POST['seguro'];

    $stmt = $conexion->prepare("INSERT INTO pacientes (nombre, edad, telefono, sintomas, departamento, seguro) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sissss", $nombre, $edad, $telefono, $sintomas, $departamento, $seguro);

    if($stmt->execute()){
        echo "Paciente registrado correctamente";
        header("refresh:2; url=dashboard.php");
    } else {
        echo "Error: ".$conexion->error;
    }
    $stmt->close();
    $conexion->close();
?>