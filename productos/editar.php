<?php
include('../includes/header.php');
include('../conexion.php');

$id = $_GET['id'] ?? null;
if (!$id) { 
    header('Location: listar.php'); 
    exit; 
}

try {
    // Recuperar producto
    $stmt = $conn->prepare("SELECT * FROM libros_utiles WHERE id = ?");
    $stmt->execute([$id]);
    $producto = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$producto) {
        header('Location: listar.php');
        exit;
    }
} catch(PDOException $e) {
    die("Error al recuperar el producto: " . $e->getMessage());
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $categoria = trim($_POST['categoria']);
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];

    // Validaciones
    if ($nombre === '') $errors[] = 'El nombre es obligatorio';
    if ($categoria === '') $errors[] = 'La categoría es obligatoria';
    if (!is_numeric($precio) || $precio < 0) $errors[] = 'Precio inválido';
    if (!is_numeric($stock) || $stock < 0) $errors[] = 'Stock inválido';

    if (empty($errors)) {
        try {
            $stmt = $conn->prepare("UPDATE libros_utiles SET nombre = ?, categoria = ?, precio = ?, stock = ? WHERE id = ?");
            if ($stmt->execute([$nombre, $categoria, $precio, $stock, $id])) {
                header('Location: listar.php');
                exit;
            }
        } catch(PDOException $e) {
            $errors[] = 'Error al actualizar: ' . $e->getMessage();
        }
    }
}
?>

<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h2>Editar Producto</h2>
        </div>
        <div class="card-body">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <?php echo implode('<br>', $errors); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="needs-validation" novalidate>
                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input class="form-control" name="nombre" required 
                           value="<?php echo htmlspecialchars($producto['nombre']); ?>">
                    <div class="invalid-feedback">
                        El nombre es obligatorio
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Categoría</label>
                    <input class="form-control" name="categoria" required 
                           value="<?php echo htmlspecialchars($producto['categoria']); ?>">
                    <div class="invalid-feedback">
                        La categoría es obligatoria
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Precio</label>
                    <input class="form-control" name="precio" type="number" step="0.01" required
                           value="<?php echo htmlspecialchars($producto['precio']); ?>">
                    <div class="invalid-feedback">
                        El precio es obligatorio y debe ser mayor o igual a 0
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Stock</label>
                    <input class="form-control" name="stock" type="number" required
                           value="<?php echo htmlspecialchars($producto['stock']); ?>">
                    <div class="invalid-feedback">
                        El stock es obligatorio y debe ser mayor o igual a 0
                    </div>
                </div>
                
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                    <a class="btn btn-secondary" href="listar.php">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Validación del formulario
(function () {
    'use strict'
    var forms = document.querySelectorAll('.needs-validation')
    Array.prototype.slice.call(forms)
        .forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }
                form.classList.add('was-validated')
            }, false)
        })
})()
</script>

<?php include("../includes/footer.php"); ?>