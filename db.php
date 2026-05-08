<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "diansvid_db";

$conexion = mysqli_connect($host, $user, $pass, $db);

// Verificación básica de conexión
if (!$conexion) {
    die("Error al conectar con la base de datos: ". 
    mysqli_connect_error());
}
?>