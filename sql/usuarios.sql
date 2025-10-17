-- Estructura de la tabla usuarios para control de accesos del sistema
-- Nota: esta tabla usa columnas compatibles con la lógica de autenticación
CREATE TABLE IF NOT EXISTS usuarios (
    iduser INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('administrador','visitante') NOT NULL DEFAULT 'visitante',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('activo','inactivo') NOT NULL DEFAULT 'activo'
);

-- NOTA: no insertamos contraseñas en texto plano aquí. Usa el script
-- admin/create_default_users.php para crear los usuarios por primera vez