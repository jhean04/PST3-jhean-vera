<?php
if (isset($_POST['btnmodificar'])) {
    include '../modelo/conexion.php';
    
    $id = $_POST['txtid'];
    $nombres = $_POST['txtnombres'];
    $apellidos = $_POST['txtapellidos'];
    $cedula = $_POST['txtcedula'];
    $cargo = $_POST['txtcargo'];
    $calle = $_POST['txtcalle'];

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

    // Actualizar miembro CLAP
    $sql = $conexion->prepare("UPDATE estructura_clap SET nombres = ?, apellidos = ?, cargo_clap = ?, calle = ?, cedula = ? WHERE id = ?");
    $sql->bind_param("ssiisi", $nombres, $apellidos, $cargo, $calle, $cedula, $id);
    
    if ($sql->execute()) {
        echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
              <script>
              Swal.fire({
                  title: "¡Éxito!",
                  text: "Miembro CLAP actualizado correctamente",
                  icon: "success",
                  confirmButtonText: "Aceptar"
              }).then(() => {
                  window.location.href = "estructura_clap.php";
              });
              </script>';
    } else {
        echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
              <script>
              Swal.fire({
                  title: "Error",
                  text: "Error al actualizar el miembro CLAP",
                  icon: "error",
                  confirmButtonText: "Entendido"
              });
              </script>';
    }
}
?>