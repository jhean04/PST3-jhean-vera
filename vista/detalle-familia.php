<?php
session_start();
if (empty($_SESSION['id'])) {
    header('location:login/login.php');
}

// Manejo de alertas
$alert_type = $_GET['alert_type'] ?? '';
$alert_message = $_GET['alert_message'] ?? '';

require '../modelo/conexion.php';

$id_familia = $_GET['id'] ?? 0;

// Consulta modificada para incluir datos de contacto y domicilio
$sql_familia = "SELECT f.id_familia, f.nombre_familia,
                CONCAT(p.nombre, ' ', p.apellido) AS jefe_familia, 
                p.cedula, p.genero, p.fechaN, p.idper,
                c.telefono, 
                d.num_casa
                FROM familias f
                JOIN personas p ON f.id_jefe_familia = p.idper
                LEFT JOIN contacto c ON p.idper = c.idper
                LEFT JOIN domicilio d ON p.idper = d.idper
                WHERE f.id_familia = $id_familia";

$result_familia = $conexion->query($sql_familia);
$familia = $result_familia->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle de Familia</title>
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
            margin-bottom: 25px;
        }
        
        .card-header {
            background-color: var(--primary-color);
            color: white;
            border-radius: 10px 10px 0 0 !important;
            padding: 15px 20px;
        }
        
        .info-header {
            background-color: var(--secondary-color) !important;
        }
        
        .badge-detail {
            background-color: var(--secondary-color);
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.85rem;
        }
        
        .table-responsive {
            border-radius: 0 0 10px 10px;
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
            font-weight: 600;
        }
        
        td {
            vertical-align: middle !important;
            padding: 12px 15px !important;
        }
        
        .btn-action {
            padding: 5px 10px;
            border-radius: 5px;
            margin: 0 3px;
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
        
        ul li:nth-child(3) .activo {
            background: var(--secondary-color) !important;
        }
        
        @media (max-width: 768px) {
            .page-content {
                margin-left: 0;
            }
            
            .card-body .row > div {
                margin-bottom: 20px;
            }
        }
    </style>

    <!-- Topbar -->
    <?php require('./layout/topbar.php'); ?>
    
    <!-- Sidebar -->
    <?php require('./layout/sidebar.php'); ?>

    <div class="page-content">
        <div class="container-fluid">
            <?php if ($alert_type && $alert_message): ?>
                <div class="alert alert-<?= $alert_type ?> alert-dismissible fade show mt-3" role="alert">
                    <i class="bi <?= $alert_type == 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill' ?> me-2"></i>
                    <?= $alert_message ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <?php if ($familia): ?>
            
            <div class="d-flex justify-content-between align-items-center mb-4" style="margin-top: 50px;">
                <h2 class="mb-0" style="margin-top: 80px;"><i class="bi bi-people-fill me-2"></i>Detalle de Familia</h2>
                <a href="familias.php" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Volver al listado
                </a>
            </div>
            
            <!-- Información Principal -->
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="mb-0" style="color: grey;">Familia: <?= $familia['nombre_familia'] ?></h3>
                    <div>
                        <?php if ($_SESSION["rol"] == 1) : ?>
                        <button class="btn btn-sm btn-outline-danger eliminar-familia" 
                                data-id="<?= $familia['id_familia'] ?>"
                                data-nombre="<?= htmlspecialchars($familia['nombre_familia']) ?>">
                            <i class="bi bi-trash"></i> Eliminar Familia
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-4 mb-md-0">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-person-badge fs-4 me-3" style="color: var(--secondary-color);"></i>
                                <h5 class="mb-0">Información del Jefe</h5>
                            </div>
                            <div class="ps-5">
                                <p><strong>Nombre:</strong> <?= $familia['jefe_familia'] ?></p>
                                <p><strong>Cédula:</strong> <?= $familia['cedula'] ?></p>
                                <p><strong>Género:</strong> <?= $familia['genero'] ?></p>
                                <p><strong>Fecha Nacimiento:</strong> <?= date('d/m/Y', strtotime($familia['fechaN'])) ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-house-door fs-4 me-3" style="color: var(--secondary-color);"></i>
                                <h5 class="mb-0">Información Familiar</h5>
                            </div>
                            <div class="ps-5">
                                <p><strong>Dirección:</strong> <?= $familia['num_casa'] ?: '<span class="text-muted">No especificada</span>' ?></p>
                                <p><strong>Teléfono:</strong> 
                                    <?= ($familia['telefono'] ?: $familia['telefono_contacto']) ?: '<span class="text-muted">No especificado</span>' ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Integrantes de la Familia -->
            <div class="card">
                <div class="card-header info-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0" style="color: white;"><i class="bi bi-people me-2"></i>Integrantes Familiares</h4>
                    <div>
                        <span class="badge bg-white text-dark me-2">
                            <?php
                            $sql_count = "SELECT COUNT(*) as total FROM integrantes_familia WHERE id_familia = $id_familia";
                            $count = $conexion->query($sql_count)->fetch_assoc()['total'];
                            echo $count . ' integrante' . ($count != 1 ? 's' : '');
                            ?>
                        </span>
                       
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Cédula</th>
                                    <th>Género</th>
                                    <th>Fecha Nac.</th>
                                    <th>Parentesco</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql_integrantes = "SELECT p.idper, p.nombre, p.apellido, p.cedula, p.genero, 
                                                          p.fechaN, ifam.parentesco, ifam.es_jefe
                                                   FROM integrantes_familia ifam
                                                   JOIN personas p ON ifam.id_persona = p.idper
                                                   WHERE ifam.id_familia = $id_familia
                                                   ORDER BY ifam.es_jefe DESC, p.nombre";
                                $result_integrantes = $conexion->query($sql_integrantes);
                                
                                if ($result_integrantes->num_rows > 0):
                                    while($integrante = $result_integrantes->fetch_assoc()):
                                ?>
                                <tr>
                                    <td>
                                        <?= $integrante['nombre'] . ' ' . $integrante['apellido'] ?>
                                        <?php if ($integrante['es_jefe']): ?>
                                            <span class="badge-detail ms-2">Jefe</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $integrante['cedula'] ?></td>
                                    <td><?= $integrante['genero'] ?></td>
                                    <td><?= date('d/m/Y', strtotime($integrante['fechaN'])) ?></td>
                                    <td><?= $integrante['parentesco'] ?></td>
                                    <td>
                                        <div class="d-flex">
                                            <?php if (!$integrante['es_jefe']): ?>
                                                <?php if ($_SESSION["rol"] == 1) : ?>
                                                <button class="btn btn-sm btn-outline-danger me-2 eliminar-integrante" 
                                                        data-id="<?= $integrante['idper'] ?>"
                                                        data-nombre="<?= htmlspecialchars($integrante['nombre'].' '.$integrante['apellido']) ?>">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            <?php endif; ?>    
                                            <?php endif; ?>
                                           
                                        </div>
                                    </td>
                                </tr>
                                <?php
                                    endwhile;
                                else:
                                ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <div class="empty-state">
                                            <i class="bi bi-people"></i>
                                            <h4 class="mt-3">No se encontraron integrantes</h4>
                                            <p class="text-muted">Agregue integrantes a esta familia</p>
                                            <a href="agregar_integrante.php?id_familia=<?= $id_familia ?>" class="btn btn-primary mt-3">
                                                <i class="bi bi-plus"></i> Agregar Integrante
                                            </a>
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
            <div class="alert alert-danger d-flex align-items-center mt-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <div>
                    Familia no encontrada. Verifique el ID proporcionado.
                </div>
            </div>
            <div class="text-center mt-3">
                <a href="familias.php" class="btn btn-primary">
                    <i class="bi bi-arrow-left"></i> Volver al listado
                </a>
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
            window.history.replaceState({}, document.title, window.location.pathname + '?id=<?= $id_familia ?>');
        }

        // Eliminar integrante
        document.querySelectorAll('.eliminar-integrante').forEach(btn => {
            btn.addEventListener('click', function() {
                const idPersona = this.getAttribute('data-id');
                const nombre = this.getAttribute('data-nombre');
                
                Swal.fire({
                    title: `¿Eliminar integrante?`,
                    html: `¿Está seguro que desea eliminar a <b>${nombre}</b> de esta familia?<br><br>
                          <small class="text-muted">Nota: La persona no se eliminará del sistema, solo se quitará de esta familia.</small>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#0b96d6',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Sí, quitar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = `../controlador/eliminar_integrante.php?id_persona=${idPersona}&id_familia=<?= $id_familia ?>`;
                    }
                });
            });
        });
        
        // Eliminar familia
        const btnEliminarFamilia = document.querySelector('.eliminar-familia');
        if (btnEliminarFamilia) {
            btnEliminarFamilia.addEventListener('click', function() {
                const idFamilia = this.getAttribute('data-id');
                const nombreFamilia = this.getAttribute('data-nombre');
                
                Swal.fire({
                    title: `¿Eliminar familia?`,
                    html: `¿Está seguro que desea eliminar la familia <b>${nombreFamilia}</b>?<br><br>
                          <small class="text-muted">Advertencia: Esta acción eliminará todos los registros asociados a esta familia.</small>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#0b96d6',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar',
                    showLoaderOnConfirm: true,
                    preConfirm: () => {
                        return fetch(`../controlador/eliminar_familia.php?id_familia=${idFamilia}`)
                            .then(response => {
                                if (!response.ok) {
                                    throw new Error(response.statusText);
                                }
                                return response.json();
                            })
                            .catch(error => {
                                Swal.showValidationMessage(
                                    `Error: ${error}`
                                );
                            });
                    },
                    allowOutsideClick: () => !Swal.isLoading()
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            title: '¡Eliminada!',
                            text: `La familia ${nombreFamilia} ha sido eliminada.`,
                            icon: 'success',
                            confirmButtonColor: '#0b96d6'
                        }).then(() => { 
                            window.location.href = 'familias.php';
                        });
                    }
                });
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