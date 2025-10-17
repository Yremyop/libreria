<?php
require_once('../conexion.php');
// Requerir login y permiso CRUD B (visitante)
requiere_login();
verificar_permiso('B');
include('../includes/header.php');
include('../conexion.php');

// Verificar que llega el ID
$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: listar.php');
    exit;
}

try {
    // Verificar que el proveedor existe
    $stmt = $conn->prepare("SELECT id FROM proveedores WHERE id = ?");
    $stmt->execute([$id]);
    
    if ($stmt->rowCount() === 0) {
        $_SESSION['error'] = "El proveedor no existe.";
        header('Location: listar.php');
        exit;
    }
    
    // Preparar y ejecutar eliminación
    $stmt = $conn->prepare("DELETE FROM proveedores WHERE id = ?");
    $stmt->execute([$id]);
    
    $_SESSION['success'] = "Proveedor eliminado correctamente.";
    header('Location: listar.php');
    exit;
    
} catch(PDOException $e) {
    $_SESSION['error'] = "Error al eliminar el proveedor: " . $e->getMessage();
    header('Location: listar.php');
    exit;
}
?>