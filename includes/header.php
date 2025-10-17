<?php
if (session_status() == PHP_SESSION_NONE) session_start();

// Permitir acceder sin login solo a estas páginas
$allowedScripts = ['login.php', 'create_default_users.php'];
$currentScript = basename($_SERVER['PHP_SELF']);
if (!isset($_SESSION['usuario_id']) && !in_array($currentScript, $allowedScripts)) {
  header('Location: /4bim/libreria2/admin/login.php');
  exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Librería & Papelería</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="/4bim/libreria2/css/estilos.css">
<script src="/4bim/libreria2/js/validaciones.js"></script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="/4bim/libreria2/index.php">Librería & Papelería</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link" href="/4bim/libreria2/catalogo/index.php">Catálogo</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/4bim/libreria2/productos/listar.php">Productos</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/4bim/libreria2/proveedores/listar.php">Proveedores</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/4bim/libreria2/noticias/listar.php">Noticias</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/4bim/libreria2/contacto/index.php">Contacto</a>
        </li>
        <?php if(isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] === 'administrador'): ?>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="reportesDropdown" role="button" data-bs-toggle="dropdown">
            Reportes
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/4bim/libreria2/reportes/generar_pdf.php?tipo=productos">Reporte de Productos</a></li>
            <li><a class="dropdown-item" href="/4bim/libreria2/reportes/generar_pdf.php?tipo=proveedores">Reporte de Proveedores</a></li>
          </ul>
        </li>
        <?php endif; ?>
      </ul>
      <ul class="navbar-nav">
        <?php if(isset($_SESSION['usuario_id'])): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
              <?php echo htmlspecialchars($_SESSION['usuario_nombre'] ?? $_SESSION['usuario_login']); ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="/4bim/libreria2/admin/perfil.php">Mi Perfil</a></li>
              <?php if($_SESSION['usuario_rol'] === 'administrador'): ?>
                <li><a class="dropdown-item" href="/4bim/libreria2/admin/usuarios.php">Gestionar Usuarios</a></li>
              <?php endif; ?>
              <li><hr class="dropdown-divider"></li>
              <li class="dropdown-item-text">
                <div class="dropdown-header px-0 text-muted small">Exportar datos</div>
              </li>
              <li><a class="dropdown-item" href="/4bim/libreria2/reportes/exportar_excel.php?tipo=productos">Exportar Productos</a></li>
              <li><a class="dropdown-item" href="/4bim/libreria2/reportes/generar_pdf.php?tipo=productos">PDF Productos</a></li>
              <?php if($_SESSION['usuario_rol'] === 'administrador'): ?>
                <li><a class="dropdown-item" href="/4bim/libreria2/reportes/exportar_excel.php?tipo=usuarios">Exportar Usuarios</a></li>
                <li><a class="dropdown-item" href="/4bim/libreria2/reportes/generar_pdf.php?tipo=usuarios">PDF Usuarios</a></li>
              <?php endif; ?>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="/4bim/libreria2/admin/logout.php">Cerrar Sesión</a></li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link" href="/4bim/libreria2/admin/login.php">Iniciar Sesión</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
