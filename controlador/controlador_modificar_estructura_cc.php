<?php
if (isset($_POST['btnmodificar'])) {
    include '../modelo/conexion.php';
    
    $id = $_POST['txtid'];
    $nombres = $_POST['txtnombres'];
    $apellidos = $_POST['txtapellidos'];
    $cedula = $_POST['txtcedula'];
    $cargo = $_POST['txtcargo'];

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

    // Verificar si la cédula ya existe (validación adicional por si el JavaScript falla)
    $verificar_cedula = $conexion->prepare("SELECT id FROM estructura_cc WHERE cedula = ? AND id != ?");
    $verificar_cedula->bind_param("si", $cedula, $id);
    $verificar_cedula->execute();
    $verificar_cedula->store_result();
    
    if ($verificar_cedula->num_rows > 0) {
        echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
              <script>
              Swal.fire({
                  title: "Error",
                  text: "La cédula ya está registrada por otro miembro",
                  icon: "error",
                  confirmButtonText: "Entendido"
              }).then(() => {
                  window.location.href = "estructura_cc.php";
              });
              </script>';
        exit();
    }

    // Actualizar miembro del Consejo Comunal
    $sql = $conexion->prepare("UPDATE estructura_cc SET nombres = ?, apellidos = ?, cargo_cc = ?, cedula = ? WHERE id = ?");
    $sql->bind_param("ssisi", $nombres, $apellidos, $cargo, $cedula, $id);
    
    if ($sql->execute()) {
        echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
              <script>
              Swal.fire({
                  title: "¡Éxito!",
                  text: "Miembro del Consejo Comunal actualizado correctamente",
                  icon: "success",
                  confirmButtonText: "Aceptar"
              }).then(() => {
                  window.location.href = "estructura_cc.php";
              });
              </script>';
    } else {
        echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
              <script>
              Swal.fire({
                  title: "Error",
                  text: "Error al actualizar el miembro del Consejo Comunal",
                  icon: "error",
                  confirmButtonText: "Entendido"
              });
              </script>';
    }
}
?>