<?php
include("conexion.php");

$nombre = $_POST['nombre'];
$edad = $_POST['edad'];
$correo = $_POST['correo'];

if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    echo "Correo inválido";
    exit;
}

if (!is_numeric($edad) || $edad <= 0) {
    echo "Edad inválida";
    exit;
}

$query = "INSERT INTO datos (nombre, edad, correo)
VALUES ('$nombre', '$edad', '$correo')";

$conexion->query($query);

header("Location: inicio.php");
?>