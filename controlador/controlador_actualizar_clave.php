<?php
session_start();
include "../modelo/conexion.php";

if(isset($_POST['btncambioclave'])) {
    $usuario = trim($_POST['usuario']);
    $nueva_clave = trim($_POST['nueva_clave']);
    $confirmar_clave = trim($_POST['confirmar_clave']);
    
    // Validaciones
    if(strlen($nueva_clave) < 8) {
        $_SESSION['error_longitud'] = "La contraseña debe tener al menos 8 caracteres";
        $_SESSION['error_clave'] = "Por favor corrija los errores";
        header("Location: ../vista/nueva_clave.php");
        exit();
    }
    
    if($nueva_clave !== $confirmar_clave) {
        $_SESSION['error_coincidencia'] = "Las contraseñas no coinciden";
        $_SESSION['error_clave'] = "Por favor corrija los errores";
        header("Location: ../vista/nueva_clave.php");
        exit();
    }
    
    // Encriptar la nueva contraseña
    $clave_encriptada = password_hash($nueva_clave, PASSWORD_DEFAULT);
    
    // Actualizar la contraseña
    $sql = $conexion->prepare("UPDATE usuario SET password = ? WHERE usuario = ?");
    $sql->bind_param('ss', $clave_encriptada, $usuario);
    
    if($sql->execute()) {
        // Limpiar sesiones
        unset($_SESSION['usuario_valido']);
        unset($_SESSION['usuario_recuperacion']);
        unset($_SESSION['id_recuperacion']);
        
        $_SESSION['exito_clave'] = "Contraseña actualizada correctamente";
        header("Location: ../vista/login/login.php");
        exit();
    } else {
        $_SESSION['error_clave'] = "Error al actualizar la contraseña";
        header("Location: ../vista/nueva_clave.php");
        exit();
    }
} else {
    header("Location: ../vista/recuperarClave.php");
    exit();
}
?>