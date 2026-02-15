<?php
if (isset($_POST['btnregistrar'])) {
    include '../modelo/conexion.php';
    
    $usuario = $_POST['txtusuario'];
    $password = password_hash($_POST['txtpassword'], PASSWORD_DEFAULT);
    $rol = $_POST['txtrol'];
    
    // Verificar si el usuario ya existe
    $verificar = $conexion->prepare("SELECT id_usuario FROM usuario WHERE usuario = ?");
    $verificar->bind_param("s", $usuario);
    $verificar->execute();
    $verificar->store_result();
    
    if ($verificar->num_rows > 0) {
        echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
              <script>
              Swal.fire({
                  title: "Error",
                  text: "El usuario ya existe",
                  icon: "error",
                  confirmButtonText: "Entendido"
              });
              </script>';
    } else {
        // Insertar usuario con estado "Pendiente datos" (2)
        $sql = $conexion->prepare("INSERT INTO usuario (usuario, password, id_rol, status) VALUES (?, ?, ?, 2)");
        $sql->bind_param("ssi", $usuario, $password, $rol);
        
        if ($sql->execute()) {
            echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                  <script>
                  Swal.fire({
                      title: "¡Éxito!",
                      text: "Usuario registrado correctamente",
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
                      text: "Error al registrar usuario",
                      icon: "error",
                      confirmButtonText: "Entendido"
                  });
                  </script>';
        }
    }
}
?>