<?php
if (!empty($_GET["id"])) {
    include '../modelo/conexion.php';
    
    $id = $_GET["id"];
    $sql = $conexion->query("DELETE FROM estructura_cc WHERE id = $id");
    if ($sql == true) { ?>
        <script>
            Swal.fire({
                title: 'CORRECTO',
                text: 'Miembro del Consejo Comunal eliminado correctamente',
                icon: 'success',
                confirmButtonText: 'Aceptar'
            }).then(() => {
                window.history.replaceState(null, null, window.location.pathname);
                location.reload();
            });
        </script>
     <?php } else { ?>
        <script>
            Swal.fire({
                title: 'INCORRECTO',
                text: 'Error al eliminar miembro del Consejo Comunal',
                icon: 'error',
                confirmButtonText: 'Aceptar'
            }).then(() => {
                window.history.replaceState(null, null, window.location.pathname);
            });
        </script>
     <?php } ?>
 <?php }
?>