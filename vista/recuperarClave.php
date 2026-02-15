<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="../vista/login/css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="../vista/login/css/style.css">
    <link href="https://fonts.googleapis.com/css?family=Poppins:600&display=swap" rel="stylesheet">
    <title>Recuperar Contraseña</title><link rel="icon" type="image/png" sizes="96x96" href="../public/img-inicio/ccc.png">
    <style>
        .alert-danger {
            margin: 20px auto;
            max-width: 400px;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
        }
        .login-content {
            padding: 20px;
        }
    </style>
</head>
<body><br><br>
    <div class="container">
        <div class="img">
            <img src="">
        </div>
        <div class="login-content">
            <form method="POST" action="../controlador/controlador_verificar_usuario.php">
                <img src="../vista/login/img/cc.png">
                <h3 class="title">RECUPERAR CONTRASEÑA</h3>
                
                <?php 
                session_start();
                if(isset($_SESSION['error_usuario'])): ?>
                    <div class="alert alert-danger">
                        <?= $_SESSION['error_usuario'] ?>
                        <?php unset($_SESSION['error_usuario']); ?>
                    </div>
                <?php endif; ?>
                
                <div class="input-div one">
                    <div class="i">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="div">
                        <h5>Usuario</h5>
                        <input type="text" class="input" name="usuario" required 
                               value="<?= isset($_POST['usuario']) ? htmlspecialchars($_POST['usuario']) : '' ?>">
                    </div>
                </div>
                
                <div class="text-center">
                    <a class="font-italic isai5" href="../vista/login/login.php">Volver al Login</a>
                </div>
                
                <input name="btnverificar" class="btn" type="submit" value="VERIFICAR USUARIO">
            </form>
        </div>
    </div>
    
    <script src="../vista/login/js/fontawesome.js"></script>
    <script src="../vista/login/js/main.js"></script>
</body>
</html>