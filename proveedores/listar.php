<?php
include('../includes/header.php');
include('../conexion.php');

try {
    // Preparar la consulta
    $search = isset($_GET['q']) ? $_GET['q'] : '';
    
    if (!empty($search)) {
        $stmt = $conn->prepare("SELECT * FROM proveedores WHERE nombre LIKE ? OR direccion LIKE ? ORDER BY nombre ASC");
        $searchTerm = "%$search%";
        $stmt->execute([$searchTerm, $searchTerm]);
    } else {
        $stmt = $conn->prepare("SELECT * FROM proveedores ORDER BY nombre ASC");
        $stmt->execute();
    }
    
    $proveedores = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2>🏢 Proveedores</h2>
                <div>
                    <a href="agregar.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Agregar Proveedor
                    </a>
                </div>
            </div>

            <!-- Formulario de búsqueda -->
            <div class="card mb-3">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-10">
                            <input type="text" name="q" class="form-control"
                                   placeholder="Buscar por nombre o dirección"
                                   value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-primary w-100" type="submit">Buscar</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-primary">
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Contacto</th>
                                    <th>Dirección</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(isset($proveedores) && !empty($proveedores)): ?>
                                    <?php foreach($proveedores as $proveedor): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($proveedor['id']); ?></td>
                                            <td><?php echo htmlspecialchars($proveedor['nombre']); ?></td>
                                            <td><?php echo htmlspecialchars($proveedor['contacto']); ?></td>
                                            <td><?php echo htmlspecialchars($proveedor['direccion']); ?></td>
                                            <td>
                                                <a href="editar.php?id=<?php echo $proveedor['id']; ?>" 
                                                   class="btn btn-warning btn-sm">
                                                    Editar
                                                </a>
                                                <a href="eliminar.php?id=<?php echo $proveedor['id']; ?>" 
                                                   class="btn btn-danger btn-sm"
                                                   onclick="return confirm('¿Está seguro de eliminar este proveedor?')">
                                                    Eliminar
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center">No hay proveedores registrados</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
