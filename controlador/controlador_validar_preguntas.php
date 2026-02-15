<?php
session_start();
include "../modelo/conexion.php";

if(isset($_POST['btnverificarrespuestas'])) {
    $usuario = trim($_POST['usuario']);
    $respuesta1 = trim($_POST['respuesta1']);
    $respuesta2 = trim($_POST['respuesta2']);
    
    // Verificar respuestas
    $sql = $conexion->prepare("
        SELECT p.* 
        FROM preguntas_seguridad p
        JOIN usuario u ON p.id_usuario = u.id_usuario
        WHERE u.usuario = ?
    ");
    $sql->bind_param('s', $usuario);
    $sql->execute();
    $result = $sql->get_result();
    
    if($result->num_rows > 0) {
        $preguntas = $result->fetch_object();
        $errores = [];
        
        // Validar cada pregunta individualmente
        if($preguntas->respuesta1 != $respuesta1) {
            $_SESSION['error_pregunta1'] = "La respuesta a la pregunta 1 es incorrecta";
            $errores[] = 1;
        }
        
        if($preguntas->respuesta2 != $respuesta2) {
            $_SESSION['error_pregunta2'] = "La respuesta a la pregunta 2 es incorrecta";
            $errores[] = 2;
        }
        
        if(count($errores) > 0) {
            $_SESSION['error_preguntas'] = "Algunas respuestas son incorrectas";
            $_SESSION['respuestas_post'] = $_POST;
            header("Location: ../vista/verificar_preguntas.php");
            exit();
        } else {
            // Respuestas correctas
            $_SESSION['usuario_valido'] = $usuario;
            header("Location: ../vista/nueva_clave.php");
            exit();
        }
    } else {
        $_SESSION['error_preguntas'] = "No se encontraron preguntas de seguridad";
        header("Location: ../vista/recuperarClave.php");
        exit();
    }
} else {
    header("Location: ../vista/recuperarClave.php");
    exit();
}
?>