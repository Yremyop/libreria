<?php
$mysqli = new mysqli("localhost:33065", "root", "", "libreria");

// Verificar conexión
if ($mysqli->connect_error) {
    die("Conexión fallida: " . $mysqli->connect_error);
}
echo "Conexión exitosa";
?>
