<?php
require './fpdf.php';
require '../../modelo/conexion.php';

// Consulta para obtener los datos de las familias
$sql_familias = "SELECT
                    f.id_familia,
                    CONCAT(p.nombre, ' ', p.apellido) AS jefe_familia,
                    p.cedula,
                    f.nombre_familia
                FROM
                    familias f
                JOIN
                    personas p ON f.id_jefe_familia = p.idper
                ORDER BY
                    f.nombre_familia";

$result_familias = $conexion->query($sql_familias);

// Consulta para obtener los cilindros por familia y tipo
$sql_cilindros = "SELECT 
                    id_familia, 
                    tipo_cilindro, 
                    COUNT(*) as cantidad 
                 FROM 
                    cilindros_gas 
                 GROUP BY 
                    id_familia, tipo_cilindro";
$result_cilindros = $conexion->query($sql_cilindros);

// Organizar los cilindros por familia
$cilindros_por_familia = [];
while ($row = $result_cilindros->fetch_assoc()) {
    $id_familia = $row['id_familia'];
    $tipo = $row['tipo_cilindro'];
    $cantidad = $row['cantidad'];
    
    if (!isset($cilindros_por_familia[$id_familia])) {
        // Inicializar todos los tipos con 0
        $cilindros_por_familia[$id_familia] = [
            'pequeño' => 0,
            'mediano' => 0,
            'grande' => 0
        ];
    }
    
    // Asignar la cantidad correcta según el tipo
    $cilindros_por_familia[$id_familia][$tipo] = $cantidad;
}

$pdf = new FPDF();
$pdf->AddPage();

// Agregar el cintillo (imagen) en la parte superior
$pdf->Image('cc.png', 10, 10, 190); // Ajusta las coordenadas (x,y) y el ancho según necesites
$pdf->Ln(30); // Espacio después de la imagen

// Título del reporte
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Reporte de Distribucion de Gas', 0, 1, 'C');
$pdf->Ln(10);

// Encabezados de la tabla
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(70, 10, 'Jefe de Familia', 1);
$pdf->Cell(30, 10, 'Cedula', 1);
$pdf->Cell(30, 10, 'Cilindro Peq.', 1);
$pdf->Cell(30, 10, 'Cilindro Med.', 1);
$pdf->Cell(30, 10, 'Cilindro Gr.', 1);
$pdf->Ln();

// Datos de las familias
$pdf->SetFont('Arial', '', 12);
while ($familia = $result_familias->fetch_assoc()) {
    $id_familia = $familia['id_familia'];
    
    // Obtener cantidades de cilindros para esta familia
    $pequeno = isset($cilindros_por_familia[$id_familia]['pequeño']) ? 
               $cilindros_por_familia[$id_familia]['pequeño'] : 0;
    $mediano = isset($cilindros_por_familia[$id_familia]['mediano']) ? 
               $cilindros_por_familia[$id_familia]['mediano'] : 0;
    $grande = isset($cilindros_por_familia[$id_familia]['grande']) ? 
              $cilindros_por_familia[$id_familia]['grande'] : 0;
    
    $pdf->Cell(70, 10, utf8_decode($familia['jefe_familia']), 1);
    $pdf->Cell(30, 10, $familia['cedula'], 1);
    $pdf->Cell(30, 10, $pequeno, 1, 0, 'C');
    $pdf->Cell(30, 10, $mediano, 1, 0, 'C');
    $pdf->Cell(30, 10, $grande, 1, 0, 'C');
    $pdf->Ln();
}

$pdf->Output();
?>