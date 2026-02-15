
<?php
error_reporting(0);
session_start();
if (empty($_SESSION['id'])) {
    header('location:login/login.php');
}

?>

<style>
  ul li:nth-child(6) .activo{
    background: rgb(11, 150, 214) !important;
  }
</style>
  
<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>
<?php
   if (empty($_SESSION['rol'] != '2')) {
    echo "
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Acceso denegado',
            text: 'No tienes permisos para acceder a esta página por seguridad sera redirigido al login.',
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

<!-- inicio del contenido principal -->
<div class="page-content"><br><br>
    <div class="container">
        <h4 class="text-center text-secondary mb-4">LISTA DE USUARIOS</h4>

        <?php
        include "../controlador/controlador_modificar_usuario.php";
        include "../controlador/controlador_eliminar_usuario.php";

        $sql = $conexion->query("
            SELECT u.id_usuario, u.usuario, u.status, r.nombre as rol_nombre,
                   IFNULL(d.nombre, 'No registrado') as nombre,
                   IFNULL(d.apellido, 'No registrado') as apellido,
                   IFNULL(d.correo, 'No registrado') as correo
            FROM usuario u
            LEFT JOIN datos_personales d ON u.id_usuario = d.id_usuario
            LEFT JOIN roles r ON u.id_rol = r.id
            ORDER BY u.id_usuario DESC
        ");
        ?>
        
        <a href="registro_usuario.php" class="btn-add">
            <i class="fa-solid fa-plus"></i> Registrar Nuevo
        </a>
        
        <table class="data-table" id="example">
            <thead>
                <tr>
                    <th>Usuario</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Correo</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($datos = $sql->fetch_object()) { 
                    // Reemplazamos el match() con un switch tradicional
                    switch($datos->status) {
                        case 0:
                            $estado = '<span class="badge bg-danger">Inactivo</span>';
                            break;
                        case 1:
                            $estado = '<span class="badge bg-success">Activo</span>';
                            break;
                        case 2:
                            $estado = '<span class="badge bg-warning">Pendiente datos</span>';
                            break;
                        default:
                            $estado = 'Desconocido';
                    }
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($datos->usuario) ?></td>
                        <td><?= htmlspecialchars($datos->nombre) ?></td>
                        <td><?= htmlspecialchars($datos->apellido) ?></td>
                        <td><?= htmlspecialchars($datos->correo) ?></td>
                        <td><?= htmlspecialchars($datos->rol_nombre) ?></td>
                        <td><?= $estado ?></td>
                        <td>
                            <a href="#" data-toggle="modal" data-target="#modalEditar<?= $datos->id_usuario ?>" 
                               class="action-btn btn-edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            
                            <a href="usuario.php?id=<?= $datos->id_usuario ?>" 
                                 onclick="advertencia(event)" 
                                 class="action-btn btn-delete">
                                  <i class="fa-solid fa-trash-can"></i>
                              </a>
                             
                        </td>
                    </tr>
                    
                    <!-- Modal para editar -->
                    <div class="modal fade" id="modalEditar<?= $datos->id_usuario ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Modificar Usuario</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form action="" method="POST">
                                        <input type="hidden" name="txtid" value="<?= $datos->id_usuario ?>">
                                        
                                        <div class="form-group">
                                            <label>Rol</label>
                                            <select class="form-control" name="txtrol" required>
                                                <?php 
                                                $roles = $conexion->query("SELECT * FROM roles");
                                                while ($rol = $roles->fetch_object()) {
                                                    $selected = $rol->id == $datos->id_rol ? 'selected' : '';
                                                    echo "<option value='$rol->id' $selected>$rol->nombre</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label>Estado</label>
                                            <select class="form-control" name="txtstatus" required>
                                                <option value="0" <?= $datos->status == 0 ? 'selected' : '' ?>>Inactivo</option>
                                                <option value="1" <?= $datos->status == 1 ? 'selected' : '' ?>>Activo</option>
                                                <option value="2" <?= $datos->status == 2 ? 'selected' : '' ?>>Pendiente datos</option>
                                            </select>
                                        </div>
                                        
                                        <div class="text-right">
                                            <a href="usuario.php" class="btn btn-secondary">Atrás</a>
                                            <button type="submit" name="btnmodificar" class="btn-submit">Guardar</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<!-- fin del contenido principal -->

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>