<?php
session_start();
if (empty($_SESSION['id'])) {
    header('location:login/login.php');
}

// Incluir archivo de conexión
require('../modelo/conexion.php');

// Obtener datos del usuario actual
$id_usuario = $_SESSION['id'];

// Consulta para obtener el nombre de usuario
$sql_usuario = "SELECT usuario FROM usuario WHERE id_usuario = ?";
$stmt_usuario = $conexion->prepare($sql_usuario);
$stmt_usuario->bind_param("i", $id_usuario);
$stmt_usuario->execute();
$result_usuario = $stmt_usuario->get_result();
$usuario = $result_usuario->fetch_assoc()['usuario'];

// Consulta para obtener datos personales
$sql_datos = "SELECT dp.nombre, dp.apellido, dp.correo
              FROM datos_personales dp
              WHERE dp.id_usuario = ?";
$stmt_datos = $conexion->prepare($sql_datos);
$stmt_datos->bind_param("i", $id_usuario);
$stmt_datos->execute();
$result_datos = $stmt_datos->get_result();
$datos_usuario = $result_datos->fetch_assoc();

// Consulta para obtener preguntas de seguridad
$sql_preguntas = "SELECT pregunta1, respuesta1, pregunta2, respuesta2
                  FROM preguntas_seguridad
                  WHERE id_usuario = ?";
$stmt_preguntas = $conexion->prepare($sql_preguntas);
$stmt_preguntas->bind_param("i", $id_usuario);
$stmt_preguntas->execute();
$result_preguntas = $stmt_preguntas->get_result();
$preguntas_usuario = $result_preguntas->fetch_assoc();

// Procesar actualización de datos personales
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['actualizar_datos'])) {
    $nombre = trim($_POST['nombre']);
    $apellido = trim($_POST['apellido']);
    $correo = trim($_POST['correo']);

    // Validar datos
    if (!empty($nombre) && !empty($apellido) && !empty($correo)) {
        $sql_update = "UPDATE datos_personales
                       SET nombre = ?, apellido = ?, correo = ?
                       WHERE id_usuario = ?";
        $stmt_update = $conexion->prepare($sql_update);
        $stmt_update->bind_param("sssi", $nombre, $apellido, $correo, $id_usuario);

        if ($stmt_update->execute()) {
            $mensaje_datos = "Datos actualizados correctamente";
            // Actualizar datos en la variable para mostrar
            $datos_usuario['nombre'] = $nombre;
            $datos_usuario['apellido'] = $apellido;
            $datos_usuario['correo'] = $correo;
        } else {
            $error_datos = "Error al actualizar los datos";
        }
    } else {
        $error_datos = "Todos los campos son obligatorios";
    }
}

// Función para validar fortaleza de contraseña
function validarPassword($password) {
    // Mínimo 8 caracteres
    if (strlen($password) < 8) {
        return "La contraseña debe tener al menos 8 caracteres";
    }
    
    // Al menos una letra mayúscula
    if (!preg_match('/[A-Z]/', $password)) {
        return "La contraseña debe contener al menos una letra mayúscula";
    }
    
    // Al menos una letra minúscula
    if (!preg_match('/[a-z]/', $password)) {
        return "La contraseña debe contener al menos una letra minúscula";
    }
    
    // Al menos un número
    if (!preg_match('/[0-9]/', $password)) {
        return "La contraseña debe contener al menos un número";
    }
    
    // Al menos un carácter especial
    if (!preg_match('/[\W_]/', $password)) {
        return "La contraseña debe contener al menos un carácter especial (ej. !@#$%^&*)";
    }
    
    return true;
}

// Procesar cambio de contraseña
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cambiar_password'])) {
    $password_actual = trim($_POST['password_actual']);
    $nueva_password = trim($_POST['nueva_password']);
    $confirmar_password = trim($_POST['confirmar_password']);

    // Verificar que la contraseña actual sea correcta
    $sql_verificar = "SELECT password FROM usuario WHERE id_usuario = ?";
    $stmt_verificar = $conexion->prepare($sql_verificar);
    $stmt_verificar->bind_param("i", $id_usuario);
    $stmt_verificar->execute();
    $result_verificar = $stmt_verificar->get_result();
    $usuario_db = $result_verificar->fetch_assoc();

    if (password_verify($password_actual, $usuario_db['password'])) {
        if ($nueva_password === $confirmar_password) {
            // Validar fortaleza de la nueva contraseña
            $validacion = validarPassword($nueva_password);
            
            if ($validacion === true) {
                // Encriptar nueva contraseña
                $password_hash = password_hash($nueva_password, PASSWORD_DEFAULT);

                $sql_update_pass = "UPDATE usuario SET password = ? WHERE id_usuario = ?";
                $stmt_update_pass = $conexion->prepare($sql_update_pass);
                $stmt_update_pass->bind_param("si", $password_hash, $id_usuario);

                if ($stmt_update_pass->execute()) {
                    $mensaje_password = "Contraseña actualizada correctamente";
                } else {
                    $error_password = "Error al actualizar la contraseña";
                }
            } else {
                $error_password = $validacion;
            }
        } else {
            $error_password = "Las contraseñas nuevas no coinciden";
        }
    } else {
        $error_password = "La contraseña actual es incorrecta";
    }
}

