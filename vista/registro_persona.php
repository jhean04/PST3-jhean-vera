<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
if (empty($_SESSION['id'])) {
    header('location:login/login.php');
    exit();
}

include '../modelo/conexion.php';

// Función para obtener la lista de familias
function obtenerFamilias($conexion) {
    $query = "SELECT f.id_familia, f.nombre_familia, p.nombre, p.apellido 
              FROM familias f 
              JOIN personas p ON f.id_jefe_familia = p.idper
              ORDER BY f.nombre_familia";
    $result = mysqli_query($conexion, $query);
    return $result ? mysqli_fetch_all($result, MYSQLI_ASSOC) : [];
}

$familias = obtenerFamilias($conexion);

// Función para validar que solo contiene letras y espacios
function soloTexto($valor) {
    return preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s-]+$/', $valor);
}

// Procesamiento del formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    error_log("Procesando formulario de registro");
    
    // Recoger datos básicos
    $nombre = trim(mysqli_real_escape_string($conexion, $_POST['txtnombre']));
    $apellido = trim(mysqli_real_escape_string($conexion, $_POST['txtapellido']));
    $cedula = trim(mysqli_real_escape_string($conexion, $_POST['txtcedula']));
    $genero = mysqli_real_escape_string($conexion, $_POST['txtgenero']);
    $fechaN = mysqli_real_escape_string($conexion, $_POST['txtfechaN']);
    $nacionalidad = mysqli_real_escape_string($conexion, $_POST['txtnacionalidad']);
    $discapacidad = isset($_POST['txtdiscapacidad']) ? mysqli_real_escape_string($conexion, $_POST['txtdiscapacidad']) : '--------';
    $parentesco = mysqli_real_escape_string($conexion, $_POST['parentesco']);
    
    // Datos de contacto
    $telefono = isset($_POST['txttelefono']) ? mysqli_real_escape_string($conexion, $_POST['txttelefono']) : '--------';
    $correo_contacto = isset($_POST['txtcorreo_contacto']) ? mysqli_real_escape_string($conexion, $_POST['txtcorreo_contacto']) : '--------';
    
    // Datos de domicilio
    $num_casa = mysqli_real_escape_string($conexion, $_POST['txtnum_casa']);
    $centro_votacion = isset($_POST['txtcentro_votacion']) ? mysqli_real_escape_string($conexion, $_POST['txtcentro_votacion']) : '--------';
    
    // Datos de educación y trabajo
    $grado_instruccion = mysqli_real_escape_string($conexion, $_POST['txtgrado_instruccion']);
    $ocupacion = isset($_POST['txtocupacion']) ? mysqli_real_escape_string($conexion, $_POST['txtocupacion']) : '--------';
    $lugar_trabajo = isset($_POST['txtlugar_trabajo']) ? mysqli_real_escape_string($conexion, $_POST['txtlugar_trabajo']) : '--------';
    
    // Datos de votación
    $carnet = mysqli_real_escape_string($conexion, $_POST['txtcarnet']);
    $serial = isset($_POST['txtserial']) ? mysqli_real_escape_string($conexion, $_POST['txtserial']) : '--------';
    $codigo = isset($_POST['txtcodigo']) ? mysqli_real_escape_string($conexion, $_POST['txtcodigo']) : '--------';
    $beneficios = isset($_POST['txtbeneficios']) ? mysqli_real_escape_string($conexion, $_POST['txtbeneficios']) : '--------';
    
    // Datos de familia
    $familia_existente = isset($_POST['familia_existente']) ? (int)$_POST['familia_existente'] : 0;
    $id_familia = isset($_POST['id_familia']) ? (int)$_POST['id_familia'] : null;
    $nombre_familia = isset($_POST['nombre_familia']) ? mysqli_real_escape_string($conexion, $_POST['nombre_familia']) : null;

    // Validaciones básicas
    $errores = [];
    
    if (empty($nombre)) {
        $errores[] = "El campo nombre es obligatorio";
    } elseif (!soloTexto($nombre)) {
        $errores[] = "El nombre solo puede contener letras y espacios";
    }
    
    if (empty($apellido)) {
        $errores[] = "El campo apellido es obligatorio";
    } elseif (!soloTexto($apellido)) {
        $errores[] = "El apellido solo puede contener letras y espacios";
    }
    
    if (empty($cedula)) {
        $errores[] = "El campo cédula es obligatorio. Si es menor de edad, ingrese la cédula del representante";
    } elseif (!is_numeric($cedula)) {
        $errores[] = "La cédula debe contener solo números";
    }
    
    if (empty($parentesco)) {
        $errores[] = "El campo parentesco es obligatorio";
    }
    
    if ($parentesco == 'Jefe' && $familia_existente == 0 && empty($nombre_familia)) {
        $errores[] = "Debe proporcionar un nombre para la nueva familia";
    }
    
    if ($familia_existente == 1 && empty($id_familia)) {
        $errores[] = "Debe seleccionar una familia existente";
    }
    
    if (empty($errores)) {
        // Iniciar transacción para asegurar integridad de datos
        mysqli_begin_transaction($conexion);
        error_log("Iniciando transacción de base de datos");
        
        try {
            // Insertar en la tabla personas
            $query_personas = "INSERT INTO personas (nombre, apellido, cedula, genero, fechaN, nacionalidad, discapacidad, parentesco)
                             VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt_personas = mysqli_prepare($conexion, $query_personas);
            
            if (!$stmt_personas) {
                throw new Exception("Error al preparar consulta de personas: " . mysqli_error($conexion));
            }
            
            mysqli_stmt_bind_param($stmt_personas, "ssssssss", $nombre, $apellido, $cedula, $genero, $fechaN, $nacionalidad, $discapacidad, $parentesco);
            
            if (!mysqli_stmt_execute($stmt_personas)) {
                throw new Exception("Error al registrar la persona: " . mysqli_error($conexion));
            }
            
            $idper = mysqli_insert_id($conexion);
            error_log("Persona registrada con ID: $idper");
            
            // Manejo de la familia
            if ($parentesco == 'Jefe' && $familia_existente == 0) {
                // Crear nueva familia
                $query_familia = "INSERT INTO familias (id_jefe_familia, nombre_familia) VALUES (?, ?)";
                $stmt_familia = mysqli_prepare($conexion, $query_familia);
                
                if (!$stmt_familia) {
                    throw new Exception("Error al preparar consulta de familia: " . mysqli_error($conexion));
                }
                
                mysqli_stmt_bind_param($stmt_familia, "is", $idper, $nombre_familia);
                
                if (!mysqli_stmt_execute($stmt_familia)) {
                    throw new Exception("Error al crear la familia: " . mysqli_error($conexion));
                }
                
                $id_familia = mysqli_insert_id($conexion);
                error_log("Familia creada con ID: $id_familia");
            }
            
            // Registrar como integrante de familia
            if ($id_familia) {
                $es_jefe = ($parentesco == 'Jefe') ? 1 : 0;
                $query_integrante = "INSERT INTO integrantes_familia (id_familia, id_persona, parentesco, es_jefe)
                                    VALUES (?, ?, ?, ?)";
                $stmt_integrante = mysqli_prepare($conexion, $query_integrante);
                
                if (!$stmt_integrante) {
                    throw new Exception("Error al preparar consulta de integrante: " . mysqli_error($conexion));
                }
                
                mysqli_stmt_bind_param($stmt_integrante, "iisi", $id_familia, $idper, $parentesco, $es_jefe);
                
                if (!mysqli_stmt_execute($stmt_integrante)) {
                    throw new Exception("Error al registrar integrante de familia: " . mysqli_error($conexion));
                }
                error_log("Integrante de familia registrado");
            }
            
            // Insertar en las demás tablas
            $tablas = [
                'contacto' => ['idper' => $idper, 'telefono' => $telefono, 'correo' => $correo_contacto],
                'domicilio' => ['idper' => $idper, 'num_casa' => $num_casa, 'centro_votacion' => $centro_votacion],
                'educacion' => ['idper' => $idper, 'grado_instruccion' => $grado_instruccion],
                'trabajo' => ['idper' => $idper, 'ocupacion' => $ocupacion, 'lugar_trabajo' => $lugar_trabajo],
                'votacion' => ['idper' => $idper, 'carnet' => $carnet, 'serial' => $serial, 'codigo' => $codigo, 'beneficios' => $beneficios]
            ];
            
            foreach ($tablas as $tabla => $datos) {
                $campos = array_keys($datos);
                $valores = array_values($datos);
                $placeholders = implode(',', array_fill(0, count($campos), '?'));
                
                $query = "INSERT INTO $tabla (" . implode(',', $campos) . ") VALUES ($placeholders)";
                $stmt = mysqli_prepare($conexion, $query);
                
                if (!$stmt) {
                    throw new Exception("Error al preparar consulta para $tabla: " . mysqli_error($conexion));
                }
                
                // Construir tipos de parámetros dinámicamente
                $tipos = '';
                $params = [];
                foreach ($valores as $valor) {
                    if (is_int($valor)) {
                        $tipos .= 'i';
                    } elseif (is_double($valor)) {
                        $tipos .= 'd';
                    } else {
                        $tipos .= 's';
                    }
                    $params[] = $valor;
                }
                
                // Vincular parámetros
                mysqli_stmt_bind_param($stmt, $tipos, ...$params);
                
                if (!mysqli_stmt_execute($stmt)) {
                    throw new Exception("Error al registrar en $tabla: " . mysqli_error($conexion));
                }
                error_log("Datos registrados en tabla $tabla");
            }
            
            // Confirmar transacción
            mysqli_commit($conexion);
            $_SESSION['success_message'] = "Registro exitoso.";
            error_log("Registro completado con éxito");
            
            // Redirección para evitar reenvío del formulario
            header("Location: registro_persona.php");
            exit();
            
        } catch (Exception $e) {
            mysqli_rollback($conexion);
            $_SESSION['error_message'] = "Error en el sistema: " . $e->getMessage();
            error_log("Error en el registro: " . $e->getMessage());
            header("Location: registro_persona.php");
            exit();
        }
    } else {
        $_SESSION['error_message'] = implode("<br>", $errores);
        header("Location: registro_persona.php");
        exit();
    }
}

