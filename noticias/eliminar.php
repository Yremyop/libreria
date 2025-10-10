<?php
include("../includes/header.php");
include("../conexion.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $stmt = $conn->prepare("DELETE FROM noticias WHERE id = ?");
    try {
        $stmt->execute([$id]);
        header("Location: listar.php");
        exit();
    } catch(PDOException $e) {
        $error = "Error al eliminar la noticia: " . $e->getMessage();
    }
} else {
    header("Location: listar.php");
    exit();
}
?>