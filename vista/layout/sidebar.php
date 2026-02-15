<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['id'])) {
    header('location:login/login.php');
    exit;
}
?>
<nav class="side-menu" aria-label="Main navigation">
    <ul class="side-menu-list p-0">
        <li class="menu-item"><br><br><br>
            <a href="inicio.php" class="activo menu-link">
                <img src="../public/img-inicio/inicio.png" class="menu-icon" alt="Inicio icon">
                <span class="menu-text">Inicio</span>
            </a>
        </li>
        
        
        <li class="menu-item">
            <a href="censos.php" class="activo menu-link">
                <img src="../public/img-inicio/censos.png" class="menu-icon" alt="Censos icon">
                <span class="menu-text">censos</span>
            </a>
        </li>

        <li class="menu-item">
            <a href="familias.php" class="activo menu-link">
                <img src="../public/img-inicio/familia.png" class="menu-icon" alt="Jornadas icon">
                <span class="menu-text">Familias de la comuna</span>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="jornada-gas.php" class="activo menu-link">
                <img src="../public/img-inicio/gas.png" class="menu-icon" alt="Estructuras icon">
                <span class="menu-text">Jornada de Gas</span>
            </a>
        </li>
        
        <li class="menu-item has-submenu">
            <div class="menu-link-container">
                <a href="#" class="activo menu-link main-link">
                    <img src="../public/img-inicio/estructura.png" class="menu-icon" alt="Estructuras">
                    <span class="menu-text">Estructuras</span>
                    <button class="submenu-toggle" aria-expanded="false">
                        <span class="submenu-arrow">▼</span>
                    </button>
                </a>
            </div>
            <ul class="submenu">
                <li class="submenu-item">
                    <a href="estructura_cc.php" class="submenu-link">
                        <span class="submenu-text">Consejo Comunal</span>
                    </a>
                </li>
                <li class="submenu-item">
                    <a href="estructura_clap.php" class="submenu-link">
                        <span class="submenu-text">CLAP</span>
                    </a>
                </li>
            </ul>
        </li>
        
        
        <?php if ($_SESSION["rol"] == 1) : ?>
        <li class="menu-item">
            <a href="usuario.php" class="activo menu-link">
                <img src="../public/img-inicio/user.png" class="menu-icon" alt="Usuarios icon">
                <span class="menu-text">Usuarios</span>
            </a>
        </li>


       
        <li class="menu-item">
            <a href="respaldoBD.php" class="activo menu-link">
                <img src="../public/img-inicio/DB.png" class="menu-icon" alt="Respaldo">
                <span class="menu-text">Respaldo</span>
            </a>
        </li>
        <?php endif; ?>
    </ul>
</nav>

<style>
.side-menu-list {
    list-style: none;
    padding: 0;
}

.menu-item {
    margin-bottom: 5px;
    position: relative;
}

.menu-link {
    display: flex !important;
    align-items: center !important;
    flex-direction: row !important;
    text-decoration: none;
    color: inherit;
    padding: 10px;
}

.menu-icon {
    width: 20px;
    height: 20px;
    margin-right: 10px !important;
    display: inline-block !important;
    vertical-align: middle !important;
}

.menu-text {
    color: white;
    display: inline-block !important;
    vertical-align: middle !important;
}

.menu-link-container {
    display: flex;
    align-items: center;
}

.main-link {
    flex-grow: 1;
}

.submenu-toggle {
    background: none;
    border: none;
    color: white;
    cursor: pointer;
    padding: 0 10px;
    margin-left: auto;
}

.submenu {
    display: none;
    list-style: none;
    padding-left: 10px;
    margin: 0;
}

.submenu-item {
    padding: 2px 0;
}

.submenu-link {
    display: block;
    padding: 3px 0 3px 5px;
    text-decoration: none;
    color: white;
    transition: background-color 0.3s;
    font-size: 0.85em;
    margin-left: -5px;
}

.submenu-link:hover {
    background-color: rgba(255, 255, 255, 0.1);
}

.submenu-arrow {
    font-size: 10px;
    transition: transform 0.3s;
}

.has-submenu.active .submenu,
.has-submenu:hover .submenu {
    display: block;
}

.has-submenu.active .submenu-arrow,
.has-submenu:hover .submenu-arrow {
    transform: rotate(180deg);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const submenuToggles = document.querySelectorAll('.submenu-toggle');
    
    submenuToggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const menuItem = this.closest('.has-submenu');
            menuItem.classList.toggle('active');
            
            document.querySelectorAll('.has-submenu').forEach(item => {
                if (item !== menuItem) {
                    item.classList.remove('active');
                }
            });
        });
    });
    
    document.addEventListener('click', function() {
        document.querySelectorAll('.has-submenu').forEach(item => {
            item.classList.remove('active');
        });
    });
});
</script>