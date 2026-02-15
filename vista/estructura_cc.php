<?php
error_reporting(0);
session_start();
if (empty($_SESSION['id'])) {
    header('location:login/login.php');
}
?>

<style>
  ul li:nth-child(5) .activo{
    background: rgb(11, 150, 214) !important;
  }
  
  .is-invalid {
    border-color: #dc3545 !important;
  }

  .invalid-feedback {
    display: none;
    width: 100%;
    margin-top: 0.25rem;
    font-size: 0.875em;
    color: #dc3545;
  }

  .is-invalid ~ .invalid-feedback {
    display: block;
  }
</style>
  
<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content"><br><br>
    <div class="container">
        <h4 class="text-center text-secondary mb-4">ESTRUCTURA CONSEJO COMUNAL</h4>

        <?php
        include "../controlador/controlador_modificar_estructura_cc.php";
        include "../controlador/controlador_eliminar_estructura_cc.php";

        $sql = $conexion->query("
            SELECT e.id, e.nombres, e.apellidos, e.cedula,
                   c.nombre_cargo as cargo
            FROM estructura_cc e
            LEFT JOIN id_cargo_cc c ON e.cargo_cc = c.id
            ORDER BY e.id DESC
        ");
        ?>
        
        <a href="registro_estructura_cc.php" class="btn-add">
            <i class="fa-solid fa-plus"></i> Registrar Nuevo
        </a>
        
        <table class="data-table" id="example">
            <thead>
                <tr>
                    <th>Nombres</th>
                    <th>Apellidos</th>
                    <th>Cédula</th>
                    <th>Cargo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($datos = $sql->fetch_object()) { ?>
                    <tr>
                        <td><?= htmlspecialchars($datos->nombres) ?></td>
                        <td><?= htmlspecialchars($datos->apellidos) ?></td>
                        <td><?= htmlspecialchars($datos->cedula) ?></td>
                        <td><?= htmlspecialchars($datos->cargo) ?></td>
                        <td>
                            <a href="#" data-toggle="modal" data-target="#modalEditar<?= $datos->id ?>" 
                               class="action-btn btn-edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <a href="estructura_cc.php?id=<?= $datos->id ?>" 
                                 onclick="advertencia(event)" 
                                 class="action-btn btn-delete">
                                  <i class="fa-solid fa-trash-can"></i>
                              </a>
                        </td>
                    </tr>
                    
                    <!-- Modal para editar -->
                    <div class="modal fade" id="modalEditar<?= $datos->id ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Modificar Miembro Consejo Comunal</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form action="" method="POST" id="formEditar<?= $datos->id ?>">
                                        <input type="hidden" name="txtid" value="<?= $datos->id ?>">
                                        
                                        <div class="form-group">
                                            <label>Nombres</label>
                                            <input type="text" class="form-control" name="txtnombres" 
                                                   value="<?= htmlspecialchars($datos->nombres) ?>" required>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label>Apellidos</label>
                                            <input type="text" class="form-control" name="txtapellidos" 
                                                   value="<?= htmlspecialchars($datos->apellidos) ?>" required>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label>Cédula</label>
                                            <input type="text" class="form-control" name="txtcedula" id="cedula<?= $datos->id ?>" 
                                                   value="<?= htmlspecialchars($datos->cedula) ?>" required>
                                            <div class="invalid-feedback" id="cedulaFeedback<?= $datos->id ?>">
                                                Esta cédula ya está registrada
                                            </div>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label>Cargo</label>
                                            <select class="form-control" name="txtcargo" required>
                                                <?php 
                                                $cargos = $conexion->query("SELECT * FROM id_cargo_cc");
                                                while ($cargo = $cargos->fetch_object()) {
                                                    $selected = $cargo->id == $datos->cargo_cc ? 'selected' : '';
                                                    echo "<option value='$cargo->id' $selected>$cargo->nombre_cargo</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        
                                        <div class="text-right">
                                            <a href="estructura_cc.php" class="btn btn-secondary">Atrás</a>
                                            <button type="submit" name="btnmodificar" class="btn-submit" id="btnSubmit<?= $datos->id ?>">Guardar</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <script>
                    $(document).ready(function() {
                        // Validación en tiempo real para la cédula
                        $('#cedula<?= $datos->id ?>').on('input', function() {
                            var cedula = $(this).val();
                            var idActual = <?= $datos->id ?>;
                            
                            if(cedula.length >= 6) { // Solo validar si tiene al menos 6 caracteres
                                $.ajax({
                                    url: '../controlador/validar_cedula.php',
                                    type: 'POST',
                                    data: {
                                        cedula: cedula,
                                        id: idActual
                                    },
                                    success: function(response) {
                                        if(response.existe) {
                                            $('#cedula<?= $datos->id ?>').addClass('is-invalid');
                                            $('#btnSubmit<?= $datos->id ?>').prop('disabled', true);
                                        } else {
                                            $('#cedula<?= $datos->id ?>').removeClass('is-invalid');
                                            $('#btnSubmit<?= $datos->id ?>').prop('disabled', false);
                                        }
                                    }
                                });
                            } else {
                                $('#cedula<?= $datos->id ?>').removeClass('is-invalid');
                                $('#btnSubmit<?= $datos->id ?>').prop('disabled', false);
                            }
                        });
                    });
                    </script>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<!-- fin del contenido principal -->

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>

validar_cedula.php