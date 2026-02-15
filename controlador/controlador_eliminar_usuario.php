<?php
if (!empty($_GET["id"])) {
    $id = $_GET["id"];
    $sql = $conexion->query(" delete from usuario where id_usuario=$id ");
    if ($sql == true) { ?>
        <script>
            Swal.fire({
                title: 'CORRECTO',
                text: 'Usuario eliminado correctamente',
                icon: 'success',
                confirmButtonText: 'Aceptar'
            }).then(() => {
                window.history.replaceState(null, null, window.location.pathname);
            });
        </script>
     <?php } else { ?>
        <script>
            Swal.fire({
                title: 'INCORRECTO',
                text: 'Error al eliminar usuario',
                icon: 'error',
                confirmButtonText: 'Aceptar'
            }).then(() => {
                window.history.replaceState(null, null, window.location.pathname);
            });
        </script>
     <?php } ?>
 <?php }
?>