// Mostrar mensaje de éxito si existe en sesión
if (isset($_SESSION['success_message'])) {
    $success = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}

if (isset($_SESSION['error_message'])) {
    $error = $_SESSION['error_message'];
    unset($_SESSION['error_message']);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Personas</title>
    <link rel="icon" type="image/png" sizes="96x96" href="../public/img-inicio/ccc.png">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2980b9;
            --success-color: #2ecc71;
            --danger-color: #e74c3c;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
            --border-radius: 8px;
            --box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            color: #333;
        }

        ul li:nth-child(2) .activo {
            background: var(--primary-color) !important;
        }

        .page-content {
            padding: 2rem;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .text-center {
            text-align: center;
        }

        .text-secondary {
            color: var(--dark-color);
        }

        .mb-4 {
            margin-bottom: 1.5rem;
        }

        .form-container {
            background: #fff;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 2rem;
            margin-bottom: 2rem;
            border: 1px solid #e0e0e0;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--dark-color);
            display: flex;
            align-items: center;
        }

        .form-label .help-icon {
            margin-left: 0.5rem;
            color: var(--primary-color);
            cursor: pointer;
            font-size: 0.9rem;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ced4da;
            border-radius: var(--border-radius);
            transition: var(--transition);
            font-size: 1rem;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            outline: 0;
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }

        .btn {
            display: inline-block;
            font-weight: 400;
            text-align: center;
            white-space: nowrap;
            vertical-align: middle;
            user-select: none;
            border: 1px solid transparent;
            padding: 0.5rem 1rem;
            font-size: 1rem;
            line-height: 1.5;
            border-radius: var(--border-radius);
            transition: var(--transition);
            cursor: pointer;
        }

        .btn-secondary {
            color: #fff;
            background-color: #6c757d;
            border-color: #6c757d;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            border-color: #545b62;
        }

        .btn-submit {
            color: #fff;
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-submit:hover {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }

        .alert {
            padding: 1rem;
            margin-bottom: 1.5rem;
            border: 1px solid transparent;
            border-radius: var(--border-radius);
            position: relative;
        }

        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
        }

        .alert-danger {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }

        .error-input {
            border-color: var(--danger-color);
            animation: shake 0.5s;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-5px); }
            40%, 80% { transform: translateX(5px); }
        }

        .help-tooltip {
            position: absolute;
            top: 100%;
            left: 0;
            z-index: 10;
            display: none;
            max-width: 300px;
            padding: 0.75rem;
            margin-top: 0.3rem;
            font-size: 0.875rem;
            color: #fff;
            background-color: var(--dark-color);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }

        .help-icon:hover + .help-tooltip {
            display: block;
        }

        .floating-help {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: var(--primary-color);
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: var(--box-shadow);
            z-index: 1000;
            transition: var(--transition);
        }

        .floating-help:hover {
            background-color: var(--secondary-color);
            transform: scale(1.1);
        }

        .help-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            z-index: 1001;
            align-items: center;
            justify-content: center;
        }

        .help-modal-content {
            background-color: white;
            padding: 2rem;
            border-radius: var(--border-radius);
            max-width: 600px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
            position: relative;
        }

        .close-help {
            position: absolute;
            top: 1rem;
            right: 1rem;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--dark-color);
        }

        .help-section {
            margin-bottom: 1.5rem;
        }

        .help-section h3 {
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .text-right {
            text-align: right;
        }

        /* Efecto de carga al enviar el formulario */
        .form-loading {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255,255,255,0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1002;
            display: none;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid var(--primary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .page-content {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- primero se carga el topbar -->
    <?php require('./layout/topbar.php'); ?>
    <!-- luego se carga el sidebar -->
    <?php require('./layout/sidebar.php'); ?>

    <!-- inicio del contenido principal -->
    <div class="page-content">
        <div class="container">
            <h4 class="text-center text-secondary mb-4">REGISTRO DE PERSONAS</h4>

            <?php if(isset($error)): ?>
                <div class="alert alert-danger">
                    <strong><i class="fas fa-exclamation-circle"></i> Error:</strong> <?php echo $error; ?>
                    <button type="button" class="close" onclick="this.parentElement.style.display='none'">&times;</button>
                </div>
            <?php elseif(isset($success)): ?>
                <div class="alert alert-success">
                    <strong><i class="fas fa-check-circle"></i> Éxito:</strong> <?php echo $success; ?>
                    <button type="button" class="close" onclick="this.parentElement.style.display='none'">&times;</button>
                </div>
            <?php endif; ?>

            <div class="form-container">
                <form action="" method="POST" class="form-grid" onsubmit="return validarFormulario()">
                    <!-- Datos personales -->
                    <div class="form-group">
                        <label class="form-label">
                            Nombres
                            <i class="fas fa-question-circle help-icon"></i>
                            <span class="help-tooltip">Ingrese solo letras (A-Z) y espacios. Ejemplo: María José</span>
                        </label>
                        <input type="text" class="form-control" name="txtnombre" required 
                               pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+" title="Solo se permiten letras y espacios"
                               oninput="validarTexto(this)">
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Apellidos
                            <i class="fas fa-question-circle help-icon"></i>
                            <span class="help-tooltip">Ingrese solo letras (A-Z) y espacios. Ejemplo: Pérez González</span>
                        </label>
                        <input type="text" class="form-control" name="txtapellido" required
                               pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+" title="Solo se permiten letras y espacios"
                               oninput="validarTexto(this)">
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Nacionalidad
                            <i class="fas fa-question-circle help-icon"></i>
                            <span class="help-tooltip">Seleccione V para Venezolano o E para Extranjero</span>
                        </label>
                        <select class="form-control" name="txtnacionalidad" required>
                            <option value="V">Venezolano</option>
                            <option value="E">Extranjero</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Cédula*
                            <i class="fas fa-question-circle help-icon"></i>
                            <span class="help-tooltip">
                                Ingrese su número de cédula sin puntos ni guiones. 
                                Si es menor de edad, ingrese la cédula del representante (madre, padre o tutor)
                            </span>
                        </label>
                        <input type="number" class="form-control" name="txtcedula" required
                               pattern="[0-9]+" title="Ingrese solo números (cédula propia o del representante si es menor)"
                               minlength="6" maxlength="8">
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Sexo
                            <i class="fas fa-question-circle help-icon"></i>
                            <span class="help-tooltip">Seleccione el género de la persona</span>
                        </label>
                        <select class="form-control" name="txtgenero" required>
                            <option value="Masculino">Masculino</option>
                            <option value="Femenino">Femenino</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Fecha de Nacimiento
                            <i class="fas fa-question-circle help-icon"></i>
                            <span class="help-tooltip">Seleccione la fecha de nacimiento en formato día/mes/año</span>
                        </label>
                        <input type="date" class="form-control" name="txtfechaN" required onchange="validarEdadYcedula()">
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Discapacidad
                            <i class="fas fa-question-circle help-icon"></i>
                            <span class="help-tooltip">Especifique si tiene alguna discapacidad o escriba "Ninguna"</span>
                        </label>
                        <input type="text" class="form-control" name="txtdiscapacidad">
                    </div>

                    <!-- Datos de familia -->
                    <div class="form-group">
                        <label class="form-label">
                            Parentesco
                            <i class="fas fa-question-circle help-icon"></i>
                            <span class="help-tooltip">Seleccione la relación familiar con el jefe de hogar</span>
                        </label>
                        <select class="form-control" name="parentesco" id="parentesco" required>
                            <option value="Jefe">Jefe de Familia</option>
                            <option value="Esposa/Esposo">Esposa/Esposo</option>
                            <option value="Hijo/Hija">Hijo/Hija</option>
                            <option value="Padre/Madre">Padre/Madre</option>
                            <option value="Abuelo/Abuela">Abuelo/Abuela</option>
                            <option value="Otro">Otro</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Pertenece a una familia existente?
                            <i class="fas fa-question-circle help-icon"></i>
                            <span class="help-tooltip">Seleccione si pertenece a una familia ya registrada</span>
                        </label>
                        <select class="form-control" name="familia_existente" id="familia_existente" onchange="toggleFamilyFields()">
                            <option value="0">No, es nueva familia</option>
                            <option value="1">Sí, seleccionar familia</option>
                        </select>
                    </div>

                    <div class="form-group" id="select_familia_container" style="display:none;">
                        <label class="form-label">
                            Seleccionar Familia
                            <i class="fas fa-question-circle help-icon"></i>
                            <span class="help-tooltip">Seleccione la familia a la que pertenece</span>
                        </label>
                        <select class="form-control" name="id_familia" id="id_familia">
                            <?php foreach($familias as $familia): ?>
                                <option value="<?php echo $familia['id_familia']; ?>">
                                    <?php echo htmlspecialchars($familia['nombre_familia'] . ' (Jefe: ' . $familia['nombre'] . ' ' . $familia['apellido'] . ')'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group" id="nueva_familia_container">
                        <label class="form-label">
                            Nombre de la Familia (si es jefe)
                            <i class="fas fa-question-circle help-icon"></i>
                            <span class="help-tooltip">Ingrese un nombre identificativo para la familia. Ejemplo: Familia Pérez</span>
                        </label>
                        <input type="text" class="form-control" name="nombre_familia" id="nombre_familia">
                    </div>

                    <!-- Datos de contacto -->
                    <div class="form-group">
                        <label class="form-label">
                            Teléfono
                            <i class="fas fa-question-circle help-icon"></i>
                            <span class="help-tooltip">Ingrese su número de teléfono con código de área. Ejemplo: 04121234567</span>
                        </label>
                        <input type="number" class="form-control" name="txttelefono"
                               pattern="[0-9+]{10,15}" title="Ingrese un número de teléfono válido (10-15 dígitos)">
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Correo Electrónico
                            <i class="fas fa-question-circle help-icon"></i>
                            <span class="help-tooltip">Ingrese un correo electrónico válido. Ejemplo: usuario@dominio.com</span>
                        </label>
                        <input type="email" class="form-control" name="txtcorreo_contacto">
                    </div>

                    <!-- Datos de domicilio -->
                    <div class="form-group">
                        <label class="form-label">
                            Número de Casa
                            <i class="fas fa-question-circle help-icon"></i>
                            <span class="help-tooltip">Ingrese el número o identificación de su vivienda</span>
                        </label>
                        <input type="number" class="form-control" name="txtnum_casa" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Centro de Votación
                            <i class="fas fa-question-circle help-icon"></i>
                            <span class="help-tooltip">Ingrese el nombre del centro electoral donde está registrado</span>
                        </label>
                        <input type="text" class="form-control" name="txtcentro_votacion">
                    </div>

                    <!-- Datos de educación -->
                    <div class="form-group">
                        <label class="form-label">
                            Grado de Instrucción
                            <i class="fas fa-question-circle help-icon"></i>
                            <span class="help-tooltip">Seleccione el máximo nivel educativo alcanzado</span>
                        </label>
                        <select class="form-control" name="txtgrado_instruccion" required>
                            <option value="Ninguno">Ninguno</option>
                            <option value="Primaria">Primaria</option>
                            <option value="Secundaria">Secundaria</option>
                            <option value="Bachiller">Bachiller</option>
                            <option value="TSU">TSU</option>
                            <option value="Universitario">Universitario</option>
                            <option value="Postgrado">Postgrado</option>
                        </select>
                    </div>

                    <!-- Datos de trabajo -->
                    <div class="form-group">
                        <label class="form-label">
                            Ocupación
                            <i class="fas fa-question-circle help-icon"></i>
                            <span class="help-tooltip">Ingrese su profesión u oficio principal</span>
                        </label>
                        <input type="text" class="form-control" name="txtocupacion">
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Lugar de Trabajo
                            <i class="fas fa-question-circle help-icon"></i>
                            <span class="help-tooltip">Ingrese el nombre de la empresa o institución donde trabaja</span>
                        </label>
                        <input type="text" class="form-control" name="txtlugar_trabajo">
                    </div>

                    <!-- Datos de votación -->
                    <div class="form-group">
                        <label class="form-label">
                            Tiene Carnet de la Patria?*
                            <i class="fas fa-question-circle help-icon"></i>
                            <span class="help-tooltip">Seleccione si posee el carnet de la patria</span>
                        </label>
                        <select class="form-control" name="txtcarnet" id="txtcarnet" required onchange="toggleCarnetFields()">
                            <option value="SI">Sí</option>
                            <option value="NO">No</option>
                        </select>
                    </div>

                    <div class="form-group" id="serial_container">
                        <label class="form-label">
                            Serial
                            <i class="fas fa-question-circle help-icon"></i>
                            <span class="help-tooltip">Ingrese el serial de su carnet de la patria (si aplica)</span>
                        </label>
                        <input type="text" class="form-control" name="txtserial">
                    </div>

                    <div class="form-group" id="codigo_container">
                        <label class="form-label">
                            Código
                            <i class="fas fa-question-circle help-icon"></i>
                            <span class="help-tooltip">Ingrese el código de su carnet de la patria (si aplica)</span>
                        </label>
                        <input type="text" class="form-control" name="txtcodigo">
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Beneficios Recibidos
                            <i class="fas fa-question-circle help-icon"></i>
                            <span class="help-tooltip">Enumere los beneficios sociales recibidos, separados por comas</span>
                        </label>
                        <input type="text" class="form-control" name="txtbeneficios">
                    </div>

                    <div class="form-group text-right">
                        <a href="censos.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Atrás</a>
                        <button type="submit" name="btnregistrar" class="btn-submit"><i class="fas fa-save"></i> Registrar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- fin del contenido principal -->

    <!-- Botón flotante de ayuda -->
    <div class="floating-help" id="floatingHelp">
        <i class="fas fa-question"></i>
    </div>

    <!-- Modal de ayuda -->
    <div class="help-modal" id="helpModal">
        <div class="help-modal-content">
            <span class="close-help" id="closeHelp">&times;</span>
            <h2><i class="fas fa-question-circle"></i> Ayuda para el Registro</h2>
            
            <div class="help-section">
                <h3><i class="fas fa-info-circle"></i> Instrucciones Generales</h3>
                <p>Complete todos los campos marcados con asterisco (*) que son obligatorios. Los demás campos son opcionales pero recomendados.</p>
                <p><strong>Nota sobre la cédula:</strong> Si la persona es menor de edad, debe ingresar la cédula de su representante legal (madre, padre o tutor).</p>
            </div>
            
            <div class="help-section">
                <h3><i class="fas fa-users"></i> Información Familiar</h3>
                <p>Si es el jefe de familia, deberá proporcionar un nombre para la nueva familia. Si pertenece a una familia existente, selecciónela del listado.</p>
            </div>
            
            <div class="help-section">
                <h3><i class="fas fa-id-card"></i> Datos Personales</h3>
                <p>Ingrese sus nombres y apellidos completos, sin números ni caracteres especiales. La cédula debe ser ingresada sin puntos ni guiones.</p>
            </div>
            
            <div class="help-section">
                <h3><i class="fas fa-home"></i> Domicilio</h3>
                <p>Proporcione información precisa sobre su dirección y centro de votación para facilitar la geolocalización.</p>
            </div>
            
            <div class="help-section">
                <h3><i class="fas fa-graduation-cap"></i> Educación y Trabajo</h3>
                <p>Seleccione el máximo nivel educativo alcanzado y describa su ocupación principal actual.</p>
            </div>
            
            <div class="help-section">
                <h3><i class="fas fa-vote-yea"></i> Datos de Votación</h3>
                <p>Complete la información sobre su carnet de la patria si posee uno, incluyendo serial y código si aplica.</p>
            </div>
            
            <div class="help-section">
                <h3><i class="fas fa-headset"></i> Soporte Técnico</h3>
                <p>Si tiene problemas con el registro, contacte al administrador del sistema al correo: jhean911@gmail.com</p>
            </div>
        </div>
    </div>

    <!-- Indicador de carga -->
    <div class="form-loading" id="formLoading">
        <div class="spinner"></div>
    </div>

    <!-- por ultimo se carga el footer -->
    <?php require('./layout/footer.php'); ?>

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <script>
        // Función para mostrar/ocultar campos de familia
        function toggleFamilyFields() {
            const familiaExistente = document.getElementById('familia_existente').value;
            const selectContainer = document.getElementById('select_familia_container');
            const nuevaContainer = document.getElementById('nueva_familia_container');
            const parentesco = document.getElementById('parentesco').value;
            
            if(familiaExistente === '1') {
                selectContainer.style.display = 'block';
                nuevaContainer.style.display = 'none';
            } else {
                selectContainer.style.display = 'none';
                nuevaContainer.style.display = 'block';
            }
            
            // Mostrar campo nombre familia solo si es jefe
            if(parentesco === 'Jefe') {
                nuevaContainer.style.display = 'block';
                document.getElementById('nombre_familia').required = true;
            } else {
                nuevaContainer.style.display = 'none';
                document.getElementById('nombre_familia').required = false;
            }
        }
        
        // Función para mostrar/ocultar campos de carnet de la patria
        function toggleCarnetFields() {
            const carnet = document.getElementById('txtcarnet').value;
            const serialContainer = document.getElementById('serial_container');
            const codigoContainer = document.getElementById('codigo_container');
            
            if(carnet === 'NO') {
                serialContainer.style.display = 'none';
                codigoContainer.style.display = 'none';
            } else {
                serialContainer.style.display = 'block';
                codigoContainer.style.display = 'block';
            }
        }
        
        // Validar que solo se ingresen letras en nombres y apellidos
        function validarTexto(input) {
            const regex = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]*$/;
            if (!regex.test(input.value)) {
                input.value = input.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '');
                input.classList.add('error-input');
                setTimeout(() => input.classList.remove('error-input'), 1000);
            }
        }
        
        // Validar edad y mostrar alerta para cédula de representante si es menor
        function validarEdadYcedula() {
            const fechaNacimiento = new Date(document.getElementsByName('txtfechaN')[0].value);
            const hoy = new Date();
            let edad = hoy.getFullYear() - fechaNacimiento.getFullYear();
            const mes = hoy.getMonth() - fechaNacimiento.getMonth();
            
            if (mes < 0 || (mes === 0 && hoy.getDate() < fechaNacimiento.getDate())) {
                edad--;
            }
            
            if (edad < 18) {
                const cedulaInput = document.getElementsByName('txtcedula')[0];
                if (!cedulaInput.hasAttribute('data-alert-shown')) {
                    Swal.fire({
                        title: 'Atención',
                        html: 'Al ser menor de edad, debe ingresar la cédula de su representante legal (madre, padre o tutor)',
                        icon: 'info',
                        confirmButtonText: 'Entendido',
                        confirmButtonColor: '#3498db'
                    });
                    cedulaInput.setAttribute('data-alert-shown', 'true');
                    cedulaInput.placeholder = "Cédula del representante";
                }
            }
        }
        
        // Validación del formulario
        function validarFormulario() {
            const parentesco = document.getElementById('parentesco').value;
            const familiaExistente = document.getElementById('familia_existente').value;
            const nombreFamilia = document.getElementById('nombre_familia').value;
            
            if(parentesco === 'Jefe' && familiaExistente === '0' && nombreFamilia.trim() === '') {
                Swal.fire({
                    title: 'Error',
                    text: 'Debe proporcionar un nombre para la nueva familia',
                    icon: 'error',
                    confirmButtonText: 'Entendido',
                    confirmButtonColor: '#e74c3c'
                });
                return false;
            }
            
            // Validar cédula
            const cedula = document.getElementsByName('txtcedula')[0].value;
            if (!cedula || !/^\d+$/.test(cedula)) {
                Swal.fire({
                    title: 'Error',
                    html: 'La cédula es obligatoria y debe contener solo números.<br>Si es menor de edad, ingrese la cédula del representante',
                    icon: 'error',
                    confirmButtonText: 'Entendido',
                    confirmButtonColor: '#e74c3c'
                });
                return false;
            }
            
            // Mostrar indicador de carga
            document.getElementById('formLoading').style.display = 'flex';
            
            return true;
        }
        
        // Mostrar mensajes de éxito/error de PHP con SweetAlert2
        <?php if(isset($error)): ?>
            Swal.fire({
                title: 'Error',
                html: '<?php echo addslashes($error); ?>',
                icon: 'error',
                confirmButtonText: 'Entendido',
                confirmButtonColor: '#e74c3c'
            });
        <?php elseif(isset($success)): ?>
            Swal.fire({
                title: 'Éxito',
                text: '<?php echo addslashes($success); ?>',
                icon: 'success',
                confirmButtonText: 'Entendido',
                confirmButtonColor: '#2ecc71'
            });
        <?php endif; ?>
        
        // Ayuda flotante
        document.getElementById('floatingHelp').addEventListener('click', function() {
            document.getElementById('helpModal').style.display = 'flex';
        });
        
        document.getElementById('closeHelp').addEventListener('click', function() {
            document.getElementById('helpModal').style.display = 'none';
        });
        
        // Cerrar modal al hacer clic fuera
        window.addEventListener('click', function(event) {
            if (event.target === document.getElementById('helpModal')) {
                document.getElementById('helpModal').style.display = 'none';
            }
        });
        
        // Inicializar campos al cargar la página
        document.addEventListener('DOMContentLoaded', function() {
            toggleFamilyFields();
            toggleCarnetFields();
            
            // Agregar tooltips dinámicos
            const helpIcons = document.querySelectorAll('.help-icon');
            helpIcons.forEach(icon => {
                icon.addEventListener('mouseenter', function() {
                    const tooltip = this.nextElementSibling;
                    tooltip.style.display = 'block';
                });
                
                icon.addEventListener('mouseleave', function() {
                    const tooltip = this.nextElementSibling;
                    tooltip.style.display = 'none';
                });
            });
        });
    </script>
</body>
</html>