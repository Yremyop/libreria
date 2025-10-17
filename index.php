<?php include("includes/header.php"); ?>

<div class="container mt-5" >
    <div class="text-center">
        <h1 class="mb-3">Bienvenido a la Librería & Papelería</h1>
        <p class="lead"></p>
        <img src="img/lib.jpg"  width="500">        
        <div class="row mt-5">
            <div class="col-md-3">
                <div class="card mb-4">
                    <div class="card-body">
                        <img src="img/lib2.jpg" width="120">
                        <h5 class="card-title">Libros y Útiles</h5>
                        <p class="card-text">Gestiona el inventario de productos</p>
                        <a href="productos/listar.php" class="btn btn-primary">Ver Productos</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card mb-4">
                    <div class="card-body">
                        <img src="img/prov.jpg" width="100">
                        <h5 class="card-title">Proveedores</h5>
                        <p class="card-text">Administra tus proveedores</p>
                        <a href="proveedores/listar.php" class="btn btn-success">Ver Proveedores</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card mb-4">
                    <div class="card-body">
                        <img src="img/not.jpg" width="150">
                        <h5 class="card-title">Noticias</h5>
                        <p class="card-text">Últimas actualizaciones</p>
                        <a href="noticias/listar.php" class="btn btn-info">Ver Noticias</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card mb-4">
                    <div class="card-body">
                        <img src="img/cont.png" width="100">
                        <h5 class="card-title">Contacto</h5>
                        <p class="card-text">Ponte en contacto con nosotros</p>
                        <a href="contacto/index.php" class="btn btn-warning">Contactar</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card mb-4">
                    <div class="card-body">
                        <img src="img/reporte.png" width="100">
                        <h5 class="card-title">Reportes</h5>
                        <p class="card-text">Generar reportes PDF y Excel</p>
                        <div class="d-grid gap-2">
                            <a href="reportes/generar_pdf.php?tipo=productos" class="btn btn-info btn-sm">PDF Productos</a>
                            <a href="reportes/exportar_excel.php?tipo=productos" class="btn btn-success btn-sm">Excel Productos</a>
                        </div>
                    </div>
                </div>
            </div>

            <?php if(isset($_SESSION['usuario_id'])): ?>
            <div class="col-md-3">
                <div class="card mb-4">
                    <div class="card-body">
                        <img src="img/profile.png" width="100">
                        <h5 class="card-title">Mi Cuenta</h5>
                        <p class="card-text">Gestiona tu perfil y preferencias</p>
                        <div class="d-grid gap-2">
                            <a href="admin/perfil.php" class="btn btn-primary">Mi Perfil</a>
                            <?php if(isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] === 'admin'): ?>
                                <a href="admin/usuarios.php" class="btn btn-secondary">Gestionar Usuarios</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <div class="col-md-3">
                <div class="card mb-4">
                    <div class="card-body">
                        <img src="img/catalog.png" width="100">
                        <h5 class="card-title">Catálogo</h5>
                        <p class="card-text">Ver catálogo de productos</p>
                        <a href="catalogo/index.php" class="btn btn-warning">Ver Catálogo</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>
