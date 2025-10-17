<?php
require('../admin/sesion.php');
validar_sesion();
require('../conexion.php');

// Establecer headers para descarga de Excel
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="reporte.xls"');
header('Pragma: no-cache');
header('Expires: 0');

$tipo = $_GET['tipo'] ?? 'productos';

try {
    echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
    echo "<Workbook xmlns=\"urn:schemas-microsoft-com:office:spreadsheet\">\n";
    echo "<Worksheet ss:Name=\"Reporte\">\n";
    echo "<Table>\n";

    switch($tipo) {
        case 'productos':
            // Encabezados
            echo "<Row>\n";
            echo "<Cell><Data ss:Type=\"String\">ID</Data></Cell>\n";
            echo "<Cell><Data ss:Type=\"String\">Nombre</Data></Cell>\n";
            echo "<Cell><Data ss:Type=\"String\">Categoría</Data></Cell>\n";
            echo "<Cell><Data ss:Type=\"String\">Precio</Data></Cell>\n";
            echo "<Cell><Data ss:Type=\"String\">Stock</Data></Cell>\n";
            echo "</Row>\n";

            // Datos
            $stmt = $conn->query("SELECT * FROM libros_utiles ORDER BY nombre");
            while($producto = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<Row>\n";
                echo "<Cell><Data ss:Type=\"Number\">" . $producto['id'] . "</Data></Cell>\n";
                echo "<Cell><Data ss:Type=\"String\">" . htmlspecialchars($producto['nombre']) . "</Data></Cell>\n";
                echo "<Cell><Data ss:Type=\"String\">" . htmlspecialchars($producto['categoria']) . "</Data></Cell>\n";
                echo "<Cell><Data ss:Type=\"Number\">" . $producto['precio'] . "</Data></Cell>\n";
                echo "<Cell><Data ss:Type=\"Number\">" . $producto['stock'] . "</Data></Cell>\n";
                echo "</Row>\n";
            }
            break;

        case 'proveedores':
            // Encabezados
            echo "<Row>\n";
            echo "<Cell><Data ss:Type=\"String\">ID</Data></Cell>\n";
            echo "<Cell><Data ss:Type=\"String\">Nombre</Data></Cell>\n";
            echo "<Cell><Data ss:Type=\"String\">Contacto</Data></Cell>\n";
            echo "<Cell><Data ss:Type=\"String\">Dirección</Data></Cell>\n";
            echo "</Row>\n";

            // Datos
            $stmt = $conn->query("SELECT * FROM proveedores ORDER BY nombre");
            while($proveedor = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<Row>\n";
                echo "<Cell><Data ss:Type=\"Number\">" . $proveedor['id'] . "</Data></Cell>\n";
                echo "<Cell><Data ss:Type=\"String\">" . htmlspecialchars($proveedor['nombre']) . "</Data></Cell>\n";
                echo "<Cell><Data ss:Type=\"String\">" . htmlspecialchars($proveedor['contacto']) . "</Data></Cell>\n";
                echo "<Cell><Data ss:Type=\"String\">" . htmlspecialchars($proveedor['direccion']) . "</Data></Cell>\n";
                echo "</Row>\n";
            }
            break;

        case 'usuarios':
            // Verificar si es administrador
            if (!es_admin()) {
                die("Acceso denegado");
            }

            // Encabezados
            echo "<Row>\n";
            echo "<Cell><Data ss:Type=\"String\">ID</Data></Cell>\n";
            echo "<Cell><Data ss:Type=\"String\">Nombre</Data></Cell>\n";
            echo "<Cell><Data ss:Type=\"String\">Email</Data></Cell>\n";
            echo "<Cell><Data ss:Type=\"String\">Rol</Data></Cell>\n";
            echo "<Cell><Data ss:Type=\"String\">Fecha Registro</Data></Cell>\n";
            echo "</Row>\n";

            // Datos
            $stmt = $conn->query("SELECT id, nombre, email, rol, fecha_registro FROM usuarios ORDER BY nombre");
            while($usuario = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<Row>\n";
                echo "<Cell><Data ss:Type=\"Number\">" . $usuario['id'] . "</Data></Cell>\n";
                echo "<Cell><Data ss:Type=\"String\">" . htmlspecialchars($usuario['nombre']) . "</Data></Cell>\n";
                echo "<Cell><Data ss:Type=\"String\">" . htmlspecialchars($usuario['email']) . "</Data></Cell>\n";
                echo "<Cell><Data ss:Type=\"String\">" . htmlspecialchars($usuario['rol']) . "</Data></Cell>\n";
                echo "<Cell><Data ss:Type=\"String\">" . $usuario['fecha_registro'] . "</Data></Cell>\n";
                echo "</Row>\n";
            }
            break;
    }

    echo "</Table>\n";
    echo "</Worksheet>\n";
    echo "</Workbook>";

} catch(PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>