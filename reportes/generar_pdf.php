<?php
require('../admin/sesion.php');
validar_sesion();
require('../lib/fpdf/fpdf.php');
include('../conexion.php');

class PDF extends FPDF {
    // Cabecera de página
    function Header() {
        // Arial bold 15
        $this->SetFont('Arial', 'B', 15);
        // Movernos a la derecha
        $this->Cell(60);
        // Título
        $this->Cell(70, 10, 'Reporte del Sistema', 0, 0, 'C');
        // Salto de línea
        $this->Ln(20);
    }

    // Pie de página
    function Footer() {
        // Posición: a 1,5 cm del final
        $this->SetY(-15);
        // Arial italic 8
        $this->SetFont('Arial', 'I', 8);
        // Fecha y número de página
        $this->Cell(0, 10, 'Fecha: ' . date('d/m/Y H:i:s') . ' - Página ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}

$tipo = $_GET['tipo'] ?? 'productos';

// Control de permisos por tipo de reporte
if ($tipo === 'productos') {
    // Reporte de productos -> CRUD A -> administrador
    if (!es_administrador()) {
        die('Acceso denegado: requiere rol administrador.');
    }
} elseif ($tipo === 'proveedores') {
    // Reporte de proveedores -> CRUD B -> visitante
    if (!es_visitante()) {
        die('Acceso denegado: requiere rol visitante.');
    }
}

// Crear instancia de PDF
$pdf = new PDF();
$pdf->AliasNbPages(); // Para {nb} en el footer

// Agregar página
$pdf->AddPage();

$pdf->SetFont('Arial', '', 11);

try {
    switch($tipo) {
        case 'productos':
            $stmt = $conn->query("SELECT * FROM libros_utiles ORDER BY nombre");
            $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Título
            $pdf->Cell(0, 10, 'Reporte de Productos', 0, 1, 'C');
            $pdf->Ln(5);
            
            // Encabezados
            $pdf->SetFont('Arial', 'B', 11);
            $pdf->SetFillColor(200, 200, 200);
            $pdf->Cell(10, 7, 'ID', 1, 0, 'C', true);
            $pdf->Cell(60, 7, 'Nombre', 1, 0, 'C', true);
            $pdf->Cell(40, 7, utf8_decode('Categoría'), 1, 0, 'C', true);
            $pdf->Cell(30, 7, 'Precio', 1, 0, 'C', true);
            $pdf->Cell(30, 7, 'Stock', 1, 0, 'C', true);
            $pdf->Ln();
            
            // Datos
            $pdf->SetFont('Arial', '', 10);
            foreach($productos as $producto) {
                $pdf->Cell(10, 6, $producto['id'], 1);
                $pdf->Cell(60, 6, utf8_decode($producto['nombre']), 1);
                $pdf->Cell(40, 6, utf8_decode($producto['categoria']), 1);
                $pdf->Cell(30, 6, '$' . number_format($producto['precio'], 2), 1);
                $pdf->Cell(30, 6, $producto['stock'], 1);
                $pdf->Ln();
            }
            break;
            
        case 'proveedores':
            $stmt = $conn->query("SELECT * FROM proveedores ORDER BY nombre");
            $proveedores = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Título
            $pdf->Cell(0, 10, 'Reporte de Proveedores', 0, 1, 'C');
            $pdf->Ln(5);
            
            // Encabezados
            $pdf->SetFont('Arial', 'B', 11);
            $pdf->SetFillColor(200, 200, 200);
            $pdf->Cell(10, 7, 'ID', 1, 0, 'C', true);
            $pdf->Cell(60, 7, 'Nombre', 1, 0, 'C', true);
            $pdf->Cell(50, 7, 'Contacto', 1, 0, 'C', true);
            $pdf->Cell(60, 7, utf8_decode('Dirección'), 1, 0, 'C', true);
            $pdf->Ln();
            
            // Datos
            $pdf->SetFont('Arial', '', 10);
            foreach($proveedores as $proveedor) {
                $pdf->Cell(10, 6, $proveedor['id'], 1);
                $pdf->Cell(60, 6, utf8_decode($proveedor['nombre']), 1);
                $pdf->Cell(50, 6, utf8_decode($proveedor['contacto']), 1);
                $pdf->Cell(60, 6, utf8_decode($proveedor['direccion']), 1);
                $pdf->Ln();
            }
            break;
    }
    
    // Salida del PDF
    $pdf->Output('I', 'reporte_' . $tipo . '.pdf');
    
} catch(PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>