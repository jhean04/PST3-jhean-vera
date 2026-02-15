<?php
require './fpdf.php';
require '../../modelo/conexion.php';

// Consulta para obtener los datos de las familias y sus integrantes
$sql = "SELECT 
            p.idper,
            p.nombre,
            p.apellido,
            p.cedula,
            p.genero,
            p.fechaN,
            TIMESTAMPDIFF(YEAR, p.fechaN, CURDATE()) AS edad,
            CASE p.nacionalidad WHEN 'V' THEN 'V' ELSE 'E' END AS nacionalidad,
            p.parentesco,
            p.discapacidad,
            c.telefono,
            c.correo AS correo_persona,
            d.num_casa,
            d.centro_votacion,
            e.grado_instruccion,
            t.ocupacion,
            t.lugar_trabajo,
            v.serial,
            v.codigo,
            v.beneficios,
            f.nombre_familia,
            IF(inf.es_jefe = 1, 'Jefe', 'Integrante') AS tipo_familiar
        FROM 
            personas p
        LEFT JOIN 
            contacto c ON p.idper = c.idper
        LEFT JOIN 
            domicilio d ON p.idper = d.idper
        LEFT JOIN 
            educacion e ON p.idper = e.idper
        LEFT JOIN 
            trabajo t ON p.idper = t.idper
        LEFT JOIN 
            votacion v ON p.idper = v.idper
        LEFT JOIN 
            integrantes_familia inf ON p.idper = inf.id_persona
        LEFT JOIN 
            familias f ON inf.id_familia = f.id_familia
        ORDER BY 
            f.nombre_familia, inf.es_jefe DESC, p.apellido, p.nombre";

$result = $conexion->query($sql);

$pdf = new FPDF('L', 'mm', 'A4'); // Orientación horizontal
$pdf->AddPage();

// Agregar el cintillo (imagen) en la parte superior
$pdf->Image('cc.png', 10, 10, 270); // Ajustado para orientación horizontal (ancho mayor)
$pdf->Ln(25); // Espacio después de la imagen

// Título del reporte
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Censo global San Dieguito', 0, 1, 'C');
$pdf->Ln(5);

// Configuración de columnas
$header = array(
    'Nombre', 'Apellido','Nac.', 'Cédula', 'Sexo', 
    'Edad',  'Parent.', 'Teléfono', 'Correo',
    'Instrucción', 'Ocupación', 'Lugar Trab.', 
    'Serial', 'Código','Centro de Votacion'
);

// Anchos de columnas (suman aproximadamente 280mm para A4 horizontal)
$w = array(20, 20, 8, 15, 8, 8, 11, 20, 40, 20, 20, 20, 18, 18, 30 );

// Encabezados
$pdf->SetFont('Arial', 'B', 8);
for($i = 0; $i < count($header); $i++) {
    $pdf->Cell($w[$i], 7, utf8_decode($header[$i]), 1, 0, 'C');
}
$pdf->Ln();

// Datos
$pdf->SetFont('Arial', '', 8);
$current_family = '';
while($row = $result->fetch_assoc()) {
    // Mostrar nombre de familia solo cuando cambie
    if($current_family != $row['nombre_familia']) {
        $current_family = $row['nombre_familia'];
        $family_cell = utf8_decode($current_family);
    } else {
        $family_cell = '';
    }
    

    $pdf->Cell($w[0], 6, utf8_decode($row['nombre']), 'LR');
    $pdf->Cell($w[1], 6, utf8_decode($row['apellido']), 'LR');
    $pdf->Cell($w[2], 6, $row['nacionalidad'], 'LR', 0, 'C');
    $pdf->Cell($w[3], 6, $row['cedula'], 'LR');
    $pdf->Cell($w[4], 6, utf8_decode(substr($row['genero'], 0, 1)), 'LR', 0, 'C');
    $pdf->Cell($w[5], 6, $row['edad'], 'LR', 0, 'C');
    $pdf->Cell($w[6], 6, utf8_decode($row['parentesco']), 'LR', 0, 'C');
    $pdf->Cell($w[7], 6, $row['telefono'], 'LR');
    $pdf->Cell($w[8], 6, utf8_decode($row['correo_persona']), 'LR');
    $pdf->Cell($w[9], 6, utf8_decode($row['grado_instruccion']), 'LR');
    $pdf->Cell($w[10], 6, utf8_decode($row['ocupacion']), 'LR');
    $pdf->Cell($w[11], 6, utf8_decode($row['lugar_trabajo']), 'LR');
    $pdf->Cell($w[12], 6, $row['serial'], 'LR');
    $pdf->Cell($w[13], 6, $row['codigo'], 'LR');
    $pdf->Cell($w[14], 6, utf8_decode($row['centro_votacion']), 'LR');
    $pdf->Ln();
}

// Línea de cierre
$pdf->Cell(array_sum($w), 0, '', 'T');

$pdf->Output();
?>