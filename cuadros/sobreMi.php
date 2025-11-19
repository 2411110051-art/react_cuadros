<?php
// NOTA: Se requiere el archivo 'conexion.php' (aunque no se usa para esta página de perfil)
// Se asume que $mysqli es la conexión.
require "conexion.php";

// Inicia la sesión.
session_start();

// 1. Verificación de Autenticación
// Si la variable de sesión 'DNI' no está establecida, redirige al login.
if (!isset($_SESSION['DNI'])) {
    header("Location: index.php"); // Redirige a la página de login
    exit();
}

$nombre = $_SESSION['nombre'];
$tipo_usuario = $_SESSION['tipo_usuario'];

// Simulación de cierre de conexión, aunque no se ha usado
if (isset($mysqli)) {
    // Si la conexión fue abierta y no se ha cerrado, la cerramos.
    // En una aplicación real, se cerraría la conexión al final del script.
    //$mysqli->close(); 
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Información completa sobre el desarrollador del proyecto Cuadros Web!.">
    <meta name="author" content="SB Admin 2 Template + Gemini">

    <title>Información del desarrollador</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/gh/startbootstrap/startbootstrap-sb-admin-2@latest/css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        .btn-accion {
            border: none;
            border-radius: 0.35rem;
            padding: 0.5rem 0.75rem;
            color: white;
            cursor: pointer;
            margin-right: 4px;
            font-size: 0.85rem;
            transition: opacity 0.2s;
        }

        .btn-editar {
            background-color: #36b9cc;
        }

        .btn-eliminar {
            background-color: #e74a3b;
        }

        .btn-pdf {
            background-color: #1cc88a;
        }

        .btn-accion:hover {
            opacity: 0.9;
        }

        .modal-content {
            color: #3a3b45;
        }
    </style>
</head>

<body id="page-top">

    <div id="wrapper">

        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="dashboard.php">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-laugh-wink"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Cuadros<sup>Web!</sup></div>
            </a>

            <hr class="sidebar-divider my-0">

            <li class="nav-item">
                <a class="nav-link" href="principal.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>

            <hr class="sidebar-divider">

            <div class="sidebar-heading">
                Opciones
            </div>

            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseAdmin"
                    aria-expanded="true" aria-controls="collapseAdmin">
                    <i class="fas fa-fw fa-user-cog"></i>
                    <span>Visualizar
                    </span>
                </a>
                <div id="collapseAdmin" class="collapse" aria-labelledby="headingAdmin" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Users</h6>
                        <a class="collapse-item" href="verUsuarios.php">Ver Usuarios</a>
                    </div>
                </div>
            </li>

            <hr class="sidebar-divider">

            <div class="sidebar-heading">
                Sobre el Desarrollador
            </div>

            <li class="nav-item active">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseDeveloper"
                    aria-expanded="true" aria-controls="collapseDeveloper">
                    <i class="fas fa-fw fa-code"></i> <span>Información / Contacto</span>
                </a>
                <div id="collapseDeveloper" class="collapse show" aria-labelledby="headingDeveloper" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Datos del Autor</h6>
                        <a class="collapse-item active" href="sobreMi.php">Info. del desarrollador</a>
                        <a class="collapse-item" href="https://api.whatsapp.com/send?phone=51954932421&text=Hola%20tengo%20una%20consulta" target="_blank" rel="noopener">WhatsApp</a>
                    </div>
                </div>
            </li>
            <hr class="sidebar-divider">

            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

            <div class="sidebar-card d-none d-lg-flex">
                <img class="sidebar-card-illustration mb-2" src="img/undraw_rocket.svg" alt="...">
                <p class="text-center mb-2"><strong>Cuadros web!</strong> Es una web desarrollada como parte de un curso</p>
            </div>

        </ul>
        <div id="content-wrapper" class="d-flex flex-column">

            <div id="content">

                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <ul class="navbar-nav ml-auto">


                        <div class="topbar-divider d-none d-sm-block"></div>

                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?php echo htmlspecialchars(strtoupper($nombre)); ?></span>
                                <img class="img-profile rounded-circle"
                                    src="img/undraw_profile.svg">
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Cerrar Sesión
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>

                <div class="container-fluid">

                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Información del Desarrollador: Jesús A. Cuadros Yaranga</h1>
                    </div>

                    <div class="row">
                        <div class="col-lg-12 mb-4">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3 bg-primary">
                                    <h6 class="m-0 font-weight-bold text-white"><i class="fas fa-id-card-alt"></i> RESUMEN ACADÉMICO</h6>
                                </div>
                                <div class="card-body">

                                    <div class="row align-items-start">

                                        <div class="col-lg-3 text-center mb-4 mb-lg-0 border-right">

                                            <img class="img-profile rounded-circle mb-3 shadow-lg"
                                                style="width: 170px; height: 170px; object-fit: cover; border: 5px solid #4e73df;"
                                                src="causayin.jpg" alt="Jesús A. Cuadros Yaranga">

                                            <h4 class="font-weight-bold text-primary mb-1">Jesús A. Cuadros Y.</h4>
                                            <p class="text-gray-700 small mb-4">Futuro Ingeniero de Sistemas</p>

                                            <div class="mt-3">
                                                <a href="https://wa.me/51954932421?text=Hola,%20me%20interesa%20tu%20proyecto%20Full%20Stack." target="_blank" class="btn btn-success btn-circle btn-sm mx-1" title="WhatsApp">
                                                    <i class="fab fa-whatsapp"></i>
                                                </a>
                                                <a href="https://github.com/tu_usuario_github" target="_blank" class="btn btn-dark btn-circle btn-sm mx-1" title="GitHub">
                                                    <i class="fab fa-github"></i>
                                                </a>
                                                <a href="https://linkedin.com/in/tu_perfil_linkedin" target="_blank" class="btn btn-primary btn-circle btn-sm mx-1" title="LinkedIn">
                                                    <i class="fab fa-linkedin-in"></i>
                                                </a>
                                            </div>
                                        </div>

                                        <div class="col-lg-4 border-right px-4">
                                            <h5 class="text-info mb-3"><i class="fas fa-user-graduate"></i> Datos Académicos y Personales</h5>
                                            <ul class="list-unstyled text-gray-800 small">
                                                <li class="mb-2">
                                                    <span class="font-weight-bold">Universidad:</span>
                                                    <span class="float-right">Universidad N. de Cañete</span>
                                                </li>
                                                <li class="mb-2">
                                                    <span class="font-weight-bold">Carrera:</span>
                                                    <span class="float-right">Ingeniería de Sistemas</span>
                                                </li>
                                                <li class="mb-2">
                                                    <span class="font-weight-bold">Lugar de Residencia:</span>
                                                    <span class="float-right">Las Lomas / Imperial</span>
                                                </li>
                                                <li class="mb-2">
                                                    <span class="font-weight-bold">Teléfono:</span>
                                                    <span class="float-right text-success">+51 954 932 421</span>
                                                </li>
                                                <li class="mb-2">
                                                    <span class="font-weight-bold">Correo:</span>
                                                    <span class="float-right text-info">2411110051@undc.edu.pe</span>
                                                </li>
                                            </ul>
                                            <h5 class="text-info mb-3 mt-4"><i class="fas fa-briefcase"></i> Enfoque del desarrollador</h5>
                                            <p class="text-gray-800 small">Mi enfoque se centra en crear soluciones Full Stack funcionables otorgando una experiencia de usuario óptima. Busco aplicar la eficiencia de la ingeniería de sistemas al desarrollo web.</p>
                                        </div>

                                        <div class="col-lg-5 px-4">
                                            <h5 class="text-success mb-3"><i class="fas fa-terminal"></i>Conocimientos</h5>
                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <ul class="list-unstyled small text-gray-700">
                                                        <li><i class="fas fa-check-circle text-primary mr-2"></i> HTML</li>
                                                        <li><i class="fas fa-check-circle text-primary mr-2"></i> CSS</li>
                                                        <li><i class="fas fa-check-circle text-primary mr-2"></i> JavaScript</li>
                                                        <li><i class="fas fa-check-circle text-primary mr-2"></i> React</li>
                                                    </ul>
                                                </div>
                                                <div class="col-sm-6">
                                                    <ul class="list-unstyled small text-gray-700">
                                                        <li><i class="fas fa-check-circle text-primary mr-2"></i> Bootstrap</li>
                                                        <li><i class="fas fa-check-circle text-primary mr-2"></i> Base de datos</li>
                                                        <li><i class="fas fa-check-circle text-primary mr-2"></i> Git / GitHub</li>
                                                        <li><i class="fas fa-check-circle text-primary mr-2"></i> Mucho más.</li>
                                                    </ul>
                                                </div>
                                            </div>

                                            <h5 class="text-warning mb-3 mt-4"><i class="fas fa-lightbulb"></i> Capacidades / Habilidades</h5>
                                            <ul class="list-unstyled small text-gray-700">
                                                <li><i class="fas fa-star text-warning mr-2"></i> Aprendizaje rapido y escalable.</li>
                                                <li><i class="fas fa-star text-warning mr-2"></i> Adaptabilidad a distintas tecnologías.</li>
                                                <li><i class="fas fa-star text-warning mr-2"></i> Comunicación efectiva cuando se trabaja con grupos.</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <footer class="sticky-footer bg-white">
                    <div class="container my-auto">
                        <div class="copyright text-center my-auto">
                            <span>Jesús Anderson Cuadros Yaranga &copy; Cuadros Web! 2025</span>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
    </div>
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">¿Realmente quieres cerrar sesión?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Seleccione "Cerrar sesión" a continuación si está listo para finalizar su sesión actual.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
                    <a class="btn btn-primary" href="cerrar_sesion.php">Cerrar Sesión</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>

    <script src="https://cdn.jsdelivr.net/gh/startbootstrap/startbootstrap-sb-admin-2@latest/js/sb-admin-2.min.js"></script>

</body>

</html>