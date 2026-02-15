<?php
require '../modelo/conexion.php';

$id_persona = $_GET['id'] ?? 0;

$response = [
    'es_jefe' => false,
    'id_familia' => null,
    'nombre_familia' => ''
];

// Verificar si la persona es jefe de familia
$sql = "SELECT f.id_familia, f.nombre_familia 
        FROM familias f
        JOIN integrantes_familia i ON f.id_familia = i.id_familia
        WHERE i.id_persona = $id_persona AND i.es_jefe = 1";

$result = $conexion->query($sql);

if ($result->num_rows > 0) {
    $familia = $result->fetch_assoc();
    $response['es_jefe'] = true;
    $response['id_familia'] = $familia['id_familia'];
    $response['nombre_familia'] = $familia['nombre_familia'];
}

header('Content-Type: application/json');
echo json_encode($response);

$conexion->close();
?>