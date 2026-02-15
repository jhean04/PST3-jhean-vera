<?php
session_start();
if (empty($_SESSION['id'])) {
    header('location:login/login.php');
    exit();
}

include "../modelo/conexion.php";

// Obtener el ID de la persona a visualizar
if (empty($_GET['id'])) {
    $_SESSION['alert'] = [
        'type' => 'error',
        'title' => 'Error',
        'message' => 'No se especificó ID de persona'
    ];
    header('location: censos.php');
    exit();
}

$id_persona = $_GET['id'];

// Obtener datos de la persona y tablas relacionadas
$persona = $conexion->query("SELECT * FROM personas WHERE idper = $id_persona")->fetch_object();
$contacto = $conexion->query("SELECT * FROM contacto WHERE idper = $id_persona")->fetch_object();
$domicilio = $conexion->query("SELECT * FROM domicilio WHERE idper = $id_persona")->fetch_object();
$educacion = $conexion->query("SELECT * FROM educacion WHERE idper = $id_persona")->fetch_object();
$trabajo = $conexion->query("SELECT * FROM trabajo WHERE idper = $id_persona")->fetch_object();
$votacion = $conexion->query("SELECT * FROM votacion WHERE idper = $id_persona")->fetch_object();
$integrante = $conexion->query("SELECT * FROM integrantes_familia WHERE id_persona = $id_persona")->fetch_object();
$familia = $integrante ? $conexion->query("SELECT * FROM familias WHERE id_familia = {$integrante->id_familia}")->fetch_object() : null;