// Procesar cambio de preguntas de seguridad
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cambiar_preguntas'])) {
    $pregunta1 = trim($_POST['pregunta1']);
    $respuesta1 = trim($_POST['respuesta1']);
    $pregunta2 = trim($_POST['pregunta2']);
    $respuesta2 = trim($_POST['respuesta2']);

    if (!empty($pregunta1) && !empty($respuesta1) && !empty($pregunta2) && !empty($respuesta2)) {
        // Verificar si ya existen preguntas para este usuario
        if ($preguntas_usuario) {
            // Actualizar preguntas existentes
            $sql_update_preg = "UPDATE preguntas_seguridad
                               SET pregunta1 = ?, respuesta1 = ?, pregunta2 = ?, respuesta2 = ?
                               WHERE id_usuario = ?";
            $stmt_update_preg = $conexion->prepare($sql_update_preg);
            $stmt_update_preg->bind_param("ssssi", $pregunta1, $respuesta1, $pregunta2, $respuesta2, $id_usuario);
        } else {
            // Insertar nuevas preguntas
            $sql_update_preg = "INSERT INTO preguntas_seguridad (id_usuario, pregunta1, respuesta1, pregunta2, respuesta2)
                               VALUES (?, ?, ?, ?, ?)";
            $stmt_update_preg = $conexion->prepare($sql_update_preg);
            $stmt_update_preg->bind_param("issss", $id_usuario, $pregunta1, $respuesta1, $pregunta2, $respuesta2);
        }

        if ($stmt_update_preg->execute()) {
            $mensaje_preguntas = "Preguntas de seguridad actualizadas correctamente";
            // Actualizar datos en la variable para mostrar
            $preguntas_usuario['pregunta1'] = $pregunta1;
            $preguntas_usuario['respuesta1'] = $respuesta1;
            $preguntas_usuario['pregunta2'] = $pregunta2;
            $preguntas_usuario['respuesta2'] = $respuesta2;
        } else {
            $error_preguntas = "Error al actualizar las preguntas de seguridad";
        }
    } else {
        $error_preguntas = "Todos los campos son obligatorios";
    }
}
?>

<style>
  ul li:nth-child() .activo{
    background: rgb(11, 150, 214) !important;
  }

  .profile-section {
    background: white;
    padding: 20px;
    border-radius: 5px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    margin-bottom: 20px;
  }

  .profile-section h3 {
    border-bottom: 1px solid #eee;
    padding-bottom: 10px;
    margin-bottom: 20px;
  }

  .form-group {
    margin-bottom: 15px;
  }

  .form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
  }

  .form-control {
    width: 100%;
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 4px;
  }

  .btn {
    padding: 8px 15px;
    background: #0b96d6;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
  }

  .btn:hover {
    background: #0a7bb8;
  }

  .alert {
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 4px;
  }

  .alert-success {
    background: #d4edda;
    color: #155724;
  }

  .alert-danger {
    background: #f8d7da;
    color: #721c24;
  }

  .user-info {
    margin-bottom: 20px;
  }

  .user-info p {
    margin: 5px 0;
  }

  .user-info strong {
    display: inline-block;
    width: 120px;
  }
  
  .password-requirements {
    background-color: #f8f9fa;
    border-left: 4px solid #0b96d6;
    padding: 10px;
    margin-bottom: 15px;
    font-size: 0.9em;
  }
  
  .password-requirements ul {
    margin: 5px 0;
    padding-left: 20px;
  }
