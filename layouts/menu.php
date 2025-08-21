<div class="app-menu navbar-menu">

    <div class="navbar-brand-box">
        <!-- Dark Logo-->
        <a href="index.html" class="logo logo-dark">
            <span class="logo-sm">
                <img src="assets/images/Logo-sm-prueba.png" alt="" height="50">
            </span>
            <span class="logo-lg">
                <img src="assets/images/Logo-sm-prueba.png" alt="" height="50">
            </span>
        </a>
        <!-- Light Logo-->
        <a href="index.html" class="logo logo-light">
            <span class="logo-sm">
                <img src="assets/images/Logo-sm-prueba.png" alt="" height="45">
            </span>
            <span class="logo-lg">
                <img src="assets/images/Logo-sm-prueba.png" alt="" height="65">
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">

            <div id="two-column-menu">
            </div>
            <ul class="navbar-nav" id="navbar-nav">

                <li class="menu-title"><span>Cliente</span></li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="Inicio.php">
                        <i class="ri-dashboard-2-line"></i> <span>Inicio</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="Calendario.php">
                        <i class="ri-dashboard-2-line"></i> <span>Calendario</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="VerificarDatos.php">
                        <i class="ri-dashboard-2-line"></i> <span>Verificar Datos</span>
                    </a>
                </li>

               <?php if ($_SESSION['usuario']['Idrol'] == 2): ?>
                <li class="menu-title"><span>Asesor</span></li>
                <li class="nav-item">
                    <a class="nav-link menu-link" href="../Cliente/Pago.php">
                        <i class="ri-dashboard-2-line"></i> <span>Pagos</span>
                    </a>
                </li>
                <?php endif; ?>  
            </ul>
        </div>
        <!-- Sidebar -->
    </div>

    <div class="sidebar-background"></div>
</div>
