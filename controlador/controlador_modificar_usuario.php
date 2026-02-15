<?php
if (isset($_POST['btnmodificar'])) {
    include '../modelo/conexion.php';
    
    $id_usuario = $_POST['txtid'];
    $rol = $_POST['txtrol'];
    $status = $_POST['txtstatus'];

    // Verificar permisos (solo admin puede modificar)
    if ($_SESSION['rol'] != 1) {
        echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
              <script>
              Swal.fire({
                  title: "Error",
                  text: "No tienes permisos para realizar esta acción",
                  icon: "error",
                  confirmButtonText: "Entendido"
              });
              </script>';
        exit();
    }

    // Actualizar usuario
    $sql = $conexion->prepare("UPDATE usuario SET id_rol = ?, status = ? WHERE id_usuario = ?");
    $sql->bind_param("iii", $rol, $status, $id_usuario);
    
    if ($sql->execute()) {
        echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
              <script>
              Swal.fire({
                  title: "¡Éxito!",
                  text: "Usuario actualizado correctamente",
                  icon: "success",
                  confirmButtonText: "Aceptar"
              }).then(() => {
                  window.location.href = "usuario.php";
              });
              </script>';
    } else {
        echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
              <script>
              Swal.fire({
                  title: "Error",
                  text: "Error al actualizar el usuario",
                  icon: "error",
                  confirmButtonText: "Entendido"
              });
              </script>';
    }
}
?>