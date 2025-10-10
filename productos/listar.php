<?php
include('../includes/header.php');
include('../conexion.php');

try {
    // Obtener categorías únicas para el filtro
    $stmtCategorias = $conn->query("SELECT DISTINCT categoria FROM libros_utiles ORDER BY categoria");
    $categorias = $stmtCategorias->fetchAll(PDO::FETCH_COLUMN);

    // Preparar la consulta según los filtros
    $where = [];
    $params = [];
    
    // Filtro por categoría
    if (!empty($_GET['categoria'])) {
        $where[] = "categoria = ?";
        $params[] = $_GET['categoria'];
    }

    // Filtro por búsqueda
    if (!empty($_GET['buscar'])) {
        $where[] = "(nombre LIKE ? OR categoria LIKE ? OR id LIKE ?)";
        $buscar = "%" . $_GET['buscar'] . "%";
        $params[] = $buscar;
        $params[] = $buscar;
        $params[] = $buscar;
    }

    // Construir la consulta
    $sql = "SELECT id, nombre, categoria, precio, stock FROM libros_utiles";
    if (!empty($where)) {
        $sql .= " WHERE " . implode(" AND ", $where);
    }
    $sql .= " ORDER BY nombre ASC";

    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2>📚 Libros y Útiles</h2>
                <a href="agregar.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Agregar Nuevo Producto
                </a>
            </div>

            <!-- Filtros -->
            <div class="card mb-3">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-4">
                            <label for="categoria" class="form-label">Filtrar por Categoría</label>
                            <select name="categoria" id="categoria" class="form-select">
                                <option value="">Todas las categorías</option>
                                <?php foreach($categorias as $cat): ?>
                                    <option value="<?php echo htmlspecialchars($cat); ?>"
                                            <?php echo (isset($_GET['categoria']) && $_GET['categoria'] == $cat) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="buscar" class="form-label">Buscar</label>
                            <input type="text" class="form-control" id="buscar" name="buscar" 
                                   placeholder="Buscar por nombre, categoría o ID"
                                   value="<?php echo isset($_GET['buscar']) ? htmlspecialchars($_GET['buscar']) : ''; ?>">
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">Filtrar</button>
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
                                    <th>Categoría</th>
                                    <th>Precio</th>
                                    <th>Stock</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(isset($productos) && !empty($productos)): ?>
                                    <?php foreach($productos as $producto): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($producto['id']); ?></td>
                                            <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                                            <td><?php echo htmlspecialchars($producto['categoria']); ?></td>
                                            <td>$<?php echo number_format($producto['precio'], 2); ?></td>
                                            <td><?php echo htmlspecialchars($producto['stock']); ?></td>
                                            <td>
                                                <a href="editar.php?id=<?php echo $producto['id']; ?>" 
                                                   class="btn btn-warning btn-sm">
                                                    Editar
                                                </a>
                                                <a href="eliminar.php?id=<?php echo $producto['id']; ?>" 
                                                   class="btn btn-danger btn-sm"
                                                   onclick="return confirm('¿Está seguro de eliminar este producto?')">
                                                    Eliminar
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center">No hay productos registrados</td>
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
