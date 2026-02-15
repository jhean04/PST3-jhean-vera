<?php
if (!empty($_POST["btnmodificar"])) {
    if (!empty($_POST["txtclaveactual"]) && !empty($_POST["txtclavenueva"]) && !empty($_POST["txtconfirmarclave"]) && !empty($_POST["txtid"])) {
        $clave_actual = trim($_POST["txtclaveactual"]);
        $clave_nueva = trim($_POST["txtclavenueva"]);
        $confirmar_clave = trim($_POST["txtconfirmarclave"]);
        $id = trim($_POST["txtid"]);

        if ($clave_nueva === $confirmar_clave) {
            // Obtener la contraseña actual del usuario
            $stmt = $conexion->prepare("SELECT password FROM usuario WHERE id_usuario = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $row = $result->fetch_assoc();
                $password_hash = $row['password'];

                // Verificar la contraseña actual
                if (password_verify($clave_actual, $password_hash)) {
                    // Generar el hash de la nueva contraseña
                    $nueva_contrasena_hash = password_hash($clave_nueva, PASSWORD_DEFAULT);

                    // Actualizar la contraseña
                    $stmt = $conexion->prepare("UPDATE usuario SET password = ? WHERE id_usuario = ?");
                    $stmt->bind_param("si", $nueva_contrasena_hash, $id);
                    if ($stmt->execute()) {
                        // Notificación de éxito
                        echo "
                        <script>
                            $(function notificacion() {
                                new PNotify({
                                    title: 'CORRECTO',
                                    type: 'success',
                                    text: 'La contraseña se ha modificado correctamente',
                                    styling: 'bootstrap3',
                                });
                            });
                        </script>";
                    } else {
                        // Notificación de error: fallo al modificar la contraseña
                        echo "
                        <script>
                            $(function notificacion() {
                                new PNotify({
                                    title: 'INCORRECTO',
                                    type: 'error',
                                    text: 'Error al modificar contraseña',
                                    styling: 'bootstrap3',
                                });
                            });
                        </script>";
                    }
                } else {
                    // Notificación de error: la contraseña actual es incorrecta
                    echo "
                    <script>
                        $(function notificacion() {
                            new PNotify({
                                title: 'INCORRECTO',
                                type: 'error',
                                text: 'La contraseña actual es incorrecta',
                                styling: 'bootstrap3',
                            });
                        });
                    </script>";
                }
            } else {
                // Notificación de error: usuario no encontrado
                echo "
                <script>
                    $(function notificacion() {
                        new PNotify({
                            title: 'INCORRECTO',
                            type: 'error',
                            text: 'Usuario no encontrado',
                            styling: 'bootstrap3',
                        });
                    });
                </script>";
            }
        } else {
            // Notificación de error: las nuevas contraseñas no coinciden
            echo "
            <script>
                $(function notificacion() {
                    new PNotify({
                        title: 'INCORRECTO',
                        type: 'error',
                        text: 'La nueva contraseña y la confirmación no coinciden',
                        styling: 'bootstrap3',
                    });
                });
            </script>";
        }

        // Resetear el formulario
        echo "
        <script>
            setTimeout(() => {
                window.history.replaceState(null, null, window.location.pathname);
            }, 0);
        </script>";
    } else {
        // Notificación de error: campos vacíos
        echo "
        <script>
            $(function notificacion() {
                new PNotify({
                    title: 'INCORRECTO',
                    type: 'error',
                    text: 'Los campos están vacíos',
                    styling: 'bootstrap3',
                });
            });
        </script>";
    }
}
?>
