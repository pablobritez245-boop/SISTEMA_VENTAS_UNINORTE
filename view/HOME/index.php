<?php

    // proteccion del dashboard para que no se pueda acceder sin iniciar sesion
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    // Verificar que el usuario haya iniciado sesión
    if (
        empty($_SESSION["autenticado"]) ||
        empty($_SESSION["usu_id"])
    ) {
        header("Location: ../login/index.php");
        exit;
    }

    // Configurar zona horaria de Paraguay
    date_default_timezone_set("America/Asuncion");

    // Obtener nombre del usuario autenticado
    $nombreUsuario = $_SESSION["usu_nom"] ??
                    $_SESSION["usu_sesion"] ??
                    "Usuario";

    // Proteger el nombre para mostrarlo en HTML
    $nombreUsuario = htmlspecialchars(
        $nombreUsuario,
        ENT_QUOTES,
        "UTF-8"
    );

    ?>

    <!DOCTYPE html>
    <html lang="es">

        <head>

            <meta charset="utf-8">

            <meta name="viewport"
                content="width=device-width, initial-scale=1, shrink-to-fit=no">

            <meta name="description"
                content="Dashboard del Sistema de Ventas - UniNorte">

            <meta name="author"
                content="Sistema de Ventas - UniNorte">

            <title>Dashboard | Sistema de Ventas</title>

            <link
                href="../../public/lib/font-awesome/css/font-awesome.css"
                rel="stylesheet">

            <link
                href="../../public/lib/Ionicons/css/ionicons.css"
                rel="stylesheet">

            <link
                href="../../public/lib/perfect-scrollbar/css/perfect-scrollbar.css"
                rel="stylesheet">
            <link
                href="../../public/lib/jquery-switchbutton/jquery.switchButton.css"
                rel="stylesheet">
            <link
                href="../../public/css/bracket.css"
                rel="stylesheet">
            <style>

                .dashboard-stat-card {
                    min-height: 140px;
                }

                .dashboard-stat-icon {
                    font-size: 46px;
                    opacity: .85;
                }

                .dashboard-chart-wrap {
                    position: relative;
                    width: 100%;
                    height: 285px;
                }

                .dashboard-info-row {
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    padding: 15px 0;
                    border-bottom: 1px solid #e9ecef;
                }

                .dashboard-info-row:last-child {
                    border-bottom: 0;
                }

                .dashboard-info-label {
                    color: #868e96;
                    font-size: 12px;
                    text-transform: uppercase;
                    letter-spacing: .5px;
                }

                .dashboard-info-value {
                    color: #343a40;
                    font-size: 14px;
                    font-weight: 600;
                    text-align: right;
                }

                .dashboard-legend-dot {
                    display: inline-block;
                    width: 10px;
                    height: 10px;
                    border-radius: 50%;
                    margin-right: 7px;
                }

            </style>

        </head>


        <body>

            <div class="br-logo">
                <a href="index.php">
                    <span>[</span>Ventas<span>]</span>
                </a>
            </div>


            <div class="br-sideleft overflow-y-auto">

                <label class="sidebar-label pd-x-15 mg-t-20">
                    Navegación
                </label>


                <div class="br-sideleft-menu">

                    <!-- DASHBOARD -->
                    <a href="index.php" class="br-menu-link active">

                        <div class="br-menu-item">

                            <i class="menu-item-icon icon ion-ios-home-outline tx-22"></i>

                            <span class="menu-item-label">
                                Dashboard
                            </span>

                        </div>

                    </a>
                    <!-- MANTENIMIENTO -->
                    <a href="#" class="br-menu-link show-sub">

                        <div class="br-menu-item">

                            <i class="menu-item-icon icon ion-ios-filing-outline tx-24"></i>

                            <span class="menu-item-label">
                                Mantenimiento
                            </span>

                            <i class="menu-item-arrow fa fa-angle-down"></i>

                        </div>

                    </a>
                    <!-- SUBMENÚ -->
                    <ul class="br-menu-sub nav flex-column">

                        <li class="nav-item">

                            <a href="../MntProducto/index.php" class="nav-link">
                                <i class="fa fa-cube mg-r-8"></i>
                                Productos
                            </a>

                        </li>

                        <li class="nav-item">

                            <a href="../MntUsuario/index.php" class="nav-link">
                                <i class="fa fa-users mg-r-8"></i>
                                Usuarios
                            </a>

                        </li>

                    </ul>

                </div>


                <label class="sidebar-label pd-x-15 mg-t-25 mg-b-20 tx-info op-9">
                    Sistema de Ventas - UniNorte
                </label>


                <div class="pd-x-15 pd-b-20">

                    <p class="tx-12 tx-white op-6 mg-b-5">
                        Panel de administración
                    </p>

                    <p class="tx-11 tx-white op-4 mg-b-0">
                        Gestión de productos y usuarios.
                    </p>

                </div>

            </div>

            <div class="br-header">


                <div class="br-header-left">

                    <div class="navicon-left hidden-md-down">
                        <a id="btnLeftMenu" href="#">
                            <i class="icon ion-navicon-round"></i>
                        </a>
                    </div>


                    <div class="navicon-left hidden-lg-up">
                        <a id="btnLeftMenuMobile" href="#">
                            <i class="icon ion-navicon-round"></i>
                        </a>
                    </div>


                    <div class="hidden-xs-down pd-l-10">
                        <span class="tx-gray-600 tx-13">
                            Sistema de Ventas
                        </span>
                    </div>

                </div>



                <div class="br-header-right">

                    <nav class="nav align-items-center">

                        <span class="nav-link tx-gray-600 tx-13">

                            <i class="fa fa-user-circle-o tx-18 mg-r-5"></i>

                            Bienvenido,

                            <strong>
                                <?php echo $nombreUsuario; ?>
                            </strong>

                        </span>


                        <a
                            class="nav-link tx-danger"
                            href="../../controller/login.php?op=logout"
                            title="Cerrar sesión">

                            <i class="fa fa-sign-out tx-18 mg-r-5"></i>

                            Cerrar sesión

                        </a>

                    </nav>

                </div>

            </div>

            <div class="br-mainpanel">


                <!-- BREADCRUMB -->
                <div class="br-pageheader pd-y-15 pd-l-20">

                    <nav class="breadcrumb pd-0 mg-0 tx-12">

                        <a class="breadcrumb-item" href="index.php">
                            Sistema de Ventas
                        </a>

                        <span class="breadcrumb-item active">
                            Dashboard
                        </span>

                    </nav>

                </div>

                <!-- TÍTULO -->
                <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">

                    <h4 class="tx-gray-800 mg-b-5">
                        Dashboard
                    </h4>

                    <p class="mg-b-0">
                        Resumen general de productos del sistema.
                    </p>

                </div>



                <!-- CONTENIDO DEL DASHBOARD -->
                <div class="br-pagebody pd-x-20 pd-sm-x-30 pd-b-30">


                    <!-- MENSAJE DE ERROR -->
                    <div
                        id="dashboardMensaje"
                        class="alert alert-danger d-none"
                        role="alert">
                    </div>

                    <div class="row row-sm mg-t-20">


                        <!-- PRODUCTOS ACTIVOS -->
                        <div class="col-sm-6 col-lg-4 mg-t-10 mg-sm-t-0">

                            <div class="card bd-0 shadow-base overflow-hidden dashboard-stat-card">

                                <div class="bg-success pd-20 d-flex align-items-center justify-content-between ht-100p">

                                    <div>

                                        <p class="tx-11 tx-uppercase tx-white op-8 mg-b-5">
                                            Productos activos
                                        </p>

                                        <h2
                                            id="productosActivos"
                                            class="tx-white tx-lato tx-bold mg-b-0">
                                            --
                                        </h2>

                                    </div>

                                    <i class="fa fa-check-circle dashboard-stat-icon tx-white"></i>

                                </div>

                            </div>

                        </div>

                        <!-- PRODUCTOS INACTIVOS -->
                        <div class="col-sm-6 col-lg-4 mg-t-10 mg-sm-t-0">

                            <div class="card bd-0 shadow-base overflow-hidden dashboard-stat-card">

                                <div class="bg-danger pd-20 d-flex align-items-center justify-content-between ht-100p">

                                    <div>

                                        <p class="tx-11 tx-uppercase tx-white op-8 mg-b-5">
                                            Productos inactivos
                                        </p>

                                        <h2
                                            id="productosInactivos"
                                            class="tx-white tx-lato tx-bold mg-b-0">
                                            --
                                        </h2>

                                    </div>

                                    <i class="fa fa-ban dashboard-stat-icon tx-white"></i>

                                </div>

                            </div>

                        </div>

                       <!-- TOTAL DE PRODUCTOS -->
                        <div class="col-sm-6 col-lg-4 mg-t-10 mg-sm-t-0">

                            <div class="card bd-0 shadow-base overflow-hidden dashboard-stat-card">

                                <div class="bg-primary pd-20 d-flex align-items-center justify-content-between ht-100p">

                                    <div>

                                        <p class="tx-11 tx-uppercase tx-white op-8 mg-b-5">
                                            Total de productos
                                        </p>

                                        <h2
                                            id="totalProductos"
                                            class="tx-white tx-lato tx-bold mg-b-0">
                                            --
                                        </h2>

                                    </div>

                                    <i class="fa fa-cubes dashboard-stat-icon tx-white"></i>

                                </div>

                            </div>

                        </div>


                    </div>

                    <div class="row row-sm mg-t-20">


                        <!-- RESUMEN DE PRODUCTOS -->
                        <div class="col-lg-7 mg-t-10 mg-lg-t-0">

                            <div class="card shadow-base bd-0">

                                <div class="card-header bg-transparent d-flex justify-content-between align-items-center">

                                    <h6 class="card-title tx-uppercase tx-12 mg-b-0">
                                        Resumen de productos
                                    </h6>

                                    <span class="tx-11 tx-gray-500">
                                        Distribución por estado
                                    </span>

                                </div>


                                <div class="card-body">

                                    <div class="row align-items-center">

                                        <div class="col-md-7">

                                            <div class="dashboard-chart-wrap">

                                                <canvas
                                                    id="graficoProductos"
                                                    aria-label="Gráfico de productos activos e inactivos">
                                                </canvas>

                                            </div>

                                        </div>

                                        <!-- LEYENDA DEL GRÁFICO -->
                                        <div class="col-md-5 mg-t-20 mg-md-t-0">


                                            <div class="mg-b-20">

                                                <span
                                                    class="dashboard-legend-dot"
                                                    style="background:#23bf08;">
                                                </span>

                                                <span class="tx-13">
                                                    Productos activos
                                                </span>

                                                <h5
                                                    id="detalleActivos"
                                                    class="tx-inverse mg-l-20 mg-b-0">
                                                    --
                                                </h5>

                                            </div>

                                            <div>

                                                <span
                                                    class="dashboard-legend-dot"
                                                    style="background:#dc3545;">
                                                </span>

                                                <span class="tx-13">
                                                    Productos inactivos
                                                </span>

                                                <h5
                                                    id="detalleInactivos"
                                                    class="tx-inverse mg-l-20 mg-b-0">
                                                    --
                                                </h5>

                                            </div>

                                            <p
                                                id="mensajeSinProductos"
                                                class="tx-12 tx-gray-500 mg-t-20 mg-b-0 d-none">

                                                Todavía no hay productos registrados.

                                            </p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <!-- INFORMACIÓN DEL SISTEMA -->
                        <div class="col-lg-5 mg-t-20 mg-lg-t-0">

                            <div class="card shadow-base bd-0">

                                <div class="card-header bg-transparent">

                                    <h6 class="card-title tx-uppercase tx-12 mg-b-0">
                                        Información del sistema
                                    </h6>

                                </div>

                                <div class="card-body pd-x-25">


                                    <!-- USUARIO -->
                                    <div class="dashboard-info-row">

                                        <div>
                                            <span class="dashboard-info-label">
                                                Usuario
                                            </span>
                                        </div>

                                        <div
                                            id="nombreUsuarioDashboard"
                                            class="dashboard-info-value">

                                            <?php echo $nombreUsuario; ?>

                                        </div>

                                    </div>

                                    <!-- FECHA -->
                                    <div class="dashboard-info-row">

                                        <div>
                                            <span class="dashboard-info-label">
                                                Fecha
                                            </span>
                                        </div>

                                        <div
                                            id="fechaSistema"
                                            class="dashboard-info-value">

                                            <?php echo date("d/m/Y"); ?>

                                        </div>

                                    </div>


                                    <!-- HORA -->
                                    <div class="dashboard-info-row">

                                        <div>
                                            <span class="dashboard-info-label">
                                                Hora
                                            </span>
                                        </div>

                                        <div
                                            id="horaSistema"
                                            class="dashboard-info-value">

                                            <?php echo date("h:i A"); ?>

                                        </div>

                                    </div>



                                    <!-- ESTADO DE SESIÓN -->
                                    <div class="dashboard-info-row">

                                        <div>
                                            <span class="dashboard-info-label">
                                                Estado de sesión
                                            </span>
                                        </div>

                                        <div class="dashboard-info-value tx-success">

                                            <i class="fa fa-circle tx-8 mg-r-5"></i>

                                            Activa

                                        </div>

                                    </div>


                                </div>

                            </div>

                        </div>


                    </div>



                </div>

                <footer class="br-footer">

                    <div class="footer-left">

                        <div class="mg-b-2">
                            Sistema de Ventas - UniNorte
                        </div>

                        <div>
                            Programación IV
                        </div>

                    </div>


                    <div class="footer-right">

                        <span class="tx-12">
                            Dashboard administrativo
                        </span>

                    </div>

                </footer>


            </div>
                        
            <script src="../../public/lib/jquery/jquery.js"></script>            
            <script src="../../public/lib/popper.js/popper.js"></script>        
            <script src="../../public/lib/bootstrap/bootstrap.js"></script>            
            <script src="../../public/lib/perfect-scrollbar/js/perfect-scrollbar.jquery.js"></script>            
            <script src="../../public/lib/moment/moment.js"></script>          
            <script src="../../public/lib/jquery-ui/jquery-ui.js"></script>          
            <script src="../../public/lib/jquery-switchbutton/jquery.switchButton.js"></script>            
            <script src="../../public/lib/peity/jquery.peity.js"></script>           
            <script src="../../public/lib/chart.js/Chart.js"></script>            
            <script src="../../public/js/bracket.js"></script>            
            <script src="home.js"></script>

        </body>
    </html>
