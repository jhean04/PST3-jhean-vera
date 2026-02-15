<?php
if (isset($_POST['btnregistrar'])) {
    include '../modelo/conexion.php';
    
    $nombres = $_POST['txtnombres'];
    $apellidos = $_POST['txtapellidos'];
    $cedula = $_POST['txtcedula'];
    $cargo = $_POST['txtcargo'];
    
    // Verificar si la cédula ya existe
    $verificar_cedula = $conexion->prepare("SELECT id FROM estructura_cc WHERE cedula = ?");
    $verificar_cedula->bind_param("s", $cedula);
    $verificar_cedula->execute();
    $verificar_cedula->store_result();
    
    if ($verificar_cedula->num_rows > 0) {
        echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
              <script>
              Swal.fire({
                  title: "Error",
                  text: "La cédula ya está registrada",
                  icon: "error",
                  confirmButtonText: "Entendido"
              });
              </script>';
    } else {
        // Insertar nuevo miembro del Consejo Comunal
        $sql = $conexion->prepare("INSERT INTO estructura_cc (nombres, apellidos, cargo_cc, cedula) VALUES (?, ?, ?, ?)");
        $sql->bind_param("ssis", $nombres, $apellidos, $cargo, $cedula);
        
        if ($sql->execute()) {
            echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                  <script>
                  Swal.fire({
                      title: "¡Éxito!",
                      text: "Miembro del Consejo Comunal registrado correctamente",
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
                      text: "Error al registrar miembro del Consejo Comunal",
                      icon: "error",
                      confirmButtonText: "Entendido"
                  });
                  </script>';
        }
    }
}
?>