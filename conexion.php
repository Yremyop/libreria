<?php
$host = 'localhost:33065';
$dbname = 'libreriap';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    // Establecer el modo de error PDO a excepción
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Establecer el modo de caracteres a UTF-8
    $conn->exec("SET NAMES 'utf8'");

    // Iniciar sesión si no está iniciada
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
} catch(PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// Función para verificar si el usuario está logueado
function requiere_login() {
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: /4bim/libreria2/admin/login.php');
        exit();
    }
}

// Función para verificar credenciales de usuario y establecer sesión
function verificar_usuario($login, $password) {
    global $conn;
    try {
        $stmt = $conn->prepare("SELECT iduser, login, rol, password FROM usuarios WHERE login = ?");
        $stmt->execute([$login]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($password, $usuario['password'])) {
            $_SESSION['usuario_id'] = $usuario['iduser'];
            $_SESSION['usuario_rol'] = $usuario['rol'];
            $_SESSION['usuario_login'] = $usuario['login'];
            return true;
        }
        return false;
    } catch(PDOException $e) {
        die("Error en verificación: " . $e->getMessage());
    }
}

// Función para verificar si el usuario es administrador
function es_administrador() {
    return isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] === 'administrador';
}

// Función para verificar si el usuario es visitante
function es_visitante() {
    return isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] === 'visitante';
}

// Función para verificar permisos de acceso según el tipo de CRUD
function verificar_permiso($tipo_crud) {
    if (!isset($_SESSION['usuario_rol'])) {
        header('Location: /4bim/libreria2/admin/login.php');
        exit();
    }

    if ($tipo_crud === 'A' && !es_administrador()) {
        header('Location: /4bim/libreria2/admin/acceso_denegado.php');
        exit();
    }

    if ($tipo_crud === 'B' && !es_visitante()) {
        header('Location: /4bim/libreria2/admin/acceso_denegado.php');
        exit();
    }
}
?>
