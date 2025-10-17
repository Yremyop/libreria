<?php
require_once('../conexion.php');
// Requerir login y permiso CRUD A (administrador)
requiere_login();
verificar_permiso('A');
include('../includes/header.php');
include('../includes/funciones.php');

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

    // Validar imagen según el tipo seleccionado
    $tipo_imagen = $_POST['tipo_imagen'] ?? 'archivo';
    $nombre_imagen = null;

    if ($tipo_imagen === 'archivo' && isset($_FILES['imagen']) && !empty($_FILES['imagen']['name'])) {
        $errors = array_merge($errors, validar_imagen($_FILES['imagen']));
    } elseif ($tipo_imagen === 'url' && isset($_POST['imagen_url']) && !empty($_POST['imagen_url'])) {
        if (!filter_var($_POST['imagen_url'], FILTER_VALIDATE_URL)) {
            $errors[] = 'La URL de la imagen no es válida';
        }
    }

    if (empty($errors)) {
        try {
            if ($tipo_imagen === 'archivo' && isset($_FILES['imagen']) && !empty($_FILES['imagen']['name'])) {
                $nombre_imagen = subir_imagen($_FILES['imagen']);
                if ($nombre_imagen === false) {
                    throw new Exception('Error al subir la imagen');
                }
            } elseif ($tipo_imagen === 'url' && isset($_POST['imagen_url']) && !empty($_POST['imagen_url'])) {
                $nombre_imagen = $_POST['imagen_url'];
            }

            // Guardar producto en la base de datos
            $stmt = $conn->prepare("INSERT INTO libros_utiles (nombre, categoria, precio, stock, imagen) VALUES (?, ?, ?, ?, ?)");
            if ($stmt->execute([$nombre, $categoria, $precio, $stock, $nombre_imagen])) {
                header('Location: listar.php');
                exit;
            }
        } catch(Exception $e) {
            $errors[] = 'Error al guardar: ' . $e->getMessage();
            // Si hubo error y se subió una imagen, eliminarla
            if (isset($nombre_imagen)) {
                eliminar_imagen($nombre_imagen);
            }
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
            
            <form method="POST" class="needs-validation" enctype="multipart/form-data" novalidate>
                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input class="form-control" name="nombre" required 
                           value="<?php echo isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : ''; ?>">
                    <div class="invalid-feedback">
                        El nombre es obligatorio
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Imagen del Producto</label>
                    <div class="mb-2">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="tipo_imagen" id="tipo_archivo" value="archivo" checked onchange="toggleImageInput()">
                            <label class="form-check-label" for="tipo_archivo">Subir archivo</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="tipo_imagen" id="tipo_url" value="url" onchange="toggleImageInput()">
                            <label class="form-check-label" for="tipo_url">URL de imagen</label>
                        </div>
                    </div>
                    <div id="archivo_container">
                        <input type="file" class="form-control" name="imagen" accept="image/*" id="imagen_archivo">
                        <div class="form-text">Formatos permitidos: JPG, PNG, GIF. Tamaño máximo: 2MB</div>
                    </div>
                    <div id="url_container" style="display: none;">
                        <input type="url" class="form-control" name="imagen_url" id="imagen_url" placeholder="https://ejemplo.com/imagen.jpg">
                        <div class="form-text">Ingresa la URL de la imagen (debe ser una URL válida de imagen)</div>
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

// Función para alternar entre archivo y URL
function toggleImageInput() {
    const tipoArchivo = document.getElementById('tipo_archivo');
    const archivoContainer = document.getElementById('archivo_container');
    const urlContainer = document.getElementById('url_container');
    const imagenArchivo = document.getElementById('imagen_archivo');
    const imagenUrl = document.getElementById('imagen_url');

    if (tipoArchivo.checked) {
        archivoContainer.style.display = 'block';
        urlContainer.style.display = 'none';
        imagenUrl.value = ''; // Limpiar URL
    } else {
        archivoContainer.style.display = 'none';
        urlContainer.style.display = 'block';
        imagenArchivo.value = ''; // Limpiar archivo
    }
}
</script>

<?php include("../includes/footer.php"); ?>