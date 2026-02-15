<?php
if (isset($_POST['btnregistrar'])) {
    include '../modelo/conexion.php';
    
    $nombres = $_POST['txtnombres'];
    $apellidos = $_POST['txtapellidos'];
    $cedula = $_POST['txtcedula'];
    $cargo = $_POST['txtcargo'];
    $calle = $_POST['txtcalle'];
    
    // Verificar si la cédula ya existe
    $verificar_cedula = $conexion->prepare("SELECT id FROM estructura_clap WHERE cedula = ?");
    $verificar_cedula->bind_param("s", $cedula);
    $verificar_cedula->execute();
    $verificar_cedula->store_result();
    
    // Verificar si la calle ya está asignada a otro miembro
    $verificar_calle = $conexion->prepare("SELECT id FROM estructura_clap WHERE calle = ?");
    $verificar_calle->bind_param("i", $calle);
    $verificar_calle->execute();
    $verificar_calle->store_result();
    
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
    } elseif ($verificar_calle->num_rows > 0) {
        // Obtener nombre de la calle para mostrar en el mensaje
        $nombre_calle = $conexion->query("SELECT nombre_calle FROM id_calle WHERE id = $calle")->fetch_object()->nombre_calle;
        
        echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
              <script>
              Swal.fire({
                  title: "Error",
                  html: "La calle <b>' . $nombre_calle . '</b> ya está asignada a otro miembro",
                  icon: "error",
                  confirmButtonText: "Entendido"
              });
              </script>';
    } else {
        // Insertar nuevo miembro CLAP
        $sql = $conexion->prepare("INSERT INTO estructura_clap (nombres, apellidos, cargo_clap, calle, cedula) VALUES (?, ?, ?, ?, ?)");
        $sql->bind_param("ssiis", $nombres, $apellidos, $cargo, $calle, $cedula);
        
        if ($sql->execute()) {
            echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                  <script>
                  Swal.fire({
                      title: "¡Éxito!",
                      text: "Miembro CLAP registrado correctamente",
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
                      text: "Error al registrar miembro CLAP",
                      icon: "error",
                      confirmButtonText: "Entendido"
                  });
                  </script>';
        }
    }
}
?>