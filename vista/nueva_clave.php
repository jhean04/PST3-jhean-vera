<?php
session_start();
if(empty($_SESSION['usuario_valido'])) {
    header("Location: ../vista/recuperarClave.php");
    exit();
}
$usuario = $_SESSION['usuario_valido'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="../vista/login/css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="../vista/login/css/style.css">
    <link href="https://fonts.googleapis.com/css?family=Poppins:600&display=swap" rel="stylesheet">
    <title>Nueva Contraseña</title><link rel="icon" type="image/png" sizes="96x96" href="../public/img-inicio/ccc.png">
    <style>
        .error-message {
            color: #dc3545;
            font-size: 14px;
            margin-top: 5px;
            text-align: center;
        }
        .alert-danger {
            margin-bottom: 20px;
        }
        .password-requirements {
            background-color: #f8f9fa;
            border-left: 4px solid #0b96d6;
            padding: 10px;
            margin: 15px 0;
            font-size: 0.9em;
            border-radius: 4px;
        }
        .password-requirements ul {
            margin: 5px 0;
            padding-left: 20px;
        }
        .password-requirements li {
            margin-bottom: 3px;
        }
        .requirement-met {
            color: #28a745;
        }
        .requirement-not-met {
            color: #dc3545;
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
        .strength-weak {
            background-color: #dc3545;
        }
        .strength-medium {
            background-color: #fd7e14;
        }
        .strength-strong {
            background-color: #28a745;
        }
    </style>
</head>
<body><br><br>
    <div class="container">
        <div class="img">
            <img src="">
        </div>
        <div class="login-content">
            <form method="POST" action="../controlador/controlador_actualizar_clave.php" id="passwordForm" onsubmit="return validarPassword()">
                <img src="../vista/login/img/cc.png">
                <h3 class="title">NUEVA CONTRASEÑA</h3>
                
                <?php if(isset($_SESSION['error_clave'])): ?>
                    <div class="alert alert-danger"><?= $_SESSION['error_clave'] ?></div>
                    <?php unset($_SESSION['error_clave']); ?>
                <?php endif; ?>
                
                <div class="input-div pass">
                    <div class="i">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="div">
                        <h5>Nueva Contraseña</h5>
                        <input type="password" id="nueva_clave" class="input" name="nueva_clave" required 
                               oninput="validarFortalezaPassword(this.value)">
                    </div>
                </div>
                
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
                
                <?php if(isset($_SESSION['error_longitud'])): ?>
                    <div class="error-message"><?= $_SESSION['error_longitud'] ?></div>
                    <?php unset($_SESSION['error_longitud']); ?>
                <?php endif; ?>
                
                <div class="input-div pass">
                    <div class="i">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="div">
                        <h5>Confirmar Contraseña</h5>
                        <input type="password" id="confirmar_clave" class="input" name="confirmar_clave" required 
                               oninput="verificarCoincidencia()">
                    </div>
                </div>
                <div id="coincidenciaMessage" class="error-message" style="display: none;">
                    Las contraseñas no coinciden
                </div>
                
                <?php if(isset($_SESSION['error_coincidencia'])): ?>
                    <div class="error-message"><?= $_SESSION['error_coincidencia'] ?></div>
                    <?php unset($_SESSION['error_coincidencia']); ?>
                <?php endif; ?>
                
                <div class="view">
                    <div class="fas fa-eye verPassword" onclick="vista()" id="verPassword"></div>
                </div>
                
                <input type="hidden" name="usuario" value="<?= htmlspecialchars($usuario) ?>">
                
                <input name="btncambioclave" class="btn" type="submit" value="CAMBIAR CONTRASEÑA">
            </form>
        </div>
    </div>
    
    <script src="../vista/login/js/fontawesome.js"></script>
    <script>
    function vista() {
        var tipo1 = document.getElementById("nueva_clave");
        var tipo2 = document.getElementById("confirmar_clave");
        if(tipo1.type == "password" && tipo2.type == "password") {
            tipo1.type = "text";
            tipo2.type = "text";
            document.getElementById("verPassword").classList.remove("fa-eye");
            document.getElementById("verPassword").classList.add("fa-eye-slash");
        } else {
            tipo1.type = "password";
            tipo2.type = "password";
            document.getElementById("verPassword").classList.remove("fa-eye-slash");
            document.getElementById("verPassword").classList.add("fa-eye");
        }
    }
    
    function validarFortalezaPassword(password) {
        // Validar requisitos
        const hasLength = password.length >= 8;
        const hasUpper = /[A-Z]/.test(password);
        const hasLower = /[a-z]/.test(password);
        const hasNumber = /[0-9]/.test(password);
        const hasSpecial = /[\W_]/.test(password);
        
        // Actualizar visualización de requisitos
        document.getElementById('req-length').className = hasLength ? 'requirement-met' : 'requirement-not-met';
        document.getElementById('req-upper').className = hasUpper ? 'requirement-met' : 'requirement-not-met';
        document.getElementById('req-lower').className = hasLower ? 'requirement-met' : 'requirement-not-met';
        document.getElementById('req-number').className = hasNumber ? 'requirement-met' : 'requirement-not-met';
        document.getElementById('req-special').className = hasSpecial ? 'requirement-met' : 'requirement-not-met';
        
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
            strengthBar.className = 'password-strength-bar strength-weak';
        } else if (strength < 80) {
            strengthBar.className = 'password-strength-bar strength-medium';
        } else {
            strengthBar.className = 'password-strength-bar strength-strong';
        }
    }
    
    function verificarCoincidencia() {
        const password = document.getElementById('nueva_clave').value;
        const confirmPassword = document.getElementById('confirmar_clave').value;
        const message = document.getElementById('coincidenciaMessage');
        
        if (password !== confirmPassword && confirmPassword.length > 0) {
            message.style.display = 'block';
        } else {
            message.style.display = 'none';
        }
    }
    
    function validarPassword() {
        const password = document.getElementById('nueva_clave').value;
        const confirmPassword = document.getElementById('confirmar_clave').value;
        
        // Verificar que las contraseñas coincidan
        if (password !== confirmPassword) {
            alert('Las contraseñas no coinciden');
            return false;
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
    
    // Activar el efecto de los inputs
    document.addEventListener('DOMContentLoaded', function() {
        const inputs = document.querySelectorAll('.input');
        
        function focusFunc() {
            let parent = this.parentNode.parentNode;
            parent.classList.add('focus');
        }
        
        function blurFunc() {
            let parent = this.parentNode.parentNode;
            if(this.value == "") {
                parent.classList.remove('focus');
            }
        }
        
        inputs.forEach(input => {
            input.addEventListener('focus', focusFunc);
            input.addEventListener('blur', blurFunc);
            
            // Activar estado si ya tiene valor
            if(input.value != "") {
                input.parentNode.parentNode.classList.add('focus');
            }
            
            // Activar con eventos de teclado
            input.addEventListener('input', function() {
                if(this.value != "") {
                    this.parentNode.parentNode.classList.add('focus');
                } else {
                    this.parentNode.parentNode.classList.remove('focus');
                }
            });
        });
    });
    </script>
</body>
</html>