</style>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content"><br><br>
    <h1><i class="bi bi-person-circle"></i>Perfil de Usuario</h1>

    <!-- Sección de información del usuario -->
    <div class="profile-section">
        <h3>Información Personal</h3>

        <div class="user-info">
            <p><strong>Usuario:</strong> <?php echo htmlspecialchars($usuario); ?></p>
            <p><strong>Nombre:</strong> <?php echo htmlspecialchars($datos_usuario['nombre'] ?? ''); ?></p>
            <p><strong>Apellido:</strong> <?php echo htmlspecialchars($datos_usuario['apellido'] ?? ''); ?></p>
            <p><strong>Correo:</strong> <?php echo htmlspecialchars($datos_usuario['correo'] ?? ''); ?></p>
        </div>

        <form method="POST" action="">
            <h4>Actualizar Datos Personales</h4>

            <?php if (isset($mensaje_datos)): ?>
                <div class="alert alert-success"><?php echo $mensaje_datos; ?></div>
            <?php endif; ?>

            <?php if (isset($error_datos)): ?>
                <div class="alert alert-danger"><?php echo $error_datos; ?></div>
            <?php endif; ?>

            <div class="form-group">
                <label for="nombre">Nombre:</label>
                <input type="text" class="form-control" id="nombre" name="nombre"
                       value="<?php echo htmlspecialchars($datos_usuario['nombre'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label for="apellido">Apellido:</label>
                <input type="text" class="form-control" id="apellido" name="apellido"
                       value="<?php echo htmlspecialchars($datos_usuario['apellido'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label for="correo">Correo Electrónico:</label>
                <input type="email" class="form-control" id="correo" name="correo"
                       value="<?php echo htmlspecialchars($datos_usuario['correo'] ?? ''); ?>" required>
            </div>

            <button type="submit" name="actualizar_datos" class="btn">Actualizar Datos</button>
        </form>
    </div>

    <!-- Sección de cambio de contraseña -->
    <div class="profile-section">
        <h3>Cambiar Contraseña</h3>

        <?php if (isset($mensaje_password)): ?>
            <div class="alert alert-success"><?php echo $mensaje_password; ?></div>
        <?php endif; ?>

        <?php if (isset($error_password)): ?>
            <div class="alert alert-danger"><?php echo $error_password; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="password-requirements">
                <strong>Requisitos de contraseña:</strong>
                <ul>
                    <li>Mínimo 8 caracteres</li>
                    <li>Al menos una letra mayúscula</li>
                    <li>Al menos una letra minúscula</li>
                    <li>Al menos un número</li>
                    <li>Al menos un carácter especial (ej. !@#$%^&*)</li>
                </ul>
            </div>

            <div class="form-group">
                <label for="password_actual">Contraseña Actual:</label>
                <input type="password" class="form-control" id="password_actual" name="password_actual" required>
            </div>

            <div class="form-group">
                <label for="nueva_password">Nueva Contraseña:</label>
                <input type="password" class="form-control" id="nueva_password" name="nueva_password" required>
            </div>

            <div class="form-group">
                <label for="confirmar_password">Confirmar Nueva Contraseña:</label>
                <input type="password" class="form-control" id="confirmar_password" name="confirmar_password" required>
            </div>

            <button type="submit" name="cambiar_password" class="btn">Cambiar Contraseña</button>
        </form>
    </div>

    <!-- Sección de preguntas de seguridad -->
    <div class="profile-section">
        <h3>Preguntas de Seguridad</h3>

        <?php if (isset($mensaje_preguntas)): ?>
            <div class="alert alert-success"><?php echo $mensaje_preguntas; ?></div>
        <?php endif; ?>

        <?php if (isset($error_preguntas)): ?>
            <div class="alert alert-danger"><?php echo $error_preguntas; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="pregunta1">Pregunta de Seguridad 1:</label>
                <input type="text" class="form-control" id="pregunta1" name="pregunta1"
                       value="<?php echo htmlspecialchars($preguntas_usuario['pregunta1'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label for="respuesta1">Respuesta 1:</label>
                <input type="text" class="form-control" id="respuesta1" name="respuesta1"
                       value="<?php echo htmlspecialchars($preguntas_usuario['respuesta1'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label for="pregunta2">Pregunta de Seguridad 2:</label>
                <input type="text" class="form-control" id="pregunta2" name="pregunta2"
                       value="<?php echo htmlspecialchars($preguntas_usuario['pregunta2'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label for="respuesta2">Respuesta 2:</label>
                <input type="text" class="form-control" id="respuesta2" name="respuesta2"
                       value="<?php echo htmlspecialchars($preguntas_usuario['respuesta2'] ?? ''); ?>" required>
            </div>

            <button type="submit" name="cambiar_preguntas" class="btn">Guardar Preguntas</button>
        </form>
    </div>
</div>

<!-- fin del contenido principal -->

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>