<?php
session_start();
require_once '../modelo/conexion.php';

header('Content-Type: application/json');

if (!isset($_SESSION['id'])) {
    http_response_code(403);
    echo json_encode(['error' => 'Acceso no autorizado']);
    exit;
}

$id_familia = $_GET['id_familia'] ?? 0;

try {
    $conexion->begin_transaction();
    
    // 1. Eliminar cilindros de gas asociados
    $sql = "DELETE FROM cilindros_gas WHERE id_familia = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id_familia);
    $stmt->execute();
    
    // 2. Eliminar integrantes (solo la relación)
    $sql = "DELETE FROM integrantes_familia WHERE id_familia = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id_familia);
    $stmt->execute();
    
    // 3. Finalmente eliminar la familia
    $sql = "DELETE FROM familias WHERE id_familia = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id_familia);
    $stmt->execute();
    
    $conexion->commit();
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    $conexion->rollback();
    http_response_code(500);
    echo json_encode(['error' => 'Error al eliminar la familia: ' . $e->getMessage()]);
}

$conexion->close();
?>