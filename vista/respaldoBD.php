<?php
session_start();
if (empty($_SESSION['id'])) {
    header('location:login/login.php');
    exit();
}

include "../modelo/conexion.php";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Respaldo de Base de Datos</title>
    <link rel="icon" type="image/png" sizes="96x96" href="../public/img-inicio/ccc.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        .btn-backup {
            display: inline-block;
            padding: 10px 20px;
            margin-bottom: 15px;
            background-color: #28a745;
            color: white;
            border-radius: 4px;
            text-decoration: none;
        }

        .btn-backup:hover {
            background-color: #218838;
            color: white;
        }

        .backup-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .backup-table th, .backup-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        .backup-table th {
            background-color: #f2f2f2;
        }

        .backup-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .action-btn {
            padding: 5px 10px;
            margin: 0 2px;
            border-radius: 4px;
            text-decoration: none;
            color: white;
            font-size: 14px;
        }

        .download-btn {
            background-color: #007bff;
        }

        .download-btn:hover {
            background-color: #0069d9;
        }

        .restore-btn {
            background-color: #ffc107;
            color: #212529;
        }

        .restore-btn:hover {
            background-color: #e0a800;
            color: #212529;
        }

        .delete-btn {
            background-color: #dc3545;
        }

        .delete-btn:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
    <!-- Cargar el topbar -->
    <?php require('./layout/topbar.php'); ?>
    <!-- Cargar el sidebar -->
    <?php require('./layout/sidebar.php'); ?>
    <?php
   if (empty($_SESSION['rol'] != '2')) {
    echo "
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Acceso denegado',
            text: 'No tienes permisos para acceder a esta ubicacion por seguridad sera redirigido al login.',
            confirmButtonText: 'Aceptar'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '../controlador/controlador_cerrar_sesion.php'; // Cambia esta URL a donde quieres redirigir al usuario
            }
        });
    </script>";
    exit();
}

?>

    <!-- Contenido principal -->
    <div class="page-content"><br><br>
        <h1><i class="fa-solid fa-database"></i> Respaldo de Base de Datos</h1>
        <div class="container">
            <a href="../controlador/controlador_backup.php?action=create" class="btn-backup">
                <i class="fa-solid fa-download"></i> Realizar Respaldo
            </a>

            <h3>Respaldos existentes</h3>
            <table class="backup-table">
                <thead>
                    <tr>
                        <th>Nombre del archivo</th>
                        
                        <th>Tamaño</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Obtener lista de respaldos de la base de datos
                    $query = "SELECT * FROM respaldos ORDER BY fecha DESC";
                    $result = $conexion->query($query);
                    
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $size = round($row['size'] / 1024, 2); // Convertir a KB
                            echo "<tr>
                                <td>{$row['nombre']}</td>
                                
                                <td>{$size} KB</td>
                                <td>
                                    <a href='../controlador/controlador_backup.php?action=download&id={$row['id']}' class='action-btn download-btn' title='Descargar'>
                                        <i class='fas fa-download'></i>
                                    </a>
                                    <a href='#' onclick='confirmRestore({$row['id']})' class='action-btn restore-btn' title='Restaurar'>
                                        <i class='fas fa-undo'></i>
                                    </a>
                                    <a href='#' onclick='confirmDelete({$row['id']})' class='action-btn delete-btn' title='Eliminar'>
                                        <i class='fas fa-trash'></i>
                                    </a>
                                </td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4'>No hay respaldos disponibles</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <!-- Fin del contenido principal -->

    <!-- Cargar el footer -->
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

        function confirmRestore(id) {
            Swal.fire({
                title: '¿Restaurar este respaldo?',
                text: "Esta acción sobrescribirá los datos actuales. ¿Estás seguro?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ffc107',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, restaurar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `../controlador/controlador_backup.php?action=restore&id=${id}`;
                }
            });
        }

        function confirmDelete(id) {
            Swal.fire({
                title: '¿Eliminar este respaldo?',
                text: "No podrás revertir esta acción",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `../controlador/controlador_backup.php?action=delete&id=${id}`;
                }
            });
        }
    </script>
</body>
</html>