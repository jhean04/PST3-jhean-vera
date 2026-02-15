<?php
session_start();
include '../modelo/conexion.php';
include "../controlador/controlador_completar_registro.php";
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">
    <div class="container">
        <h4 class="text-center text-secondary mb-4">COMPLETAR REGISTRO</h4>

        <div class="form-container">
            <form action="#" method="POST" class="form-grid">
                <input type="hidden" name="txtid" value="<?= $_SESSION['id'] ?>">
                
                <!-- Datos personales -->
                <div class="form-group">
                    <label class="form-label">Nombre*</label>
                    <input type="text" class="form-control" name="txtnombre" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Apellido*</label>
                    <input type="text" class="form-control" name="txtapellido" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Correo Electrónico*</label>
                    <input type="email" class="form-control" name="txtemail" required>
                </div>
                
                <!-- Preguntas de seguridad -->
                <div class="form-group">
                    <label class="form-label">Pregunta de seguridad 1*</label>
                    <input type="text" class="form-control" name="txtpregunta1" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Respuesta 1*</label>
                    <input type="text" class="form-control" name="txtrespuesta1" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Pregunta de seguridad 2*</label>
                    <input type="text" class="form-control" name="txtpregunta2" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Respuesta 2*</label>
                    <input type="text" class="form-control" name="txtrespuesta2" required>
                </div>
                
                <div class="form-group text-right">
                    <button type="submit" name="btncompletar" class="btn-submit">Completar Registro</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- fin del contenido principal -->

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>