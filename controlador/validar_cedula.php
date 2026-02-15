<?php
include '../modelo/conexion.php';

$cedula = $_POST['cedula'] ?? '';
$idActual = $_POST['id'] ?? 0;

$response = ['existe' => false];

if(!empty($cedula)) {
    // Verificar si la cédula ya existe, excluyendo el registro actual
    $sql = $conexion->prepare("SELECT id FROM estructura_cc WHERE cedula = ? AND id != ?");
    $sql->bind_param("si", $cedula, $idActual);
    $sql->execute();
    $sql->store_result();
    
    $response['existe'] = $sql->num_rows > 0;
}

header('Content-Type: application/json');
echo json_encode($response);
?>