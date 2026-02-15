<?php
  session_start();
  if (empty($_SESSION['id'])) {
      header('location:login/login.php');
   }

require '../modelo/conexion.php';

// Consultas para obtener los conteos
$sql_censos = $conexion->query("SELECT COUNT(*) as total FROM personas");
$censos = $sql_censos->fetch_object()->total;

$sql_familias = $conexion->query("SELECT COUNT(*) as total FROM familias");
$familias = $sql_familias->fetch_object()->total;

// Cambiamos esta consulta para obtener jefes de familia en lugar de cilindros
$sql_jefes_familia = $conexion->query("SELECT COUNT(DISTINCT id_jefe_familia) as total FROM familias");
$jefes_familia = $sql_jefes_familia->fetch_object()->total;

$sql_cc = $conexion->query("SELECT COUNT(*) as total FROM estructura_cc");
$cc = $sql_cc->fetch_object()->total;

$sql_clap = $conexion->query("SELECT COUNT(*) as total FROM estructura_clap");
$clap = $sql_clap->fetch_object()->total;

?>

<style>
  ul li:nth-child(1) .activo{
    background: rgb(11, 150, 214) !important;
  }
  
  /* Estilos para las tarjetas */
  .card-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 20px;
    padding: 20px;
  }
  
  .card {
    background: white;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    padding: 20px;
    transition: transform 0.3s, box-shadow 0.3s;
    cursor: pointer;
    text-decoration: none;
    color: inherit;
    display: block;
  }
  
  .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
  }
  
  .card-header {
    display: flex;
    align-items: center;
    margin-bottom: 15px;
  }
  
  .card-icon {
    width: 40px;
    height: 40px;
    margin-right: 15px;
  }
  
  .card-title {
    font-size: 1.1rem;
    font-weight: 600;
    margin: 0;
    color: #333;
  }
  
  .card-count {
    font-size: 2rem;
    font-weight: 700;
    color: rgb(11, 150, 214);
    margin: 10px 0;
  }
  
  .card-footer {
    font-size: 0.9rem;
    color: #666;
    display: flex;
    align-items: center;
  }
  
  .card-footer i {
    margin-left: auto;
    color: rgb(11, 150, 214);
  }
  
  @media (max-width: 768px) {
    .card-container {
      grid-template-columns: 1fr;
    }
  }
</style>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content"><br><br>
    <h1 style="padding: 20px 20px 0;">Panel Principal</h1>
    
    <div class="card-container">
        <!-- Tarjeta de Censos -->
        <a href="censos.php" class="card">
            <div class="card-header">
                <img src="../public/img-inicio/censos.png" class="card-icon" alt="Censos">
                <h3 class="card-title">Censos</h3>
            </div>
            <div class="card-count"><?= $censos ?></div>
            <div class="card-footer">
                Ver todos los registros <i class="fas fa-arrow-right"></i>
            </div>
        </a>
        
        <!-- Tarjeta de Familias -->
        <a href="familias.php" class="card">
            <div class="card-header">
                <img src="../public/img-inicio/familia.png" class="card-icon" alt="Familias">
                <h3 class="card-title">Familias</h3>
            </div>
            <div class="card-count"><?= $familias ?></div>
            <div class="card-footer">
                Ver núcleos familiares <i class="fas fa-arrow-right"></i>
            </div>
        </a>
        
        <!-- Tarjeta de Jornada Gas (ahora muestra jefes de familia) -->
        <a href="jornada-gas.php" class="card">
            <div class="card-header">
                <img src="../public/img-inicio/gas.png" class="card-icon" alt="Jornada Gas">
                <h3 class="card-title">Jornada de Gas</h3>
            </div>
            <div class="card-count"><?= $jefes_familia ?></div>
            <div class="card-footer">
                Ver asignaciones de gas <i class="fas fa-arrow-right"></i>
            </div>
        </a>
        
        <!-- Tarjeta de Estructura CC -->
        <a href="estructura_cc.php" class="card">
            <div class="card-header">
                <img src="../public/img-inicio/estructura.png" class="card-icon" alt="Consejo Comunal">
                <h3 class="card-title">Consejo Comunal</h3>
            </div>
            <div class="card-count"><?= $cc ?></div>
            <div class="card-footer">
                Ver estructura <i class="fas fa-arrow-right"></i>
            </div>
        </a>
        
        <!-- Tarjeta de Estructura CLAP -->
        <a href="estructura_clap.php" class="card">
            <div class="card-header">
                <img src="../public/img-inicio/estructura.png" class="card-icon" alt="CLAP">
                <h3 class="card-title">Estructura CLAP</h3>
            </div>
            <div class="card-count"><?= $clap ?></div>
            <div class="card-footer">
                Ver estructura <i class="fas fa-arrow-right"></i>
            </div>
        </a>
    </div>
</div>

<!-- fin del contenido principal -->

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>