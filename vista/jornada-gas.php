<?php
session_start();
if (empty($_SESSION['id'])) {
    header('location:login/login.php');
}

require '../modelo/conexion.php';

// Consultas SQL (mantenemos las mismas)
$sql_familias = "SELECT 
                    f.id_familia,
                    CONCAT(p.nombre, ' ', p.apellido) AS jefe_familia,
                    p.cedula,
                    f.nombre_familia,
                    (SELECT COUNT(*) FROM integrantes_familia WHERE id_familia = f.id_familia) - 1 AS miembros_familia
                FROM 
                    familias f
                JOIN 
                    personas p ON f.id_jefe_familia = p.idper
                ORDER BY 
                    f.nombre_familia";

$result_familias = $conexion->query($sql_familias);

$sql_cilindros = "SELECT 
                    id_familia, 
                    tipo_cilindro, 
                    COUNT(*) as cantidad 
                 FROM 
                    cilindros_gas 
                 GROUP BY 
                    id_familia, tipo_cilindro";
$result_cilindros = $conexion->query($sql_cilindros);

$cilindros_por_familia = [];
while ($row = $result_cilindros->fetch_assoc()) {
    $id_familia = $row['id_familia'];
    if (!isset($cilindros_por_familia[$id_familia])) {
        $cilindros_por_familia[$id_familia] = [];
    }
    $cilindros_por_familia[$id_familia][] = $row['tipo_cilindro'] . ' (' . $row['cantidad'] . ')';
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jornada de Distribución de Gas</title>
    <link rel="icon" type="image/png" sizes="96x96" href="../public/img-inicio/ccc.png">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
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
        
        .dataTables_wrapper {
            padding: 20px;
        }
        
        .dataTables_length,
        .dataTables_filter {
            margin-bottom: 15px;
        }
        
        .dataTables_info,
        .dataTables_paginate {
            margin-top: 15px;
        }
        
        table.dataTable {
            margin-top: 0 !important;
            margin-bottom: 15px !important;
        }
        
        .badge-cilindro {
            background-color: var(--secondary-color);
            color: white;
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 0.75rem;
            margin-right: 5px;
            display: inline-block;
        }
        
        .btn-sm {
            padding: 5px 10px;
            font-size: 0.875rem;
            border-radius: 5px;
            margin: 2px;
        }
        
        .empty-state {
            padding: 40px;
            text-align: center;
            color: #6c757d;
        }
        
        /* Estilos para DataTables responsive */
        .dtr-data {
            font-weight: bold;
        }
        
        /* Ajustes para móviles */
        @media (max-width: 768px) {
            .page-content {
                margin-left: 0;
            }
            
            .dataTables_wrapper .dataTables_length,
            .dataTables_wrapper .dataTables_filter {
                text-align: left !important;
                float: none !important;
            }
        }
        
        ul li:nth-child(4) .activo {
            background: var(--secondary-color) !important;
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
</head>
<body>
    <!-- Topbar -->
    <?php require('./layout/topbar.php'); ?>
    
    <!-- Sidebar -->
    <?php require('./layout/sidebar.php'); ?>

    <div class="page-content"><br><br>
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0"><i class="bi bi-fire me-2"></i>Jornada de Distribución de Gas</h2>
            </div>
            
            <!-- Contenedor para el botón PDF -->
            <div class="btn-pdf-container">
                <a href="fpdf/generar_reporte_gas.php" class="btn-pdf" target="_blank">
                    <i class="fa-solid fa-file-pdf"></i> Generar Reporte PDF
                </a>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0" style="color: grey;"><i class="bi bi-people-fill me-2"></i>Familias Registradas</h5>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table id="exampleGas" class="table table-hover w-100">
                            <thead>
                                <tr>
                                    <th>Jefe de Familia</th>
                                    <th>Cédula</th>
                                    <th>Familia</th>
                                    <th>Cilindros</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($result_familias->num_rows > 0): ?>
                                    <?php while($familia = $result_familias->fetch_assoc()): ?>
                                        <?php
                                        $id_familia = $familia['id_familia'];
                                        $cilindros_info = isset($cilindros_por_familia[$id_familia]) ? 
                                            $cilindros_por_familia[$id_familia] : [];
                                        ?>
                                        <tr>
                                            <td><?= $familia['jefe_familia'] ?></td>
                                            <td><?= $familia['cedula'] ?></td>
                                            <td><?= $familia['nombre_familia'] ?></td>
                                            <td>
                                                <?php if (!empty($cilindros_info)): ?>
                                                    <?php foreach ($cilindros_info as $cilindro): ?>
                                                        <span class="badge-cilindro">
                                                            <i class="bi bi-gas-cylinder"></i> <?= $cilindro ?>
                                                        </span>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <span class="text-muted">Ninguno</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group" role="group">
                                                    <a href="asignar-cilindros.php?id_familia=<?= $id_familia ?>" 
                                                       class="btn btn-success btn-sm" 
                                                       title="Asignar cilindro"
                                                       data-bs-toggle="tooltip">
                                                        <i class="bi bi-plus-lg"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4">
                                            <div class="empty-state">
                                                <i class="bi bi-people" style="font-size: 3rem;"></i>
                                                <h4 class="mt-3">No hay familias registradas</h4>
                                                <p class="text-muted">Comienza agregando una nueva familia al sistema</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php require('./layout/footer.php'); ?>

    <!-- jQuery (necesario para DataTables) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Inicializar DataTable
            $('#exampleGas').DataTable({
                responsive: true,
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
                },
                dom: "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                     "<'row'<'col-sm-12'tr>>" +
                     "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                initComplete: function() {
                    // Aplicar tooltips después de inicializar DataTables
                    $('[data-bs-toggle="tooltip"]').tooltip();
                },
                columnDefs: [
                    { responsivePriority: 0, targets: 0 }, // Jefe de familia
                    { responsivePriority: 1, targets: 2 }, // Nombre familia
                    { responsivePriority: 3, targets: 4 }, // Acciones (ahora es la columna 4)
                    { orderable: false, targets: [3, 4] }, // Deshabilitar orden en cilindros y acciones
                    { searchable: false, targets: [3, 4] } // Deshabilitar búsqueda en algunas columnas
                ]
            });
            
            // Alternar sidebar en móviles
            $('.sidebar-toggle').click(function() {
                $('.page-content').toggleClass('collapsed');
            });
        });
    </script>
</body>
</html>

<?php
$conexion->close();
?>