-- Estructura de la tabla catalogo_productos
CREATE TABLE catalogo_productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL,
    imagen VARCHAR(255),
    categoria VARCHAR(50) NOT NULL,
    destacado BOOLEAN DEFAULT FALSE,
    stock INT NOT NULL DEFAULT 0,
    fecha_agregado TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    especificaciones JSON,
    estado ENUM('activo', 'inactivo') DEFAULT 'activo'
);