<?php
session_start();
if (empty($_SESSION['id'])) {
    header('location:login/login.php');
}
?>

<style>
  ul li:nth-child(5) .activo{
    background: rgb(11, 150, 214) !important;
  }
  
  .button-link {
    display: inline-flex;
    align-items: center;
    margin: 10px;
    padding: 12px 25px;
    font-size: 1.2em;
    color: white;
    background-color: #007bff;
    border: none;
    border-radius: 5px;
    text-align: center;
    text-decoration: none;
    transition: background-color 0.3s ease;
  }

  .button-link:hover {
    background-color: #0056b3;
  }
  
  .button-link img {
    width: 30px;
    height: 30px;
    margin-right: 10px;
    object-fit: contain;
  }
</style>
  
  <!-- primero se carga el topbar -->
  <?php require('./layout/topbar.php'); ?>
  <!-- luego se carga el sidebar -->
  <?php require('./layout/sidebar.php'); ?>

  <!-- inicio del contenido principal -->
  <div class="page-content">
      <div class="container">
          <h4 class="text-center text-secondary mb-4">ESTRUCTURAS</h4>       
          <div class="page-content">
            <!-- Enlaces con imágenes -->
            <a href="estructura_cc.php" class="button-link">
              <img src="../public/img-inicio/ccc.png" alt="Consejo Comunal"> Estructura Consejo Comunal
            </a>
            <a href="estructura_clap.php" class="button-link">
              <img src="../public/img-inicio/clap.png" alt="CLAP"> Estructura CLAP
            </a>
          </div>
      </div>
  </div>
  <!-- fin del contenido principal -->

  <!-- por ultimo se carga el footer -->
  <?php require('./layout/footer.php'); ?>
</body>
</html>