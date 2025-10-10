<?php
include('../includes/header.php');
include('../conexion.php');

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $categoria = trim($_POST['categoria']);
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];

    // Validaciones
    if ($nombre === '') $errors[] = 'La nombre es obligatorip';
    if ($categoria === '') $errors[] = 'La categoría es obligatoria';
    if (!is_numeric($precio) || $precio < 0) $errors[] = 'Precio inválido';
    if (!is_numeric($stock) || $stock < 0) $errors[] = 'Stock inválido';

    if (empty($errors)) {
        try {
            $stmt = $conn->prepare("INSERT INTO libros_utiles (nombre, categoria, precio, stock) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$nombre, $categoria, $precio, $stock])) {
                header('Location: listar.php');
                exit;
            }
        } catch(PDOException $e) {
            $errors[] = 'Error al guardar: ' . $e->getMessage();
        }
    }
}
?>

<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h2>Agregar Producto</h2>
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
                           value="<?php echo isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : ''; ?>">
                    <div class="invalid-feedback">
                        El nombre es obligatorio
                    </div>
                </div>    
            <div class="mb-3">
                    <label class="form-label">Categoría</label>
                    <input class="form-control" name="categoria" required 
                           value="<?php echo isset($_POST['categoria']) ? htmlspecialchars($_POST['categoria']) : ''; ?>">
                    <div class="invalid-feedback">
                        La categoría es obligatoria
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Precio</label>
                    <input class="form-control" name="precio" type="number" step="0.01" required
                           value="<?php echo isset($_POST['precio']) ? htmlspecialchars($_POST['precio']) : ''; ?>">
                    <div class="invalid-feedback">
                        El precio es obligatorio y debe ser mayor o igual a 0
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Stock</label>
                    <input class="form-control" name="stock" type="number" required
                           value="<?php echo isset($_POST['stock']) ? htmlspecialchars($_POST['stock']) : ''; ?>">
                    <div class="invalid-feedback">
                        El stock es obligatorio y debe ser mayor o igual a 0
                    </div>
                </div>
                
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Guardar</button>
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