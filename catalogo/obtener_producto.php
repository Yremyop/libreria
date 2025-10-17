<?php
require('../conexion.php');

$id = $_GET['id'] ?? 0;

try {
    $stmt = $conn->prepare("SELECT * FROM catalogo_productos WHERE id = ? AND estado = 'activo'");
    $stmt->execute([$id]);
    $producto = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($producto) {
        echo json_encode($producto);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Producto no encontrado']);
    }
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error al obtener el producto']);
}
?>