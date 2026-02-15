<?php
// Control de sesión seguro
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once $_SERVER['DOCUMENT_ROOT'] . '/app/modelo/conexion.php';


// Función para verificar datos completos
function verificarDatosCompletos($conexion, $id_usuario) {
    // Verificar datos personales
    $sql_datos = $conexion->prepare("SELECT COUNT(*) as total FROM datos_personales WHERE id_usuario = ?");
    $sql_datos->bind_param("i", $id_usuario);
    $sql_datos->execute();
    $datos_personales = $sql_datos->get_result()->fetch_object()->total > 0;

    // Verificar preguntas de seguridad
    $sql_preguntas = $conexion->prepare("SELECT COUNT(*) as total FROM preguntas_seguridad WHERE id_usuario = ?");
    $sql_preguntas->bind_param("i", $id_usuario);
    $sql_preguntas->execute();
    $preguntas_seguridad = $sql_preguntas->get_result()->fetch_object()->total > 0;

    return $datos_personales && $preguntas_seguridad;
}

// Redirección si no está logueado
if (empty($_SESSION['id'])) {
    header('Location: ../vista/login/login.php');
    exit();
}

// Verificación de datos completos (excepto en completar_registro.php)
$pagina_actual = basename($_SERVER['PHP_SELF']);
if ($pagina_actual !== 'completar_registro.php' && !verificarDatosCompletos($conexion, $_SESSION['id'])) {
    $_SESSION['requiere_datos'] = true;
    header('Location:../vista/completar_registro.php');
    exit();
}
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1, user-scalable=no" name="viewport">
    <meta content="ie=edge" http-equiv="x-ua-compatible">
    <title>Consejo Comunal San Dieguto</title>
    <link rel="icon" type="image/png" sizes="96x96" href="../public/img-inicio/ccc.png">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.0/font/bootstrap-icons.css">
    <link href="../public/app/publico/css/lib/font-awesome/font-awesome.min.css" rel="stylesheet">
    <link href="../public/bootstrap5/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-BmbxuPwQa2lc/FVzBcNJ7UAyJxM6wuqIj61tLrc4wSX0szH/Ev+nYRRuWlolflfl" crossorigin="anonymous">
    <link rel="stylesheet" href="../public/app/publico/css/lib/lobipanel/lobipanel.min.css">
    <link rel="stylesheet" href="../public/app/publico/css/separate/vendor/lobipanel.min.css">
    <link rel="stylesheet" href="../public/app/publico/css/lib/jqueryui/jquery-ui.min.css">
    <link rel="stylesheet" href="../public/app/publico/css/separate/pages/widgets.min.css">
    <link rel="stylesheet" href="../public/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../public/fontawesome/css/fontawesome.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://kit.fontawesome.com/c9bf8519ff.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="../public/app/publico/css/lib/datatables-net/datatables.min.css">
    <link rel="stylesheet" href="../public/app/publico/css/separate/vendor/datatables-net.min.css">
    <link href="../public/app/publico/css/lib/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link href="../public/app/publico/css/main.css" rel="stylesheet">
    <link href="../public/app/publico/css/mis_estilos/estilos.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="../public/app/publico/css/lib/jquery-flex-label/jquery.flex.label.css">
    <link href="../public/principal/css/estilos.css" rel="stylesheet">
    <link href="../public/pnotify/css/pnotify.css" rel="stylesheet" />
    <link href="../public/pnotify/css/pnotify.buttons.css" rel="stylesheet" />
    <link href="../public/pnotify/css/custom.min.css" rel="stylesheet" />
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <script src="../public/pnotify/js/jquery.min.js"></script>
    <script src="../public/pnotify/js/pnotify.js"></script>
    <script src="../public/pnotify/js/pnotify.buttons.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js" defer></script>
    <script src="../public/chart/chart.js"></script>

    <style>
        .marca {
            width: 100%;
            background: rgb(13, 39, 48);
            position: fixed;
            bottom: 0;
            z-index: 999;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 10px;
        }

        .marca__parrafo {
            margin: 0 !important;
            color: white;
        }

        .marca__texto {
            color: rgb(0, 162, 255);
            text-decoration: underline;
        }

        .marca__parrafo span {
            color: red;
        }

        .page-content {
            margin-top: 70px;
        }

        .app-banner {
            width: 100%;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
        }

        .app-banner img {
            width: 100%;
            height: auto;
        }

        .site-header {
            margin-top: 50px; /* Ajusta este valor según la altura del banner */
        }

        @media screen and (max-width:1056px) {
            .page-content {
                padding: 15px !important;
            }
        }
    </style>
</head>

<?php if (isset($_SESSION['requiere_datos']) && $pagina_actual === 'completar_registro.php'): ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            title: 'Datos Requeridos',
            text: 'Debes completar tus datos personales y preguntas de seguridad para continuar',
            icon: 'warning',
            confirmButtonText: 'Entendido',
            allowOutsideClick: false,
            allowEscapeKey: false
        });
    });
    </script>
    <?php unset($_SESSION['requiere_datos']); ?>
    <?php endif; ?>

<body class="with-side-menu">
    <div class="app-banner">
        <img src="../public/img-inicio/cc.png" alt="cintillo">
    </div>

    <div id="app">
        <header class="site-header">
            <div class="container-fluid" style="padding-left: 40px;">
                <a href="#" class="site-logo">

                </a>

                <button id="show-hide-sidebar-toggle" class="show-hide-sidebar">
                    <span>toggle menu</span>
                </button>

                <button class="hamburger hamburger--htla">
                    <span>toggle menu</span>
                </button>
                <div class="site-header-content">

                    <div class="site-header-content-in">
                        <div class="site-header-shown">

                        <div class="dropdown dropdown-notification">
                            <h6 class="text-light mt-2">
                                <?php if(isset($_SESSION['rol_nombre'])): ?>
                                    <?php if($_SESSION['rol_nombre'] == 'administrador'): ?>
                                        <i class="fas fa-user-shield"></i> Administrador
                                    <?php elseif($_SESSION['rol_nombre'] == 'usuario'): ?>
                                        <i class="fas fa-user"></i> Usuario
                                    <?php else: ?>
                                        <i class="fas fa-user-tie"></i> <?= ucfirst($_SESSION['rol_nombre']) ?>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <i class="fas fa-user"></i> Invitado
                                <?php endif; ?>
                            </h6>
                        </div>

                            <div class="dropdown user-menu">
                                <button class="dropdown-toggle" id="dd-user-menu" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <img src="../public/app/publico/img/user.svg" alt="">
                                </button>
                                <div class="dropdown-menu dropdown-menu-right pt-0" aria-labelledby="dd-user-menu">
    <h5 class="p-2 text-center bg-primary"><?= $_SESSION["nombre"]." ". $_SESSION["apellido"]?></h5>
    <a class="dropdown-item" href="perfil.php"><span class="font-icon glyphicon glyphicon-user"></span>Perfil</a>
    <div class="dropdown-divider"></div>
    <a class="dropdown-item" href="../controlador/controlador_cerrar_sesion.php">
        <span class="font-icon glyphicon glyphicon-log-out"></span>salir
    </a>
</div>

                            </div>
                        </div>
                        <!--.site-header-shown-->

                        <div class="mobile-menu-right-overlay"></div>
                        <div class="site-header-collapsed">

                        </div>
                        <!--.site-header-collapsed-->
                    </div>
                    <!--site-header-content-in-->
                </div>
                <!--.site-header-content-->
            </div>
            <!--.container-fluid-->
        </header>

        <div class="mobile-menu-left-overlay">
        </div>
    </div>
</body>

</html>