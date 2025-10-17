<?php
session_start();
include('../includes/header.php');
include('../conexion.php');
include('../admin/sesion.php');
include('../includes/funciones.php');

validar_sesion();

$mensaje = '';
$error = '';

// Obtener datos del usuario
try {
    $stmt = $conn->prepare("SELECT id, nombre, email, rol, foto_perfil FROM usuarios WHERE id = ?");
    $stmt->execute([$_SESSION['usuario_id']]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $error = "Error al obtener datos del usuario: " . $e->getMessage();
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password_actual = $_POST['password_actual'] ?? '';
    $password_nuevo = $_POST['password_nuevo'] ?? '';
    $password_confirmar = $_POST['password_confirmar'] ?? '';

    try {
        // Verificar si el email ya existe para otro usuario
        if ($email !== $usuario['email']) {
            $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
            $stmt->execute([$email, $_SESSION['usuario_id']]);
            if ($stmt->fetch()) {
                $error = 'Este email ya está registrado por otro usuario';
            }
        }

        if (empty($error)) {
            // Iniciar transacción
            $conn->beginTransaction();
            
            // Actualizar información básica
            $sql = "UPDATE usuarios SET nombre = ?, email = ?";
            $params = [$nombre, $email];

            // Procesar cambio de contraseña si se proporcionó
            if (!empty($password_actual) && !empty($password_nuevo)) {
                // Verificar contraseña actual
                $stmt = $conn->prepare("SELECT password FROM usuarios WHERE id = ?");
                $stmt->execute([$_SESSION['usuario_id']]);
                $user = $stmt->fetch();

                if (!password_verify($password_actual, $user['password'])) {
                    throw new Exception('La contraseña actual es incorrecta');
                }

                if ($password_nuevo !== $password_confirmar) {
                    throw new Exception('Las nuevas contraseñas no coinciden');
                }

                if (strlen($password_nuevo) < 6) {
                    throw new Exception('La nueva contraseña debe tener al menos 6 caracteres');
                }

                $sql .= ", password = ?";
                $params[] = password_hash($password_nuevo, PASSWORD_DEFAULT);
            }

            // Procesar imagen de perfil
            if (isset($_FILES['foto_perfil']) && !empty($_FILES['foto_perfil']['name'])) {
                $errores_imagen = validar_imagen($_FILES['foto_perfil']);
                if (!empty($errores_imagen)) {
                    throw new Exception(implode(", ", $errores_imagen));
                }

                $nombre_imagen = subir_imagen($_FILES['foto_perfil']);
                if ($nombre_imagen === false) {
                    throw new Exception('Error al subir la imagen de perfil');
                }

                // Eliminar foto anterior si existe
                if (!empty($usuario['foto_perfil'])) {
                    eliminar_imagen($usuario['foto_perfil']);
                }

                $sql .= ", foto_perfil = ?";
                $params[] = $nombre_imagen;
            }

            $sql .= " WHERE id = ?";
            $params[] = $_SESSION['usuario_id'];

            $stmt = $conn->prepare($sql);
            $stmt->execute($params);

            $conn->commit();
            $_SESSION['usuario_nombre'] = $nombre;
            $mensaje = 'Perfil actualizado correctamente';
            
            // Recargar datos del usuario
            $stmt = $conn->prepare("SELECT id, nombre, email, rol, foto_perfil FROM usuarios WHERE id = ?");
            $stmt->execute([$_SESSION['usuario_id']]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        }
    } catch(Exception $e) {
        $conn->rollBack();
        $error = $e->getMessage();
    }
}
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Mi Perfil</h4>
                </div>
                <div class="card-body">
                    <?php if ($mensaje): ?>
                        <div class="alert alert-success"><?php echo $mensaje; ?></div>
                    <?php endif; ?>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <div class="row mb-4">
                        <div class="col-md-4 text-center">
                            <?php if (!empty($usuario['foto_perfil'])): ?>
                                <img src="../uploads/productos/<?php echo htmlspecialchars($usuario['foto_perfil']); ?>" 
                                     alt="Foto de perfil" class="img-thumbnail rounded-circle mb-3" 
                                     style="width: 200px; height: 200px; object-fit: cover;">
                            <?php else: ?>
                                <img src="../img/default-profile.png" alt="Foto de perfil por defecto" 
                                     class="img-thumbnail rounded-circle mb-3"
                                     style="width: 200px; height: 200px; object-fit: cover;">
                            <?php endif; ?>
                            <div class="mb-3">
                                <strong>Rol:</strong> <?php echo ucfirst($usuario['rol']); ?>
                            </div>
                        </div>
                        
                        <div class="col-md-8">
                            <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                                <div class="mb-3">
                                    <label for="nombre" class="form-label">Nombre</label>
                                    <input type="text" class="form-control" id="nombre" name="nombre" required
                                           value="<?php echo htmlspecialchars($usuario['nombre']); ?>">
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" required
                                           value="<?php echo htmlspecialchars($usuario['email']); ?>">
                                </div>

                                <div class="mb-3">
                                    <label for="foto_perfil" class="form-label">Foto de Perfil</label>
                                    <input type="file" class="form-control" id="foto_perfil" name="foto_perfil" 
                                           accept="image/*">
                                    <div class="form-text">Formatos permitidos: JPG, PNG, GIF. Tamaño máximo: 2MB</div>
                                </div>

                                <hr>

                                <h5 class="mb-3">Cambiar Contraseña</h5>
                                <div class="mb-3">
                                    <label for="password_actual" class="form-label">Contraseña Actual</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="password_actual" 
                                               name="password_actual">
                                        <button class="btn btn-outline-secondary" type="button" 
                                                onclick="togglePassword('password_actual')">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="password_nuevo" class="form-label">Nueva Contraseña</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="password_nuevo" 
                                               name="password_nuevo">
                                        <button class="btn btn-outline-secondary" type="button" 
                                                onclick="togglePassword('password_nuevo')">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="password_confirmar" class="form-label">Confirmar Nueva Contraseña</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="password_confirmar" 
                                               name="password_confirmar">
                                        <button class="btn btn-outline-secondary" type="button" 
                                                onclick="togglePassword('password_confirmar')">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const icon = event.currentTarget.querySelector('i');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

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

<?php include('../includes/footer.php'); ?>