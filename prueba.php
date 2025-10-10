<?php
$mysqli = new mysqli("localhost:33065", "root", "1234", "libreria");

// Verificar conexión
if ($mysqli->connect_error) {
    die("Conexión fallida: " . $mysqli->connect_error);
}
echo "Conexión exitosa";
?>