// Función para calcular la edad
function calcularEdad($fechaNacimiento) {
    $fechaNac = new DateTime($fechaNacimiento);
    $hoy = new DateTime();
    $edad = $hoy->diff($fechaNac);
    return $edad->y;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visualizar Persona</title>
    <link rel="icon" type="image/png" sizes="96x96" href="../public/img-inicio/ccc.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        .view-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .view-section {
            margin-bottom: 25px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #f9f9f9;
        }
        .view-section h5 {
            margin-top: 0;
            color: #2c3e50;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        .view-group {
            margin-bottom: 15px;
            padding: 10px;
            background: white;
            border-radius: 4px;
            border-left: 4px solid #17a2b8;
        }
        .view-label {
            font-weight: bold;
            color: #555;
            margin-bottom: 5px;
        }
        .view-value {
            padding: 8px;
            background: #f8f9fa;
            border-radius: 4px;
            border: 1px solid #eee;
        }
        .view-row {
            display: flex;
            gap: 15px;
        }
        .view-row .view-group {
            flex: 1;
        }
        .btn-back {
            display: inline-block;
            padding: 8px 15px;
            background-color: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .btn-back:hover {
            background-color: #5a6268;
        }
        .header-view {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <?php require('./layout/topbar.php'); ?>
    <?php require('./layout/sidebar.php'); ?>

    <div class="page-content"><br><br>
        <div class="container">
            <div class="header-view">
                <h4 class="text-secondary">INFORMACIÓN DE: <?= htmlspecialchars($persona->nombre.' '.$persona->apellido) ?></h4>
                <a href="censos.php" class="btn-back">
                    <i class="fa-solid fa-arrow-left"></i> Volver al listado
                </a>
            </div>

            <div class="view-container">
                <!-- Sección Datos Personales -->
                <div class="view-section">
                    <h5><i class="fas fa-user"></i> Datos Personales</h5>
                    <div class="view-row">
                        <div class="view-group">
                            <div class="view-label">Nombre</div>
                            <div class="view-value"><?= htmlspecialchars($persona->nombre) ?></div>
                        </div>
                        <div class="view-group">
                            <div class="view-label">Apellido</div>
                            <div class="view-value"><?= htmlspecialchars($persona->apellido) ?></div>
                        </div>
                    </div>
                    
                    <div class="view-row">
                        <div class="view-group">
                            <div class="view-label">Cédula</div>
                            <div class="view-value"><?= htmlspecialchars($persona->cedula) ?></div>
                        </div>
                        <div class="view-group">
                            <div class="view-label">Género</div>
                            <div class="view-value"><?= htmlspecialchars($persona->genero) ?></div>
                        </div>
                    </div>
                    
                    <div class="view-row">
                        <div class="view-group">
                            <div class="view-label">Fecha de Nacimiento</div>
                            <div class="view-value">
                                <?= htmlspecialchars($persona->fechaN) ?> 
                                (<?= calcularEdad($persona->fechaN) ?> años)
                            </div>
                        </div>
                        <div class="view-group">
                            <div class="view-label">Nacionalidad</div>
                            <div class="view-value"><?= htmlspecialchars($persona->nacionalidad) ?></div>
                        </div>
                    </div>
                    
                    <div class="view-row">
                        <div class="view-group">
                            <div class="view-label">Parentesco</div>
                            <div class="view-value"><?= htmlspecialchars($persona->parentesco) ?></div>
                        </div>
                        <div class="view-group">
                            <div class="view-label">Discapacidad</div>
                            <div class="view-value"><?= htmlspecialchars($persona->discapacidad) ?></div>
                        </div>
                    </div>
                </div>

                <!-- Sección Contacto -->
                <div class="view-section">
                    <h5><i class="fas fa-phone"></i> Datos de Contacto</h5>
                    <div class="view-row">
                        <div class="view-group">
                            <div class="view-label">Teléfono</div>
                            <div class="view-value"><?= isset($contacto->telefono) ? htmlspecialchars($contacto->telefono) : 'No registrado' ?></div>
                        </div>
                        <div class="view-group">
                            <div class="view-label">Correo Electrónico</div>
                            <div class="view-value"><?= isset($contacto->correo) ? htmlspecialchars($contacto->correo) : 'No registrado' ?></div>
                        </div>
                    </div>
                </div>

                <!-- Sección Domicilio -->
                <div class="view-section">
                    <h5><i class="fas fa-home"></i> Domicilio</h5>
                    <div class="view-row">
                        <div class="view-group">
                            <div class="view-label">Número de Casa</div>
                            <div class="view-value"><?= isset($domicilio->num_casa) ? htmlspecialchars($domicilio->num_casa) : 'No registrado' ?></div>
                        </div>
                        <div class="view-group">
                            <div class="view-label">Centro de Votación</div>
                            <div class="view-value"><?= isset($domicilio->centro_votacion) ? htmlspecialchars($domicilio->centro_votacion) : 'No registrado' ?></div>
                        </div>
                    </div>
                </div>

                <!-- Sección Educación -->
                <div class="view-section">
                    <h5><i class="fas fa-graduation-cap"></i> Educación</h5>
                    <div class="view-group">
                        <div class="view-label">Grado de Instrucción</div>
                        <div class="view-value"><?= isset($educacion->grado_instruccion) ? htmlspecialchars($educacion->grado_instruccion) : 'No registrado' ?></div>
                    </div>
                </div>

                <!-- Sección Trabajo -->
                <div class="view-section">
                    <h5><i class="fas fa-briefcase"></i> Trabajo</h5>
                    <div class="view-row">
                        <div class="view-group">
                            <div class="view-label">Ocupación</div>
                            <div class="view-value"><?= isset($trabajo->ocupacion) ? htmlspecialchars($trabajo->ocupacion) : 'No registrado' ?></div>
                        </div>
                        <div class="view-group">
                            <div class="view-label">Lugar de Trabajo</div>
                            <div class="view-value"><?= isset($trabajo->lugar_trabajo) ? htmlspecialchars($trabajo->lugar_trabajo) : 'No registrado' ?></div>
                        </div>
                    </div>
                </div>

                <!-- Sección Votación -->
                <div class="view-section">
                    <h5><i class="fas fa-vote-yea"></i> Datos de Votación</h5>
                    <div class="view-row">
                        <div class="view-group">
                            <div class="view-label">Carnet</div>
                            <div class="view-value"><?= isset($votacion->carnet) ? htmlspecialchars($votacion->carnet) : 'No registrado' ?></div>
                        </div>
                        <div class="view-group">
                            <div class="view-label">Serial</div>
                            <div class="view-value"><?= isset($votacion->serial) ? htmlspecialchars($votacion->serial) : 'No registrado' ?></div>
                        </div>
                    </div>
                    <div class="view-row">
                        <div class="view-group">
                            <div class="view-label">Código</div>
                            <div class="view-value"><?= isset($votacion->codigo) ? htmlspecialchars($votacion->codigo) : 'No registrado' ?></div>
                        </div>
                        <div class="view-group">
                            <div class="view-label">Beneficios</div>
                            <div class="view-value"><?= isset($votacion->beneficios) ? htmlspecialchars($votacion->beneficios) : 'No registrado' ?></div>
                        </div>
                    </div>
                </div>

                <!-- Sección Familia -->
                <?php if($familia): ?>
                <div class="view-section">
                    <h5><i class="fas fa-users"></i> Familia</h5>
                    <div class="view-group">
                        <div class="view-label">Familia Perteneciente</div>
                        <div class="view-value">
                            <?= htmlspecialchars($familia->nombre_familia) ?>
                            
                        </div>
                    </div>
                    <div class="view-group">
                        <div class="view-label">Parentesco en la Familia</div>
                        <div class="view-value"><?= htmlspecialchars($persona->parentesco) ?></div>
                    </div>
                </div>
                <?php endif; ?>

               
            </div>
        </div>
    </div>

    <?php require('./layout/footer.php'); ?>

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            <?php if(isset($_SESSION['alert'])): ?>
                Swal.fire({
                    title: '<?= $_SESSION['alert']['title'] ?>',
                    text: '<?= addslashes($_SESSION['alert']['message']) ?>',
                    icon: '<?= $_SESSION['alert']['type'] ?>',
                    confirmButtonText: 'Aceptar'
                });
                <?php unset($_SESSION['alert']); ?>
            <?php endif; ?>
        });
    </script>
</body>
</html>