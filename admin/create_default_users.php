<?php
// Script para crear usuarios por defecto (admin y visit) con contraseñas hasheadas.
// Ejecutar manualmente una vez: php create_default_users.php
require_once __DIR__ . '/../conexion.php';

try {
    // Verificar si ya existen los usuarios
    $stmt = $conn->prepare("SELECT COUNT(*) FROM usuarios");
    $stmt->execute();
    $count = $stmt->fetchColumn();

    if ($count > 0) {
        echo "La tabla usuarios ya contiene registros. Abortando.\n";
        exit;
    }

    $users = [
        ['login' => 'admin', 'password' => password_hash('123456', PASSWORD_DEFAULT), 'rol' => 'administrador'],
        ['login' => 'visit', 'password' => password_hash('123456', PASSWORD_DEFAULT), 'rol' => 'visitante']
    ];

    $stmt = $conn->prepare("INSERT INTO usuarios (login, password, rol) VALUES (?, ?, ?)");
    foreach ($users as $u) {
        $stmt->execute([$u['login'], $u['password'], $u['rol']]);
        echo "Usuario {$u['login']} creado.\n";
    }

    echo "Usuarios por defecto creados correctamente.\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

?>
