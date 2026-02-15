<?php
error_reporting(0);
session_start();
if (empty($_SESSION['id'])) {
    header('location:login/login.php');
}

include '../modelo/conexion.php';
?>

<style>
  /* Tus estilos actuales */
</style>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content"><br><br>
    <div class="container">
        <h4 class="text-center text-secondary mb-4">REGISTRO DE ESTRUCTURA CLAP</h4>

        <?php
        include "../controlador/controlador_registrar_estructura_clap.php";
        ?>

        <div class="form-container">
            <form action="#" method="POST">
                <div class="form-group">
                    <label class="form-label">Nombres*</label>
                    <input type="text" class="form-control" name="txtnombres" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Apellidos*</label>
                    <input type="text" class="form-control" name="txtapellidos" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Cédula*</label>
                    <input type="text" class="form-control" name="txtcedula" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Cargo*</label>
                    <select class="form-control" name="txtcargo" required>
                        <?php 
                        $cargos = $conexion->query("SELECT * FROM id_cargo_clap");
                        while ($cargo = $cargos->fetch_object()) {
                            echo "<option value='$cargo->id'>$cargo->nombre_cargo</option>";
                        }
                        ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Calle*</label>
                    <select class="form-control" name="txtcalle" required>
                        <?php 
                        $calles = $conexion->query("SELECT * FROM id_calle");
                        while ($calle = $calles->fetch_object()) {
                            echo "<option value='$calle->id'>$calle->nombre_calle</option>";
                        }
                        ?>
                    </select>
                </div>
                
                <div class="form-group text-right">
                    <a href="estructura_clap.php" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" name="btnregistrar" class="btn-submit">Registrar</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- fin del contenido principal -->

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>