<?php
$conexion = new mysqli("localhost", "root", "", "Salud_Reproductiva");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>