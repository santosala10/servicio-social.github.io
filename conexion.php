<?php

$_SERVER = "localhost";
$_USERNAME = "root";
$_PASSWORD = "";
$_DATABASE = "Sistemagestion";

$conexion = new mysqli($_SERVER, $_USERNAME, $_PASSWORD, $_DATABASE);
if ($conexion->connect_error) {
    die("Connection failed: " . $conexion->connect_error);
} else {
    echo "Conectado a la base de datos exitosamente.";
}

?>