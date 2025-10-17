<?php
// Configuración de la aplicación
define('UPLOAD_MAX_SIZE', 2 * 1024 * 1024); // 2MB en bytes
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif']);
define('UPLOAD_DIR', __DIR__ . '/../uploads/productos/');

// Función para validar imágenes
function validar_imagen($file) {
    $errors = [];
    
    if ($file['size'] > UPLOAD_MAX_SIZE) {
        $errors[] = 'El archivo es demasiado grande. Máximo 2MB.';
    }
    
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, ALLOWED_EXTENSIONS)) {
        $errors[] = 'Formato de archivo no permitido. Use: ' . implode(', ', ALLOWED_EXTENSIONS);
    }
    
    return $errors;
}

// Función para subir imágenes
function subir_imagen($file) {
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $nombre_archivo = uniqid() . '.' . $extension;
    $ruta_destino = UPLOAD_DIR . $nombre_archivo;
    
    if (move_uploaded_file($file['tmp_name'], $ruta_destino)) {
        return $nombre_archivo;
    }
    
    return false;
}

// Función para eliminar imagen
function eliminar_imagen($nombre_archivo) {
    if ($nombre_archivo && file_exists(UPLOAD_DIR . $nombre_archivo)) {
        unlink(UPLOAD_DIR . $nombre_archivo);
    }
}

// Función para formatear fechas
function formatear_fecha($fecha) {
    return date('d/m/Y H:i', strtotime($fecha));
}
?>