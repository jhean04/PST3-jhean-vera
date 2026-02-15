<?php
session_start();
if (empty($_SESSION['id'])) {
    header('location:login/login.php');
}

// Mostrar alertas si existen
$alert_type = $_SESSION['alert_type'] ?? '';
$alert_message = $_SESSION['alert_message'] ?? '';

// Limpiar las alertas después de mostrarlas
unset($_SESSION['alert_type']);
unset($_SESSION['alert_message']);

// También mantener las alertas GET por si acaso
$alert_type = $alert_type ?: ($_GET['alert_type'] ?? '');
$alert_message = $alert_message ?: ($_GET['alert_message'] ?? '');
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asignar Cilindro de Gas</title>
    <link rel="icon" type="image/png" sizes="96x96" href="../public/img-inicio/ccc.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #00354e;
            --secondary-color: #0b96d6;
            --accent-color: #e9f7fe;
        }
        
    
        
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: none;
            margin-bottom: 30px;
        }
        
        .card-header {
            background-color: var(--primary-color);
            color: white;
            border-radius: 10px 10px 0 0 !important;
            padding: 15px 20px;
        }
        
        .form-label {
            font-weight: 600;
            color: var(--primary-color);
        }
        
        .form-control, .form-select {
            border-radius: 8px;
            padding: 10px 15px;
            border: 1px solid #ced4da;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 0.25rem rgba(11, 150, 214, 0.25);
        }
        
        .btn-primary {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 500;
        }
        
        .btn-primary:hover {
            background-color: #0a85c2;
            border-color: #0a85c2;
        }
        
        .btn-secondary {
            border-radius: 8px;
            padding: 8px 20px;
            font-weight: 500;
        }
        
        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
        }
        
        table {
            margin-bottom: 0 !important;
        }
        
        thead {
            background-color: var(--primary-color);
            color: white;
        }
        
        th {
            padding: 12px 15px !important;
        }
        
        td {
            vertical-align: middle !important;
            padding: 12px 15px !important;
        }
        
        .badge-cilindro {
            background-color: var(--secondary-color);
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
        }
        
        .empty-state {
            padding: 40px;
            text-align: center;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 50px;
            margin-bottom: 20px;
            color: #dee2e6;
        }
        
        ul li:nth-child(4) .activo {
            background: var(--secondary-color) !important;
        }
        
        @media (max-width: 768px) {
            .page-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Topbar -->
    <?php require('./layout/topbar.php'); ?>
    
    <!-- Sidebar -->
    <?php require('./layout/sidebar.php'); ?>

    <div class="page-content">
        <div class="container">
            <?php if ($alert_type && $alert_message): ?>
                <div class="alert alert-<?= $alert_type ?> alert-dismissible fade show mt-3" role="alert">
                    <?= $alert_message ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0"><i class="bi bi-fire me-2"></i>Asignar Cilindro de Gas</h2>
                <a href="jornada-gas.php" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Volver
                </a>
            </div>
            
            <?php
            require '../modelo/conexion.php';
            
            $id_familia = $_GET['id_familia'] ?? 0;
            $sql_familia = "SELECT f.id_familia, f.nombre_familia, 
                            CONCAT(p.nombre, ' ', p.apellido) AS jefe_familia
                            FROM familias f
                            JOIN personas p ON f.id_jefe_familia = p.idper
                            WHERE f.id_familia = $id_familia";
            $result_familia = $conexion->query($sql_familia);
            $familia = $result_familia->fetch_assoc();
            
            if ($familia):
            ?>
            
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0" style="color: grey;"><i class="bi bi-people-fill me-2"></i><?= $familia['nombre_familia'] ?></h5>
                        <p class="mb-0" style="color: grey;"><i class="bi bi-person-fill"></i> Jefe: <?= $familia['jefe_familia'] ?></p>
                    </div>
        
                </div>
                
                <div class="card-body">
                    <form id="formCilindro" method="post">
                        <input type="hidden" name="id_familia" value="<?= $familia['id_familia'] ?>">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tipo_cilindro" class="form-label">Tipo de Cilindro</label>
                                <select class="form-select" id="tipo_cilindro" name="tipo_cilindro" required>
                                    <option value="" selected disabled>Seleccione un tipo</option>
                                    <option value="pequeño">Pequeño</option>
                                    <option value="mediano">Mediano</option>
                                    <option value="grande">Grande</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="fecha_asignacion" class="form-label">Fecha de Asignación</label>
                                <input type="date" class="form-control" id="fecha_asignacion" name="fecha_asignacion" 
                                       value="<?= date('Y-m-d') ?>" required>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="observaciones" class="form-label">Observaciones</label>
                            <textarea class="form-control" id="observaciones" name="observaciones" rows="3" 
                                      placeholder="Ingrese cualquier observación relevante..."></textarea>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="reset" class="btn btn-outline-secondary me-md-2">
                                <i class="bi bi-x-circle"></i> Limpiar
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Asignar Cilindro
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-gas-cylinder me-2"></i>Cilindros Asignados</h5>
                </div>
                
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Tipo</th>
                                    <th>Fecha</th>
                                    <th>Observaciones</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql_cilindros = "SELECT * FROM cilindros_gas 
                                                 WHERE id_familia = $id_familia
                                                 ORDER BY fecha_asignacion DESC";
                                $result_cilindros = $conexion->query($sql_cilindros);
                                
                                if ($result_cilindros->num_rows > 0):
                                    while($cilindro = $result_cilindros->fetch_assoc()):
                                ?>
                                <tr>
                                    <td>
                                        <span class="badge-cilindro">
                                            <i class="bi bi-gas-cylinder"></i> <?= ucfirst($cilindro['tipo_cilindro']) ?>
                                        </span>
                                    </td>
                                    <td><?= date('d/m/Y', strtotime($cilindro['fecha_asignacion'])) ?></td>
                                    <td><?= $cilindro['observaciones'] ?: '<span class="text-muted">Ninguna</span>' ?></td>
                                    <td class="text-center">
                                        <?php if ($_SESSION["rol"] == 1) : ?>
                                        <button class="btn btn-sm btn-outline-danger" 
                                                onclick="confirmarEliminacion(<?= $cilindro['id_cilindro'] ?>)">
                                            <i class="bi bi-trash"></i>
                                        <?php endif; ?>
                                        </button>
                                    </td>
                                </tr>
                                <?php
                                    endwhile;
                                else:
                                ?>
                                <tr>
                                    <td colspan="4" class="text-center py-4">
                                        <div class="empty-state">
                                            <i class="bi bi-gas-cylinder" style="font-size: 3rem;"></i>
                                            <h4 class="mt-3">No hay cilindros asignados</h4>
                                            <p class="text-muted">Asigne un cilindro usando el formulario superior</p>
                                        </div>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <?php else: ?>
            <div class="alert alert-danger d-flex align-items-center" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <div>
                    Familia no encontrada. Verifique el ID proporcionado.
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <?php require('./layout/footer.php'); ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 para alertas bonitas -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
// Modificar el evento submit del formulario

document.getElementById('formCilindro').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    // Validación básica
    if (!formData.get('tipo_cilindro')) {
        Swal.fire({
            title: 'Campo requerido',
            text: 'Debe seleccionar un tipo de cilindro',
            icon: 'error',
            confirmButtonColor: '#0b96d6'
        });
        return;
    }
    
    // Mostrar carga
    Swal.fire({
        title: 'Procesando',
        html: 'Asignando cilindro...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // Enviar por AJAX (asegúrate que la ruta sea correcta)
    fetch('../controlador/controlador_procesar_cilindro.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Error en la respuesta del servidor');
        }
        return response.json();
    })
    .then(data => {
        Swal.close();
        
        if (data.success) {
            Swal.fire({
                title: 'Éxito',
                text: data.message,
                icon: 'success',
                confirmButtonColor: '#0b96d6'
            }).then(() => {
                // Recargar la página para mostrar los cambios
                window.location.reload();
            });
        } else {
            Swal.fire({
                title: 'Error',
                text: data.message,
                icon: 'error',
                confirmButtonColor: '#0b96d6'
            });
        }
    })
    .catch(error => {
        Swal.close();
        Swal.fire({
            title: 'Error',
            text: 'Ocurrió un error inesperado: ' + error.message,
            icon: 'error',
            confirmButtonColor: '#0b96d6'
        });
        console.error('Error:', error);
    });
});

        // Validación del formulario
        document.getElementById('formCilindro').addEventListener('submit', function(e) {
            const tipoCilindro = document.getElementById('tipo_cilindro').value;
            
            if (!tipoCilindro) {
                e.preventDefault();
                Swal.fire({
                    title: 'Campo requerido',
                    text: 'Debe seleccionar un tipo de cilindro',
                    icon: 'error',
                    confirmButtonColor: '#0b96d6'
                });
            }
        });
        
        // Mostrar alertas de la URL
        const urlParams = new URLSearchParams(window.location.search);
        const alertType = urlParams.get('alert_type');
        const alertMessage = urlParams.get('alert_message');
        
        if (alertType && alertMessage) {
            Swal.fire({
                title: alertType === 'success' ? 'Éxito' : 'Error',
                text: alertMessage,
                icon: alertType,
                confirmButtonColor: '#0b96d6'
            });
            
            // Limpiar parámetros de la URL
            window.history.replaceState({}, document.title, window.location.pathname);
        }
 
