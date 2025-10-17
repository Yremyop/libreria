<?php
include('../includes/header.php');
include('../conexion.php');

// Obtener parámetros de filtro
$categoria = $_GET['categoria'] ?? '';
$buscar = $_GET['buscar'] ?? '';
$orden = $_GET['orden'] ?? 'nombre';
$direccion = $_GET['direccion'] ?? 'ASC';

try {
    // Preparar la consulta con filtros
    $sql = "SELECT * FROM catalogo_productos WHERE estado = 'activo'";
    $params = [];
    
    if (!empty($categoria)) {
        $sql .= " AND categoria = ?";
        $params[] = $categoria;
    }
    
    if (!empty($buscar)) {
        $sql .= " AND (nombre LIKE ? OR descripcion LIKE ?)";
        $buscar = "%$buscar%";
        $params[] = $buscar;
        $params[] = $buscar;
    }
    
    // Validar orden
    $ordenesValidos = ['nombre', 'precio', 'categoria', 'fecha_agregado'];
    $direccionesValidas = ['ASC', 'DESC'];
    
    if (!in_array($orden, $ordenesValidos)) $orden = 'nombre';
    if (!in_array($direccion, $direccionesValidas)) $direccion = 'ASC';
    
    $sql .= " ORDER BY $orden $direccion";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Obtener categorías para el filtro
    $stmtCat = $conn->query("SELECT DISTINCT categoria FROM catalogo_productos WHERE estado = 'activo' ORDER BY categoria");
    $categorias = $stmtCat->fetchAll(PDO::FETCH_COLUMN);
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<div class="container mt-4">
    <!-- Filtros -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label for="categoria" class="form-label">Categoría</label>
                    <select name="categoria" id="categoria" class="form-select">
                        <option value="">Todas las categorías</option>
                        <?php foreach($categorias as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat); ?>" 
                                    <?php echo $categoria === $cat ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-4">
                    <label for="buscar" class="form-label">Buscar</label>
                    <input type="text" class="form-control" id="buscar" name="buscar" 
                           value="<?php echo htmlspecialchars($buscar); ?>"
                           placeholder="Buscar por nombre o descripción">
                </div>
                
                <div class="col-md-3">
                    <label for="orden" class="form-label">Ordenar por</label>
                    <select name="orden" id="orden" class="form-select" onchange="this.form.submit()">
                        <option value="nombre" <?php echo $orden === 'nombre' ? 'selected' : ''; ?>>Nombre</option>
                        <option value="precio" <?php echo $orden === 'precio' ? 'selected' : ''; ?>>Precio</option>
                        <option value="categoria" <?php echo $orden === 'categoria' ? 'selected' : ''; ?>>Categoría</option>
                        <option value="fecha_agregado" <?php echo $orden === 'fecha_agregado' ? 'selected' : ''; ?>>Más recientes</option>
                    </select>
                </div>
                
                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Filtrar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Productos -->
    <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
        <?php foreach($productos as $producto): ?>
            <div class="col">
                <div class="card h-100">
                    <?php if (!empty($producto['imagen'])): ?>
                        <?php if (filter_var($producto['imagen'], FILTER_VALIDATE_URL)): ?>
                            <img src="<?php echo htmlspecialchars($producto['imagen']); ?>" 
                                 class="card-img-top" alt="<?php echo htmlspecialchars($producto['nombre']); ?>"
                                 style="height: 200px; object-fit: cover;">
                        <?php else: ?>
                            <img src="../uploads/productos/<?php echo htmlspecialchars($producto['imagen']); ?>" 
                                 class="card-img-top" alt="<?php echo htmlspecialchars($producto['nombre']); ?>"
                                 style="height: 200px; object-fit: cover;">
                        <?php endif; ?>
                    <?php else: ?>
                        <img src="../img/no-image.png" class="card-img-top" 
                             alt="Sin imagen" style="height: 200px; object-fit: cover;">
                    <?php endif; ?>
                    
                    <?php if ($producto['destacado']): ?>
                        <div class="position-absolute top-0 start-0 p-2">
                            <span class="badge bg-warning">Destacado</span>
                        </div>
                    <?php endif; ?>
                    
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($producto['nombre']); ?></h5>
                        <p class="card-text text-muted small">
                            <?php echo htmlspecialchars($producto['categoria']); ?>
                        </p>
                        <p class="card-text">
                            <?php 
                            $descripcion = htmlspecialchars($producto['descripcion']);
                            echo strlen($descripcion) > 100 ? 
                                 substr($descripcion, 0, 100) . '...' : 
                                 $descripcion; 
                            ?>
                        </p>
                    </div>
                    
                    <div class="card-footer d-flex justify-content-between align-items-center">
                        <span class="h5 mb-0">$<?php echo number_format($producto['precio'], 2); ?></span>
                        <button type="button" class="btn btn-primary btn-sm" 
                                onclick="verDetalles(<?php echo $producto['id']; ?>)">
                            Ver detalles
                        </button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if (empty($productos)): ?>
        <div class="alert alert-info text-center">
            No se encontraron productos que coincidan con los criterios de búsqueda.
        </div>
    <?php endif; ?>
</div>

<!-- Modal de Detalles -->
<div class="modal fade" id="modalDetalles" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalles del Producto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <img src="" id="modalImagen" class="img-fluid rounded" alt="Imagen del producto">
                    </div>
                    <div class="col-md-6">
                        <h4 id="modalNombre"></h4>
                        <p class="text-muted" id="modalCategoria"></p>
                        <h5 class="text-primary" id="modalPrecio"></h5>
                        <p id="modalDescripcion"></p>
                        <div id="modalEspecificaciones"></div>
                        <p class="mb-0">
                            <strong>Stock disponible:</strong> 
                            <span id="modalStock"></span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function verDetalles(id) {
    fetch(`obtener_producto.php?id=${id}`)
        .then(response => response.json())
        .then(producto => {
            document.getElementById('modalNombre').textContent = producto.nombre;
            document.getElementById('modalCategoria').textContent = producto.categoria;
            document.getElementById('modalPrecio').textContent = `$${parseFloat(producto.precio).toFixed(2)}`;
            document.getElementById('modalDescripcion').textContent = producto.descripcion;
            document.getElementById('modalStock').textContent = producto.stock;
            
            // Imagen
            const modalImagen = document.getElementById('modalImagen');
            if (producto.imagen) {
                if (producto.imagen.startsWith('http://') || producto.imagen.startsWith('https://')) {
                    modalImagen.src = producto.imagen;
                } else {
                    modalImagen.src = `../uploads/productos/${producto.imagen}`;
                }
            } else {
                modalImagen.src = '../img/no-image.png';
            }
            
            // Especificaciones
            const especificacionesDiv = document.getElementById('modalEspecificaciones');
            especificacionesDiv.innerHTML = '';
            if (producto.especificaciones) {
                const specs = JSON.parse(producto.especificaciones);
                if (Object.keys(specs).length > 0) {
                    const ul = document.createElement('ul');
                    ul.className = 'list-unstyled';
                    for (const [key, value] of Object.entries(specs)) {
                        const li = document.createElement('li');
                        li.innerHTML = `<strong>${key}:</strong> ${value}`;
                        ul.appendChild(li);
                    }
                    especificacionesDiv.appendChild(ul);
                }
            }
            
            // Mostrar modal
            const modal = new bootstrap.Modal(document.getElementById('modalDetalles'));
            modal.show();
        })
        .catch(error => console.error('Error:', error));
}
</script>

<?php include('../includes/footer.php'); ?>