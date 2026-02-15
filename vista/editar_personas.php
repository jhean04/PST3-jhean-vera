<?php
session_start();
if (empty($_SESSION['id'])) {
    header('location:login/login.php');
    exit();
}

include "../modelo/conexion.php";

// Obtener el ID de la persona a editar
if (empty($_GET['id'])) {
    $_SESSION['error_message'] = "No se especificó ID de persona";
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

// Obtener lista de familias para el select
$familias = $conexion->query("SELECT * FROM familias");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Persona</title>
    <link rel="icon" type="image/png" sizes="96x96" href="../public/img-inicio/ccc.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        .form-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .form-section {
            margin-bottom: 25px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .form-section h5 {
            margin-top: 0;
            color: #2c3e50;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input, select, textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .btn-submit {
            background-color: #28a745;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        .btn-submit:hover {
            background-color: #218838;
        }
        .form-row {
            display: flex;
            gap: 15px;
        }

        ul li:nth-child(2) .activo {
            background: var(--secondary-color) !important;
        }

        .form-row .form-group {
            flex: 1;
        }
    </style>
</head>
<body>
    <?php require('./layout/topbar.php'); ?>
    <?php require('./layout/sidebar.php'); ?>

    <div class="page-content">
        <div class="container">
            <h4 class="text-center text-secondary mb-4">EDITAR PERSONA: <?= htmlspecialchars($persona->nombre.' '.$persona->apellido) ?></h4>

            <div class="form-container">
                <form action="../controlador/controlador_modificar_persona.php" method="POST">
                    <input type="hidden" name="txtid" value="<?= $persona->idper ?>">

                    <!-- Sección Datos Personales -->
                    <div class="form-section">
                        <h5><i class="fas fa-user"></i> Datos Personales</h5>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="txtnombre">Nombre</label>
                                <input type="text" id="txtnombre" name="txtnombre" value="<?= htmlspecialchars($persona->nombre) ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="txtapellido">Apellido</label>
                                <input type="text" id="txtapellido" name="txtapellido" value="<?= htmlspecialchars($persona->apellido) ?>" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="txtcedula">Cédula</label>
                                <input type="text" id="txtcedula" name="txtcedula" value="<?= htmlspecialchars($persona->cedula) ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="txtgenero">Género</label>
                                <select id="txtgenero" name="txtgenero" required>
                                    <option value="Masculino" <?= ($persona->genero == 'Masculino') ? 'selected' : '' ?>>Masculino</option>
                                    <option value="Femenino" <?= ($persona->genero == 'Femenino') ? 'selected' : '' ?>>Femenino</option>
                                    <option value="Otro" <?= ($persona->genero == 'Otro') ? 'selected' : '' ?>>Otro</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="txtfechaN">Fecha de Nacimiento</label>
                                <input type="date" id="txtfechaN" name="txtfechaN" value="<?= htmlspecialchars($persona->fechaN) ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="txtnacionalidad">Nacionalidad</label>
                                <input type="text" id="txtnacionalidad" name="txtnacionalidad" value="<?= htmlspecialchars($persona->nacionalidad) ?>" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="parentesco">Parentesco</label>
                                <select id="parentesco" name="parentesco" required>
                                    <option value="Jefe" <?= ($persona->parentesco == 'Jefe') ? 'selected' : '' ?>>Jefe de Familia</option>
                                    <option value="Esposa" <?= ($persona->parentesco == 'Esposa') ? 'selected' : '' ?>>Esposa</option>
                                    <option value="Hijo" <?= ($persona->parentesco == 'Hijo') ? 'selected' : '' ?>>Hijo</option>
                                    <option value="Hija" <?= ($persona->parentesco == 'Hija') ? 'selected' : '' ?>>Hija</option>
                                    <option value="Otro" <?= ($persona->parentesco == 'Otro') ? 'selected' : '' ?>>Otro</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="txtdiscapacidad">Discapacidad</label>
                                <input type="text" id="txtdiscapacidad" name="txtdiscapacidad" value="<?= htmlspecialchars($persona->discapacidad) ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Sección Contacto -->
                    <div class="form-section">
                        <h5><i class="fas fa-phone"></i> Datos de Contacto</h5>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="txttelefono">Teléfono</label>
                                <input type="text" id="txttelefono" name="txttelefono" value="<?= isset($contacto->telefono) ? htmlspecialchars($contacto->telefono) : '' ?>">
                            </div>
                            <div class="form-group">
                                <label for="txtcorreo_contacto">Correo Electrónico (Opcional)</label>
                                <input type="email" id="txtcorreo_contacto" name="txtcorreo_contacto" value="<?= isset($contacto->correo) ? htmlspecialchars($contacto->correo) : '' ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Sección Domicilio -->
                    <div class="form-section">
                        <h5><i class="fas fa-home"></i> Domicilio</h5>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="txtnum_casa">Número de Casa</label>
                                <input type="text" id="txtnum_casa" name="txtnum_casa" value="<?= isset($domicilio->num_casa) ? htmlspecialchars($domicilio->num_casa) : '' ?>">
                            </div>
                            <div class="form-group">
                                <label for="txtcentro_votacion">Centro de Votación</label>
                                <input type="text" id="txtcentro_votacion" name="txtcentro_votacion" value="<?= isset($domicilio->centro_votacion) ? htmlspecialchars($domicilio->centro_votacion) : '' ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Sección Educación -->
                    <div class="form-section">
                        <h5><i class="fas fa-graduation-cap"></i> Educación</h5>
                        <div class="form-group">
                            <label for="txtgrado_instruccion">Grado de Instrucción</label>
                            <input type="text" id="txtgrado_instruccion" name="txtgrado_instruccion" value="<?= isset($educacion->grado_instruccion) ? htmlspecialchars($educacion->grado_instruccion) : '' ?>">
                        </div>
                    </div>

                    <!-- Sección Trabajo -->
                    <div class="form-section">
                        <h5><i class="fas fa-briefcase"></i> Trabajo</h5>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="txtocupacion">Ocupación</label>
                                <input type="text" id="txtocupacion" name="txtocupacion" value="<?= isset($trabajo->ocupacion) ? htmlspecialchars($trabajo->ocupacion) : '' ?>">
                            </div>
                            <div class="form-group">
                                <label for="txtlugar_trabajo">Lugar de Trabajo</label>
                                <input type="text" id="txtlugar_trabajo" name="txtlugar_trabajo" value="<?= isset($trabajo->lugar_trabajo) ? htmlspecialchars($trabajo->lugar_trabajo) : '' ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Sección Votación -->
                    <div class="form-section">
                        <h5><i class="fas fa-vote-yea"></i> Datos de Votación</h5>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="txtcarnet">Carnet</label>
                                <input type="text" id="txtcarnet" name="txtcarnet" value="<?= isset($votacion->carnet) ? htmlspecialchars($votacion->carnet) : '' ?>">
                            </div>
                            <div class="form-group">
                                <label for="txtserial">Serial</label>
                                <input type="text" id="txtserial" name="txtserial" value="<?= isset($votacion->serial) ? htmlspecialchars($votacion->serial) : '' ?>">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="txtcodigo">Código</label>
                                <input type="text" id="txtcodigo" name="txtcodigo" value="<?= isset($votacion->codigo) ? htmlspecialchars($votacion->codigo) : '' ?>">
                            </div>
                            <div class="form-group">
                                <label for="txtbeneficios">Beneficios</label>
                                <input type="text" id="txtbeneficios" name="txtbeneficios" value="<?= isset($votacion->beneficios) ? htmlspecialchars($votacion->beneficios) : '' ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Sección Familia -->
<div class="form-section">
    <h5><i class="fas fa-users"></i> Familia</h5>
    <div class="form-group">
        <label for="id_familia">Familia Perteneciente</label>
        <select id="id_familia" name="id_familia" class="form-control">
            <option value="">-- Seleccione una familia --</option>
            <?php 
            $familias->data_seek(0); // Reiniciar el puntero
            while($familia = $familias->fetch_object()): 
                $selected = (isset($integrante->id_familia) && $integrante->id_familia == $familia->id_familia) ? 'selected' : '';
            ?>
                <option value="<?= $familia->id_familia ?>" <?= $selected ?>>
                    <?= htmlspecialchars($familia->nombre_familia) ?>
                    <?= ($familia->id_jefe_familia) ? ' (Jefe: '.getNombreJefe($conexion, $familia->id_jefe_familia).')' : '' ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>
    
   
    
    <!-- Opción para crear nueva familia si es jefe -->
    <div id="nuevaFamiliaContainer" style="display: none; margin-top: 15px;">
        <div class="form-group">
            <label for="nueva_familia_nombre">Nombre de Nueva Familia</label>
            <input type="text" id="nueva_familia_nombre" name="nueva_familia_nombre" class="form-control">
        </div>
    </div>
    
    <button type="button" id="btnNuevaFamilia" class="btn btn-sm btn-outline-primary mt-2">
        <i class="fas fa-plus"></i> Crear Nueva Familia
    </button>
</div>

<?php
// Función auxiliar para obtener nombre del jefe
function getNombreJefe($conexion, $id_jefe) {
    $sql = "SELECT CONCAT(nombre, ' ', apellido) as nombre_completo FROM personas WHERE idper = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id_jefe);
    $stmt->execute();
    $result = $stmt->get_result();
    $jefe = $result->fetch_assoc();
    return $jefe ? $jefe['nombre_completo'] : 'Desconocido';
}
?>

                    <div class="form-group text-center">
                        <button type="submit" class="btn-submit">
                            <i class="fa-solid fa-floppy-disk"></i> Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php require('./layout/footer.php'); ?>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    $(document).ready(function() {
        // Verificación de alertas en la sesión
        <?php if(isset($_SESSION['alert'])): ?>
            Swal.fire({
                title: '<?= $_SESSION['alert']['title'] ?>',
                text: '<?= addslashes($_SESSION['alert']['message']) ?>',
                icon: '<?= $_SESSION['alert']['type'] ?>',
                confirmButtonText: 'Aceptar'
            });
            <?php unset($_SESSION['alert']); ?>
        <?php endif; ?>
        
        // Depuración - muestra en consola si hay alertas
        <?php if(isset($_SESSION['alert'])): ?>
            console.log('Alerta encontrada:', <?= json_encode($_SESSION['alert']) ?>);
        <?php else: ?>
            console.log('No hay alertas en la sesión');
        <?php endif; ?>

        // Mostrar/ocultar formulario de nueva familia
        $('#btnNuevaFamilia').click(function() {
            const parentesco = $('#parentesco').val();
            
            if (parentesco !== 'Jefe') {
                Swal.fire({
                    title: 'Solo para Jefes de Familia',
                    text: 'Solo los jefes de familia pueden crear nuevas familias.',
                    icon: 'warning'
                });
                return;
            }
            
            $('#nuevaFamiliaContainer').toggle();
            $('#id_familia').prop('disabled', $('#nuevaFamiliaContainer').is(':visible'));
            
            if ($('#nuevaFamiliaContainer').is(':visible')) {
                $(this).html('<i class="fas fa-times"></i> Cancelar');
                $(this).removeClass('btn-outline-primary').addClass('btn-outline-danger');
            } else {
                $(this).html('<i class="fas fa-plus"></i> Crear Nueva Familia');
                $(this).removeClass('btn-outline-danger').addClass('btn-outline-primary');
            }
        });
        
        // Validación del formulario
        $('form').submit(function(e) {
            const parentesco = $('#parentesco').val();
            const creandoNuevaFamilia = $('#nuevaFamiliaContainer').is(':visible');
            const nombreFamilia = $('#nueva_familia_nombre').val();
            
            if (parentesco === 'Jefe' && creandoNuevaFamilia && !nombreFamilia) {
                Swal.fire({
                    title: 'Nombre requerido',
                    text: 'Debe ingresar un nombre para la nueva familia',
                    icon: 'error'
                });
                e.preventDefault();
                return false;
            }
            
            return true;
        });
    });
    </script>
</body>
</html>