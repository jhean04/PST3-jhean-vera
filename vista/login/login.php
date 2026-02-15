<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link href="https://fonts.googleapis.com/css?family=Poppins:600&display=swap" rel="stylesheet">
    <!-- <link rel="stylesheet" href="css/all.min.css"> -->
    <!-- <link rel="stylesheet" href="css/fontawesome.min.css"> -->
    <link href="https://tresplazas.com/web/img/big_punto_de_venta.png" rel="shortcut icon">
    <title>Inicio de sesión</title>
    <link rel="icon" type="image/png" sizes="96x96" href="../../public/img-inicio/ccc.png">
    <style>
        .manual-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            background-color: #4a6baf;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            transition: background-color 0.3s;
        }
        .manual-btn:hover {
            background-color: #3a5693;
            color: white;
        }
        .manual-btn i {
            margin-right: 5px;
        }
    </style>
</head>

<body><br> <br>
    <!-- Botón de descarga del manual -->
    <a href="manual_usuario.pdf" class="manual-btn" download="Manual_Usuario_Consejo_Comunal_San_Dieguito.pdf">
        <i class="fas fa-download"></i> Manual de Usuario
    </a>

    <img class="wave" src="">
    <div class="container">
        <div class="img">
            <img src="">
        </div>
        <div class="login-content">
            <form method="POST" action="">
                <img src="img/cc.png">
                <h3 class="title">CONSEJO COMUNAL <br> SAN DIEGUITO</h3>
                <?php
                include "../../modelo/conexion.php";
                include "../../controlador/login.php";
                ?>               
                <div class="input-div one">
                    <div class="i">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="div">
                        <h5>Usuario</h5>
                        <input id="usuario" type="text"
                            class="input" name="usuario"
                            title="ingrese su nombre de usuario" autocomplete="usuario" value="">


                    </div>
                </div>
                <div class="input-div pass">
                    <div class="i">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="div">
                        <h5>Contraseña</h5>
                        <input type="password" id="input" class="input"
                            name="password" title="ingrese su clave para ingresar" autocomplete="current-password">
                    </div>
                </div>
                <div class="view">
                    <div class="fas fa-eye verPassword" onclick="vista()" id="verPassword"></div>
                </div>


                <div class="text-center">
                    <a class="font-italic isai5" href="../recuperarClave.php">Olvidé mi contraseña</a>
                </div>
                <!-- <div class="text-center">
                    <a class="font-italic isai5" href="../../index.php">Ir a la pagina de Inicio</a>
                </div> -->
                <input name="btningresar" class="btn" title="click para ingresar" type="submit"
                    value="INICIAR SESION">
            </form>
        </div>
    </div>
    <script src="js/fontawesome.js"></script>
    <script src="js/main.js"></script>
    <script src="js/main2.js"></script>
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.js"></script>
    <script src="js/bootstrap.bundle.js"></script>

</body>

</html>