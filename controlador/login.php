<?php
session_start();

if (!empty($_POST["btningresar"])) {
    if (!empty($_POST["usuario"]) && !empty($_POST["password"])) {
        $usuario = trim($_POST["usuario"]);
        $password = trim($_POST["password"]);

        // Preparar la consulta SQL con JOIN a datos_personales
        $sql = $conexion->prepare("  SELECT u.*, d.nombre, d.apellido, r.nombre as nombre_rol 
        FROM usuario u
        LEFT JOIN datos_personales d ON u.id_usuario = d.id_usuario
        LEFT JOIN roles r ON u.id_rol = r.id
        WHERE u.usuario = ? ");
        $sql->bind_param('s', $usuario);
        $sql->execute();
        $result = $sql->get_result();
 
        if ($datos = $result->fetch_object()) {
            // Verificar si el usuario está activo (status = 1)
            if ($datos->status == 0) {
                echo "<div class='alert alert-danger'>Tu cuenta está inactiva. Contacta al administrador.</div>";
            } else {
                // Verificar la contraseña
                if (password_verify($password, $datos->password)) {
                    // Establecer variables de sesión
                    $_SESSION["nombre"] = $datos->nombre;    // Ahora viene de datos_personales
                    $_SESSION["apellido"] = $datos->apellido; // Ahora viene de datos_personales
                    $_SESSION["id"] = $datos->id_usuario;
                    $_SESSION["rol"] = $datos->id_rol;
                    $_SESSION["rol_nombre"] = $datos->nombre_rol; // Guardamos el nombre del rol

                    // Redireccionar
                    header("location:../inicio.php");
                } else {
                    echo "<div class='alert alert-danger'>Contraseña incorrecta.</div>";
                }
            }
        } else {
            echo "<div class='alert alert-danger'>El usuario no existe.</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>Los campos están vacíos.</div>";
    }
}
?>

<script>
    setTimeout(() => {
        window.history.replaceState(null, null, window.location.pathname);
    }, 0);
</script>