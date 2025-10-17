<?php
session_start();

function validar_sesion() {
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: /4bim/libreria2/admin/login.php');
        exit;
    }
}

function es_administrador() {
    return isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] === 'administrador';
}

function es_visitante() {
    return isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] === 'visitante';
}

function validar_administrador() {
    validar_sesion();
    if (!es_administrador()) {
        header('Location: /4bim/libreria2/index.php');
        exit;
    }
}

function validar_visitante() {
    validar_sesion();
    if (!es_visitante()) {
        header('Location: /4bim/libreria2/index.php');
        exit;
    }
}
?>