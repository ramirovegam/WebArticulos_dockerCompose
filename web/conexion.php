<?php
$host = "db";
$user = "userweb";
$password = "user123";
$dbname = "productosdb";

$conexion = new mysqli($host, $user, $password, $dbname);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>