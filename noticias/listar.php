<?php
include("../includes/header.php");
include("../conexion.php");

$stmt = $conn->prepare("SELECT * FROM noticias ORDER BY fecha DESC");
$stmt->execute();
$noticias = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <h2>Noticias</h2>
            <a href="agregar.php" class="btn btn-primary mb-3">Nueva Noticia</a>
            
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Título</th>
                            <th>Contenido</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($noticias as $noticia): ?>
                        <tr>
                            <td><?php echo $noticia['id']; ?></td>
                            <td><?php echo $noticia['titulo']; ?></td>
                            <td><?php echo substr($noticia['contenido'], 0, 100) . '...'; ?></td>
                            <td><?php echo $noticia['fecha']; ?></td>
                            <td>
                                <a href="editar.php?id=<?php echo $noticia['id']; ?>" class="btn btn-sm btn-warning">Editar</a>
                                <a href="eliminar.php?id=<?php echo $noticia['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de eliminar esta noticia?')">Eliminar</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include("../includes/footer.php"); ?>