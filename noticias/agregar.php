<?php
include("../includes/header.php");
include("../conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST['titulo'];
    $contenido = $_POST['contenido'];
    $fecha = date('Y-m-d H:i:s');
    
    $stmt = $conn->prepare("INSERT INTO noticias (titulo, contenido, fecha) VALUES (?, ?, ?)");
    try {
        $stmt->execute([$titulo, $contenido, $fecha]);
        header("Location: listar.php");
        exit();
    } catch(PDOException $e) {
        $error = "Error al agregar la noticia: " . $e->getMessage();
    }
}
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h2>Agregar Nueva Noticia</h2>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" class="needs-validation" novalidate>
                <div class="mb-3">
                    <label for="titulo" class="form-label">Título</label>
                    <input type="text" class="form-control" id="titulo" name="titulo" required>
                    <div class="invalid-feedback">
                        Por favor ingrese un título
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="contenido" class="form-label">Contenido</label>
                    <textarea class="form-control" id="contenido" name="contenido" rows="5" required></textarea>
                    <div class="invalid-feedback">
                        Por favor ingrese el contenido
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">Guardar Noticia</button>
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