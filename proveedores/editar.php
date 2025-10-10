<?php
include('../includes/header.php');
include('../conexion.php');

$id = $_GET['id'] ?? null;
if (!$id) { 
    header('Location: listar.php'); 
    exit; 
}

try {
    // Recuperar proveedor
    $stmt = $conn->prepare("SELECT * FROM proveedores WHERE id = ?");
    $stmt->execute([$id]);
    $proveedor = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$proveedor) {
        header('Location: listar.php');
        exit;
    }
} catch(PDOException $e) {
    die("Error al recuperar el proveedor: " . $e->getMessage());
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $contacto = trim($_POST['contacto']);
    $direccion = trim($_POST['direccion']);

    // Validaciones
    if ($nombre === '') $errors[] = 'El nombre es obligatorio';
    if ($contacto === '') $errors[] = 'El contacto es obligatorio';
    if ($direccion === '') $errors[] = 'La dirección es obligatoria';

    if (empty($errors)) {
        try {
            $stmt = $conn->prepare("UPDATE proveedores SET nombre = ?, contacto = ?, direccion = ? WHERE id = ?");
            if ($stmt->execute([$nombre, $contacto, $direccion, $id])) {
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
            <h2>Editar Proveedor</h2>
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
                           value="<?php echo htmlspecialchars($proveedor['nombre']); ?>">
                    <div class="invalid-feedback">
                        El nombre es obligatorio
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Contacto</label>
                    <input class="form-control" name="contacto" required
                           value="<?php echo htmlspecialchars($proveedor['contacto']); ?>">
                    <div class="invalid-feedback">
                        El contacto es obligatorio
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Dirección</label>
                    <textarea class="form-control" name="direccion" required rows="3"><?php echo htmlspecialchars($proveedor['direccion']); ?></textarea>
                    <div class="invalid-feedback">
                        La dirección es obligatoria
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