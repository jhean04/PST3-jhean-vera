<?php
if (isset($_POST['btncompletar'])) {
    include '../modelo/conexion.php';
    
    $id_usuario = $_POST['txtid'];
    $nombre = $_POST['txtnombre'];
    $apellido = $_POST['txtapellido'];
    $email = $_POST['txtemail'];
    $pregunta1 = $_POST['txtpregunta1'];
    $respuesta1 = $_POST['txtrespuesta1'];
    $pregunta2 = $_POST['txtpregunta2'];
    $respuesta2 = $_POST['txtrespuesta2'];
    
    // Insertar datos personales
    $sql_datos = $conexion->prepare("INSERT INTO datos_personales (id_usuario, nombre, apellido, correo) VALUES (?,?,?,?)");
    $sql_datos->bind_param("isss", $id_usuario, $nombre, $apellido, $email);
    
    // Insertar preguntas de seguridad
    $sql_preguntas = $conexion->prepare("INSERT INTO preguntas_seguridad (id_usuario, pregunta1, respuesta1, pregunta2, respuesta2) VALUES (?,?,?,?,?)");
    $sql_preguntas->bind_param("issss", $id_usuario, $pregunta1, $respuesta1, $pregunta2, $respuesta2);
    
    // Actualizar estado del usuario
    $sql_status = $conexion->prepare("UPDATE usuario SET status = 1 WHERE id_usuario = ?");
    $sql_status->bind_param("i", $id_usuario);
    
    if ($sql_datos->execute() && $sql_preguntas->execute() && $sql_status->execute()) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Éxito',
                    text: 'Registro completado correctamente',
                    icon: 'success',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href='inicio.php';
                    }
                });
            });
        </script>";
    } else {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Error',
                    text: 'Error al completar el registro',
                    icon: 'error',
                    confirmButtonText: 'Aceptar'
                });
            });
        </script>";
    }
}
?>