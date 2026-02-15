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
  ul li:nth-child() .activo{
    background: rgb(11, 150, 214) !important;
  }

  .profile-section {
    background: white;
    padding: 20px;
    border-radius: 5px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    margin-bottom: 20px;
  }

  .form-group {
    margin-bottom: 15px;
  }

  .form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
  }

  .form-control {
    width: 100%;
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 4px;
  }

  .btn-submit {
    padding: 8px 15px;
    background: #0b96d6;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
  }

  .btn-submit:hover {
    background: #0a7bb8;
  }

  .btn-secondary {
    padding: 8px 15px;
    background: #6c757d;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
  }

  .btn-secondary:hover {
    background: #5a6268;
  }

  .alert {
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 4px;
  }

  .alert-success {
    background: #d4edda;
    color: #155724;
  }

  .alert-danger {
    background: #f8d7da;
    color: #721c24;
  }
  
  .password-requirements {
    background-color: #f8f9fa;
    border-left: 4px solid #0b96d6;
    padding: 10px;
    margin-bottom: 15px;
    font-size: 0.9em;
  }
  
  .password-requirements ul {
    margin: 5px 0;
    padding-left: 20px;
  }
  
  .password-strength {
    margin-top: 5px;
    height: 5px;
    background: #eee;
    border-radius: 3px;
    overflow: hidden;
  }
  
  .password-strength-bar {
    height: 100%;
    width: 0%;
    background: transparent;
    transition: width 0.3s, background 0.3s;
  }
  
  .form-container {
    max-width: 500px;
    margin: 0 auto;
    background: white;
    padding: 20px;
    border-radius: 5px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
  }
  
  .text-secondary {
    color: #6c757d;
  }
  
  .text-center {
    text-align: center;
  }
  
  .text-right {
    text-align: right;
  }
  
  .mb-4 {
    margin-bottom: 1.5rem;
  }
</style>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">
    <div class="container">
        <h4 class="text-center text-secondary mb-4">REGISTRO DE USUARIO BÁSICO</h4>

        <?php
        include "../controlador/controlador_registrar_usuario.php";
        ?>

        <div class="form-container">
            <form action="#" method="POST" id="registroForm" onsubmit="return validarFormulario()">
                <div class="form-group">
                    <label class="form-label">Usuario</label>
                    <input type="text" class="form-control" name="txtusuario" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Contraseña</label>
                    <input type="password" class="form-control" name="txtpassword" id="txtpassword" required 
                           oninput="validarFortalezaPassword(this.value)">
                    <div class="password-strength">
                        <div class="password-strength-bar" id="passwordStrengthBar"></div>
                    </div>
                    <div class="password-requirements">
                        <strong>Requisitos de contraseña:</strong>
                        <ul>
                            <li id="req-length">Mínimo 8 caracteres</li>
                            <li id="req-upper">Al menos una letra mayúscula</li>
                            <li id="req-lower">Al menos una letra minúscula</li>
                            <li id="req-number">Al menos un número</li>
                            <li id="req-special">Al menos un carácter especial (ej. !@#$%^&*)</li>
                        </ul>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Confirmar Contraseña</label>
                    <input type="password" class="form-control" name="txtconfirmpassword" id="txtconfirmpassword" required>
                    <small id="passwordMatchMessage" style="color: red; display: none;">Las contraseñas no coinciden</small>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Rol</label>
                    <select class="form-control" name="txtrol" required>
                        <option value="1">Administrador</option>
                        <option value="2" selected>Usuario</option>
                    </select>
                </div>
                
                <div class="form-group text-right">
                    <a href="usuario.php" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" name="btnregistrar" class="btn-submit">Registrar</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- fin del contenido principal -->

<script>
function validarFortalezaPassword(password) {
    // Validar requisitos
    const hasLength = password.length >= 8;
    const hasUpper = /[A-Z]/.test(password);
    const hasLower = /[a-z]/.test(password);
    const hasNumber = /[0-9]/.test(password);
    const hasSpecial = /[\W_]/.test(password);
    
    // Actualizar visualización de requisitos
    document.getElementById('req-length').style.color = hasLength ? 'green' : 'red';
    document.getElementById('req-upper').style.color = hasUpper ? 'green' : 'red';
    document.getElementById('req-lower').style.color = hasLower ? 'green' : 'red';
    document.getElementById('req-number').style.color = hasNumber ? 'green' : 'red';
    document.getElementById('req-special').style.color = hasSpecial ? 'green' : 'red';
    
    // Calcular fortaleza (0-100)
    let strength = 0;
    if (hasLength) strength += 20;
    if (hasUpper) strength += 20;
    if (hasLower) strength += 20;
    if (hasNumber) strength += 20;
    if (hasSpecial) strength += 20;
    
    // Actualizar barra de fortaleza
    const strengthBar = document.getElementById('passwordStrengthBar');
    strengthBar.style.width = strength + '%';
    
    // Cambiar color según fortaleza
    if (strength < 40) {
        strengthBar.style.backgroundColor = '#ff4d4d'; // Rojo
    } else if (strength < 80) {
        strengthBar.style.backgroundColor = '#ffcc00'; // Amarillo
    } else {
        strengthBar.style.backgroundColor = '#00cc66'; // Verde
    }
}

function validarFormulario() {
    const password = document.getElementById('txtpassword').value;
    const confirmPassword = document.getElementById('txtconfirmpassword').value;
    const matchMessage = document.getElementById('passwordMatchMessage');
    
    // Verificar que las contraseñas coincidan
    if (password !== confirmPassword) {
        matchMessage.style.display = 'block';
        return false;
    } else {
        matchMessage.style.display = 'none';
    }
    
    // Validar fortaleza de contraseña
    const hasLength = password.length >= 8;
    const hasUpper = /[A-Z]/.test(password);
    const hasLower = /[a-z]/.test(password);
    const hasNumber = /[0-9]/.test(password);
    const hasSpecial = /[\W_]/.test(password);
    
    if (!hasLength || !hasUpper || !hasLower || !hasNumber || !hasSpecial) {
        alert('La contraseña no cumple con todos los requisitos de seguridad');
        return false;
    }
    
    return true;
}
</script>

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>