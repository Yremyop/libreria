<?php
require_once('../conexion.php');
// Requerir login y permiso CRUD A (administrador)
requiere_login();
verificar_permiso('A');
include('../includes/header.php');
include('../conexion.php');

// Verificar que llega el ID
$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: listar.php');
    exit;
}

try {
    // Verificar que el producto existe y obtener imagen
    $stmt = $conn->prepare("SELECT id, imagen FROM libros_utiles WHERE id = ?");
    $stmt->execute([$id]);
    $producto = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$producto) {
        $_SESSION['error'] = "El producto no existe.";
        header('Location: listar.php');
        exit;
    }
    
    // Eliminar la imagen asociada si existe
    if (!empty($producto['imagen'])) {
        $ruta_imagen = __DIR__ . '/../uploads/productos/' . $producto['imagen'];
        if (file_exists($ruta_imagen)) {
            unlink($ruta_imagen);
        }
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
