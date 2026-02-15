<?php
session_start();
require_once '../modelo/conexion.php';

if (!isset($_SESSION['id'])) {
    header('HTTP/1.1 403 Forbidden');
    exit('Acceso denegado');
}

$id_persona = $_GET['id_persona'] ?? 0;
$id_familia = $_GET['id_familia'] ?? 0;

// Verificar si la persona es jefe de familia
$sql = "SELECT es_jefe FROM integrantes_familia 
        WHERE id_persona = ? AND id_familia = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("ii", $id_persona, $id_familia);
$stmt->execute();
$result = $stmt->get_result();
$integrante = $result->fetch_assoc();

if ($integrante && $integrante['es_jefe']) {
    header("Location: ../vista/detalle-familia.php?id=$id_familia&alert_type=danger&alert_message=No se puede eliminar al jefe de familia");
    exit;
}

// Eliminar la relación
$sql = "DELETE FROM integrantes_familia 
        WHERE id_persona = ? AND id_familia = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("ii", $id_persona, $id_familia);

if ($stmt->execute()) {
    header("Location: ../vista/detalle-familia.php?id=$id_familia&alert_type=success&alert_message=Integrante removido correctamente");
} else {
    header("Location: ../vista/detalle-familia.php?id=$id_familia&alert_type=danger&alert_message=Error al remover integrante");
}

$conexion->close();
?>