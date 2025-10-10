<?php include("includes/header.php"); ?>

<div class="container mt-5">
    <div class="text-center">
        <h1 class="mb-3">📚 Bienvenido a la Librería & Papelería</h1>
        <p class="lead">Sistema básico en PHP + MySQL</p>
        
        <div class="row mt-5">
            <div class="col-md-3">
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">📖 Libros y Útiles</h5>
                        <p class="card-text">Gestiona el inventario de productos</p>
                        <a href="productos/listar.php" class="btn btn-primary">Ver Productos</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">🏢 Proveedores</h5>
                        <p class="card-text">Administra tus proveedores</p>
                        <a href="proveedores/listar.php" class="btn btn-success">Ver Proveedores</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">📰 Noticias</h5>
                        <p class="card-text">Últimas actualizaciones</p>
                        <a href="noticias/listar.php" class="btn btn-info">Ver Noticias</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">📞 Contacto</h5>
                        <p class="card-text">Ponte en contacto con nosotros</p>
                        <a href="contacto/index.php" class="btn btn-warning">Contactar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>
