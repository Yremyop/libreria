<?php
include('../includes/header.php');
include('../conexion.php');

// Verificar que llega el ID
$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: listar.php');
    exit;
}

try {
    // Verificar que el producto existe
    $stmt = $conn->prepare("SELECT id FROM libros_utiles WHERE id = ?");
    $stmt->execute([$id]);
    
    if ($stmt->rowCount() === 0) {
        $_SESSION['error'] = "El producto no existe.";
        header('Location: listar.php');
        exit;
    }
    
    // Preparar y ejecutar eliminación
    $stmt = $conn->prepare("DELETE FROM libros_utiles WHERE id = ?");
    $stmt->execute([$id]);
    
    $_SESSION['success'] = "Producto eliminado correctamente.";
    header('Location: listar.php');
    exit;
    
} catch(PDOException $e) {
    $_SESSION['error'] = "Error al eliminar el producto: " . $e->getMessage();
    header('Location: listar.php');
    exit;
}
?>
