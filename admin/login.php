<?php
session_start();
include('../includes/header.php');
include('../conexion.php');

// Verificar si hay usuarios registrados
$stmt = $conn->query("SELECT COUNT(*) FROM usuarios");
$count = $stmt->fetchColumn();

// Si no hay usuarios, redirigir al registro (o instruir a ejecutar create_default_users)
if ($count === 0) {
    $error = 'No hay usuarios registrados. Ejecuta admin/create_default_users.php para crear usuarios por defecto.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login']);
    $password = $_POST['password'];
    
    try {
        $stmt = $conn->prepare("SELECT iduser, login, password, rol FROM usuarios WHERE login = ? AND estado = 'activo'");
        $stmt->execute([$login]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($usuario && password_verify($password, $usuario['password'])) {
            // Establecer sesión con iduser y rol
            $_SESSION['usuario_id'] = $usuario['iduser'];
            $_SESSION['usuario_login'] = $usuario['login'];
            $_SESSION['usuario_rol'] = $usuario['rol'];
            
            header('Location: ../index.php');
            exit;
        } else {
            $error = 'Credenciales inválidas';
        }
    } catch(PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="text-center">Iniciar Sesión</h4>
                </div>
                <div class="card-body">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                            <div class="invalid-feedback">
                                Por favor ingrese un email válido
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password" name="password" required>
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <div class="invalid-feedback">
                                    Por favor ingrese su contraseña
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Iniciar Sesión</button>
                            <div class="text-center mt-3">
                                ¿No tienes cuenta? <a href="register_user.php" class="text-decoration-none">Regístrate aquí</a>
                            </div>
                        </div>

                        <script>
                        document.getElementById('togglePassword').addEventListener('click', function (e) {
                            const password = document.getElementById('password');
                            const icon = this.querySelector('i');
                            
                            // Cambiar el tipo de input
                            if (password.type === 'password') {
                                password.type = 'text';
                                icon.classList.remove('fa-eye');
                                icon.classList.add('fa-eye-slash');
                            } else {
                                password.type = 'password';
                                icon.classList.remove('fa-eye-slash');
                                icon.classList.add('fa-eye');
                            }
                        });
                        </script>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>