// Función para eliminar cilindro con AJAX
function confirmarEliminacion(idCilindro) {
    Swal.fire({
        title: '¿Está seguro?',
        text: "Esta acción eliminará el registro del cilindro asignado",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#0b96d6',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            // Mostrar carga
            Swal.fire({
                title: 'Eliminando',
                html: 'Por favor espere...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Enviar solicitud AJAX
            fetch(`../controlador/controlador_eliminar_cilindro.php?id=${idCilindro}&id_familia=<?= $id_familia ?>`)
                .then(response => response.json())
                .then(data => {
                    Swal.close();
                    
                    if (data.success) {
                        Swal.fire({
                            title: 'Éxito',
                            text: data.message,
                            icon: 'success',
                            confirmButtonColor: '#0b96d6'
                        }).then(() => {
                            // Recargar solo la tabla de cilindros
                            actualizarTablaCilindros();
                        });
                    } else {
                        Swal.fire({
                            title: 'Error',
                            text: data.message,
                            icon: 'error',
                            confirmButtonColor: '#0b96d6'
                        });
                    }
                })
                .catch(error => {
                    Swal.close();
                    Swal.fire({
                        title: 'Error',
                        text: 'Ocurrió un error inesperado',
                        icon: 'error',
                        confirmButtonColor: '#0b96d6'
                    });
                });
        }
    });
}

// Función para actualizar solo la tabla de cilindros
function actualizarTablaCilindros() {
    fetch(`../controlador/controlador_obtener_cilindros.php?id_familia=<?= $id_familia ?>`)
        .then(response => response.text())
        .then(html => {
            document.querySelector('.table-responsive').innerHTML = html;
        })
        .catch(error => {
            console.error('Error al actualizar la tabla:', error);
            // Si falla, recargar toda la página
            window.location.reload();
        });
}
</script>

</body>
</html>

<?php
if (isset($conexion)) {
    $conexion->close();
}
?>