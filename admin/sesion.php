<?php
session_start();

function validar_sesion() {
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: /4bim/libreria2/admin/login.php');
        exit;
    }
}

function es_admin() {
    return isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] === 'admin';
}

function validar_admin() {
    validar_sesion();
    if (!es_admin()) {
        header('Location: /4bim/libreria2/index.php');
        exit;
    }
}
?>