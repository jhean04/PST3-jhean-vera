<?php
session_start();
if (empty($_SESSION['id'])) {
    header('location:login/login.php');
    exit();
}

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
    <title>Lista de Censos</title>
    <link rel="icon" type="image/png" sizes="96x96" href="../public/img-inicio/ccc.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        <style>
        ul li:nth-child(2) .activo {
            background: rgb(11, 150, 214) !important;
        }
        
        .action-btn {
            display: inline-block;
            padding: 5px 10px;
            margin: 0 2px;
            border-radius: 4px;
            color: white;
            text-decoration: none;
        }
        
        .btn-view {
            background-color:#ac6bec;
        }
        
        .btn-edit {
            background-color: #ffc107;
        }
        
        .btn-delete {
            background-color: #dc3545;
        }
        
        .btn-add {
            display: inline-block;
            padding: 8px 15px;
            margin-bottom: 15px;
            background-color: #28a745;
            color: white;
            border-radius: 4px;
            text-decoration: none;
        }
        
        .btn-add:hover {
            background-color: #218838;
            color: white;
        }
        
        .table-responsive {
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 8px 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background-color: #f2f2f2;
        }
        
        tr:hover {
            background-color: #f5f5f5;
        }
        
        .action-buttons {
            white-space: nowrap;
        }
        
        /* Nuevos estilos para el botón PDF */
        .btn-pdf-container {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 15px;
        }
        
        .btn-pdf {
            background-color: #dc3545;
            color: white;
            padding: 8px 15px;
            border-radius: 4px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .btn-pdf:hover {
            background-color: #c82333;
            color: white;
        }
    </style>
    </style>
</head>
<body>
    <!-- primero se carga el topbar -->
    <?php require('./layout/topbar.php'); ?>
    <!-- luego se carga el sidebar -->
    <?php require('./layout/sidebar.php'); ?>

    <!-- inicio del contenido principal -->
    <div class="page-content"><br><br>
    <h1><i class="bi bi-card-list"></i> Censos</h1>

     <div class="btn-pdf-container">
                <a href="fpdf/generar_reporte_censo.php" class="btn-pdf" target="_blank">
                    <i class="fa-solid fa-file-pdf"></i> Generar Reporte PDF
                </a>
            </div>

        <div class="container">
            
            <?php
            include "../modelo/conexion.php";
            include "../controlador/controlador_eliminar_persona.php";

            $sql = $conexion->query("
                SELECT p.idper, p.nombre, p.apellido, p.cedula, p.genero, p.fechaN, p.nacionalidad, 
                       p.parentesco, p.discapacidad,
                       c.telefono, c.correo,
                       d.num_casa, d.centro_votacion,
                       e.grado_instruccion,
                       t.ocupacion, t.lugar_trabajo,
                       v.carnet, v.serial, v.codigo, v.beneficios,
                       f.id_familia, f.nombre_familia,
                       IFNULL((SELECT GROUP_CONCAT(CONCAT(p2.nombre, ' ', p2.apellido) SEPARATOR ', ') 
                               FROM integrantes_familia i2 
                               JOIN personas p2 ON i2.id_persona = p2.idper 
                               WHERE i2.id_familia = i.id_familia AND i2.parentesco = 'Jefe'), '') as jefe_familia
                FROM personas p
                LEFT JOIN contacto c ON p.idper = c.idper
                LEFT JOIN domicilio d ON p.idper = d.idper
                LEFT JOIN educacion e ON p.idper = e.idper
                LEFT JOIN trabajo t ON p.idper = t.idper
                LEFT JOIN votacion v ON p.idper = v.idper
                LEFT JOIN integrantes_familia i ON p.idper = i.id_persona
                LEFT JOIN familias f ON i.id_familia = f.id_familia
            ");
            ?>
            
            <div class="button-container">
                <a href="registro_persona.php" class="btn-add">
                    <i class="fa-solid fa-plus"></i> Registrar Nuevo
                </a>
            </div>

            <div class="table-responsive">
                <table class="data-table" id="example">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>Cédula</th>
                            <th>Edad</th>
                            <th>Parentesco</th>
                            <th>Familia</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($datos = $sql->fetch_object()) { 
                            $edad = calcularEdad($datos->fechaN);
                        ?>
                            <tr>
                                <td><?= htmlspecialchars($datos->nombre) ?></td>
                                <td><?= htmlspecialchars($datos->apellido) ?></td>
                                <td><?= htmlspecialchars($datos->cedula) ?></td>
                                <td><?= $edad ?> años</td>
                                <td><?= htmlspecialchars($datos->parentesco) ?></td>
                                <td><?= htmlspecialchars($datos->nombre_familia) ?></td>

                                <td class="action-buttons">
                                    <a href="ver_persona.php?id=<?= $datos->idper ?>" 
                                       class="action-btn btn-view" title="Ver">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="editar_personas.php?id=<?= $datos->idper ?>" 
                                       class="action-btn btn-edit" title="Editar">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    <?php if ($_SESSION["rol"] == 1) : ?>
                                    <a href="#" onclick="confirmarEliminacion(<?= $datos->idper ?>, event)" 
                                       class="action-btn btn-delete" title="Eliminar">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- fin del contenido principal -->

    <!-- por ultimo se carga el footer -->
    <?php require('./layout/footer.php'); ?>

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Mostrar notificaciones al cargar la página
        $(document).ready(function() {
            <?php if(isset($_SESSION['success_message'])): ?>
                Swal.fire({
                    title: '¡Éxito!',
                    text: '<?= addslashes($_SESSION['success_message']) ?>',
                    icon: 'success',
                    confirmButtonText: 'Aceptar'
                });
                <?php unset($_SESSION['success_message']); ?>
            <?php endif; ?>

            <?php if(isset($_SESSION['error_message'])): ?>
                Swal.fire({
                    title: 'Error',
                    text: '<?= addslashes($_SESSION['error_message']) ?>',
                    icon: 'error',
                    confirmButtonText: 'Aceptar'
                });
                <?php unset($_SESSION['error_message']); ?>
            <?php endif; ?>
        });

        function confirmarEliminacion(id, event) {
            event.preventDefault();
            
            // Primero verificar si es jefe de familia
            fetch(`../controlador/verificar_jefe_familia.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.es_jefe) {
                        // Si es jefe, mostrar alerta especial
                        Swal.fire({
                            title: 'No se puede eliminar',
                            html: `Esta persona es jefe de familia. <br><br>Para eliminarla, primero debe asignar otro jefe a la familia <b>${data.nombre_familia}</b>.`,
                            icon: 'warning',
                            confirmButtonColor: '#0b96d6',
                            confirmButtonText: 'Ir a la familia'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = `detalle-familia.php?id=${data.id_familia}`;
                            }
                        });
                    } else {
                        // Si no es jefe, mostrar confirmación normal
                        Swal.fire({
                            title: '¿Está seguro?',
                            html: `<small class="text-muted"> Advertencia: Asegurate de que esta persona no sea jefe de familia o no será eliminado.</small>`,
                            text: "¡No podrá recuperar este registro!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#d33',
                            cancelButtonColor: '#3085d6',
                            confirmButtonText: 'Sí, eliminar',
                            cancelButtonText: 'Cancelar'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                Swal.fire({
                                    title: 'Eliminando...',
                                    html: 'Por favor espere',
                                    allowOutsideClick: false,
                                    didOpen: () => {
                                        Swal.showLoading();
                                    }
                                });
                                
                                window.location.href = `../controlador/controlador_eliminar_persona.php?id=${id}`;
                            }
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire('Error', 'Ocurrió un error al verificar el estado de la persona', 'error');
                });
        }

        // Mostrar alertas al cargar la página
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