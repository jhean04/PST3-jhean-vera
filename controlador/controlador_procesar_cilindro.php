<?php
session_start();
require '../modelo/conexion.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_familia = $_POST['id_familia'];
    $tipo_cilindro = $_POST['tipo_cilindro'];
    $fecha_asignacion = $_POST['fecha_asignacion'] ?? date('Y-m-d');
    $observaciones = $_POST['observaciones'];
    
    try {
        // Insertar el cilindro en la base de datos
        $sql = "INSERT INTO cilindros_gas (id_familia, tipo_cilindro, fecha_asignacion, observaciones)
                VALUES (?, ?, ?, ?)";
        
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("isss", $id_familia, $tipo_cilindro, $fecha_asignacion, $observaciones);
        
        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => 'Cilindro asignado correctamente'
            ]);
        } else {
            throw new Exception("Error al ejecutar la consulta");
        }
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error al asignar el cilindro: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Método no permitido'
    ]);
}
exit();
?>