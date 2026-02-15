<?php
session_start();
if(empty($_SESSION['usuario_recuperacion'])) {
    header("Location: ../vista/recuperarClave.php");
    exit();
}

include "../modelo/conexion.php";
$usuario = $_SESSION['usuario_recuperacion'];
$id_usuario = $_SESSION['id_recuperacion'];

// Obtener preguntas de seguridad
$sql_preguntas = $conexion->prepare("SELECT * FROM preguntas_seguridad WHERE id_usuario = ?");
$sql_preguntas->bind_param('i', $id_usuario);
$sql_preguntas->execute();
$preguntas = $sql_preguntas->get_result();
$preguntas_data = $preguntas->fetch_object();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="../vista/login/css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="../vista/login/css/style.css">
    <link href="https://fonts.googleapis.com/css?family=Poppins:600&display=swap" rel="stylesheet">
    <title>Preguntas de Seguridad</title><link rel="icon" type="image/png" sizes="96x96" href="../public/img-inicio/ccc.png">
    <style>
        .input-div > div {
            position: relative;
            height: 45px;
        }
        .input-div > div > input {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            border: none;
            outline: none;
            background: none;
            padding: 0.5rem 0.7rem;
            font-size: 1.2rem;
            z-index: 2;
        }
        .alert-danger {
            margin: 20px auto;
            max-width: 400px;
            padding: 15px;
            border-radius: 5px;
        }
        .error-message {
            color: #dc3545;
            font-size: 14px;
            margin-top: 5px;
            text-align: center;
        }
    </style>
</head>
<body><br><br>
    <div class="container">
        <div class="img">
            <img src="">
        </div>
        <div class="login-content">
            <?php if(isset($_SESSION['error_preguntas'])): ?>
                <div class="alert alert-danger text-center">
                    <?= $_SESSION['error_preguntas'] ?>
                    <?php unset($_SESSION['error_preguntas']); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="../controlador/controlador_validar_preguntas.php">
                <img src="../vista/login/img/cc.png">
                <h3 class="title">PREGUNTAS DE SEGURIDAD</h3>
                <p class="text-center">Por favor responda sus preguntas de seguridad</p>
              
                <!-- Pregunta 1 -->
                <div class="input-div one">
                    <div class="i">
                        <i class="fas fa-question"></i>
                    </div>
                    <div class="div">
                        <h5><?= htmlspecialchars($preguntas_data->pregunta1) ?></h5>
                        <input type="text" class="input" name="respuesta1" required 
                               value="<?= isset($_POST['respuesta1']) ? htmlspecialchars($_POST['respuesta1']) : '' ?>">
                    </div>
                </div>
                <?php if(isset($_SESSION['error_pregunta1'])): ?>
                    <div class="error-message"><?= $_SESSION['error_pregunta1'] ?></div>
                    <?php unset($_SESSION['error_pregunta1']); ?>
                <?php endif; ?>
                
                <!-- Pregunta 2 -->
                <div class="input-div one">
                    <div class="i">
                        <i class="fas fa-question"></i>
                    </div>
                    <div class="div">
                        <h5><?= htmlspecialchars($preguntas_data->pregunta2) ?></h5>
                        <input type="text" class="input" name="respuesta2" required
                               value="<?= isset($_POST['respuesta2']) ? htmlspecialchars($_POST['respuesta2']) : '' ?>">
                    </div>
                </div>
                <?php if(isset($_SESSION['error_pregunta2'])): ?>
                    <div class="error-message"><?= $_SESSION['error_pregunta2'] ?></div>
                    <?php unset($_SESSION['error_pregunta2']); ?>
                <?php endif; ?>
                
                <input type="hidden" name="usuario" value="<?= htmlspecialchars($usuario) ?>">
                
                <input name="btnverificarrespuestas" class="btn" type="submit" value="VERIFICAR RESPUESTAS">
            </form>
        </div>
    </div>

    <script src="../vista/login/js/fontawesome.js"></script>
    <script src="../vista/login/js/main.js"></script>
    
    <script>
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
            
            if(input.value != "") {
                input.parentNode.parentNode.classList.add('focus');
            }
        });
    });
    </script>
</body>
</html>