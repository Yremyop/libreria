<?php
include("../includes/header.php");
include("../conexion.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Obtener los datos de la noticia
    $stmt = $conn->prepare("SELECT * FROM noticias WHERE id = ?");
    $stmt->execute([$id]);
    $noticia = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$noticia) {
        header("Location: listar.php");
        exit();
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $titulo = $_POST['titulo'];
    $contenido = $_POST['contenido'];
    
    $stmt = $conn->prepare("UPDATE noticias SET titulo = ?, contenido = ? WHERE id = ?");
    try {
        $stmt->execute([$titulo, $contenido, $id]);
        header("Location: listar.php");
        exit();
    } catch(PDOException $e) {
        $error = "Error al actualizar la noticia: " . $e->getMessage();
    }
}
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h2>Editar Noticia</h2>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" class="needs-validation" novalidate>
                <input type="hidden" name="id" value="<?php echo $noticia['id']; ?>">
                
                <div class="mb-3">
                    <label for="titulo" class="form-label">Título</label>
                    <input type="text" class="form-control" id="titulo" name="titulo" value="<?php echo $noticia['titulo']; ?>" required>
                    <div class="invalid-feedback">
                        Por favor ingrese un título
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="contenido" class="form-label">Contenido</label>
                    <textarea class="form-control" id="contenido" name="contenido" rows="5" required><?php echo $noticia['contenido']; ?></textarea>
                    <div class="invalid-feedback">
                        Por favor ingrese el contenido
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">Actualizar Noticia</button>
                <a href="listar.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>

<script>
// Validación de Bootstrap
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