<?php
session_start();
include "../modelo/conexion.php";

if(isset($_POST['btnverificar'])) {
    $usuario = trim($_POST['usuario']);
    
    // Verificar si el usuario existe
    $sql = $conexion->prepare("SELECT id_usuario FROM usuario WHERE usuario = ?");
    $sql->bind_param('s', $usuario);
    $sql->execute();
    $result = $sql->get_result();
    
    if($result->num_rows > 0) {
        $datos = $result->fetch_object();
        $id_usuario = $datos->id_usuario;
        
        // Obtener preguntas de seguridad
        $sql_preguntas = $conexion->prepare("SELECT * FROM preguntas_seguridad WHERE id_usuario = ?");
        $sql_preguntas->bind_param('i', $id_usuario);
        $sql_preguntas->execute();
        $preguntas = $sql_preguntas->get_result();
        
        if($preguntas->num_rows > 0) {
            $_SESSION['usuario_recuperacion'] = $usuario;
            $_SESSION['id_recuperacion'] = $id_usuario;
            header("Location: ../vista/verificar_preguntas.php");
            exit();
        } else {
            $_SESSION['error_usuario'] = "El usuario no tiene preguntas de seguridad registradas";
            header("Location: ../vista/recuperarClave.php");
            exit();
        }
    } else {
        $_SESSION['error_usuario'] = "El usuario no existe";
        header("Location: ../vista/recuperarClave.php");
        exit();
    }
} else {
    header("Location: ../vista/recuperarClave.php");
    exit();
}
?>