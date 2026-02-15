<?php
session_start();
require '../modelo/conexion.php';

header('Content-Type: application/json');

$id_cilindro = $_GET['id'] ?? 0;
$id_familia = $_GET['id_familia'] ?? 0;

if ($id_cilindro > 0 && $id_familia > 0) {
    try {
        // Iniciar transacción para mayor seguridad
        $conexion->begin_transaction();
        
        // Eliminar el cilindro
        $sql = "DELETE FROM cilindros_gas WHERE id_cilindro = ?";
        $stmt = $conexion->prepare($sql);
        
        if (!$stmt) {
            throw new Exception("Error al preparar la consulta: " . $conexion->error);
        }
        
        $stmt->bind_param("i", $id_cilindro);
        $resultado = $stmt->execute();
        
        if (!$resultado) {
            throw new Exception("Error al ejecutar la consulta: " . $stmt->error);
        }
        
        // Confirmar la transacción si todo salió bien
        $conexion->commit();
        
        echo json_encode([
            'success' => true,
            'message' => 'Cilindro eliminado correctamente'
        ]);
        exit();
        
    } catch (Exception $e) {
        // Revertir la transacción en caso de error
        $conexion->rollback();
        
        // Registrar el error (opcional)
        error_log("Error al eliminar cilindro: " . $e->getMessage());
        
        echo json_encode([
            'success' => false,
            'message' => 'Error al eliminar el cilindro: ' . $e->getMessage()
        ]);
        exit();
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Parámetros inválidos para eliminar el cilindro'
    ]);
    exit();
}
?>