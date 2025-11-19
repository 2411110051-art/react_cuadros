<?php
// NOTA: Se requiere el archivo 'conexion.php' para que la funcionalidad de la base de datos funcione.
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

// --- EDITAR USUARIO (AHORA DISPONIBLE PARA TODOS LOS LOGUEADOS) --- 
if (isset($_POST['editar'])) {
    // La acción se ejecuta si el usuario está autenticado (ya verificado por el if (!isset($_SESSION['DNI'])) arriba)
    $DNI = $_POST['DNI'];
    $nuevo_tipo = $_POST['tipo_usuario'];

    // Usar consultas preparadas para mayor seguridad
    $sql = "UPDATE usuario SET tipo_usuario = ? WHERE DNI = ?";
    if ($stmt = $mysqli->prepare($sql)) {
        $stmt->bind_param("is", $nuevo_tipo, $DNI);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: verUsuarios.php");
    exit();
}

// --- ELIMINAR USUARIO (AHORA DISPONIBLE PARA TODOS LOS LOGUEADOS) --- 
if (isset($_POST['eliminar'])) {
    // La acción se ejecuta si el usuario está autenticado (ya verificado por el if (!isset($_SESSION['DNI'])) arriba)
    $DNI = $_POST['DNI'];

    // Usar consultas preparadas para mayor seguridad
    $sql = "DELETE FROM usuario WHERE DNI = ?";
    if ($stmt = $mysqli->prepare($sql)) {
        $stmt->bind_param("s", $DNI);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: verUsuarios.php");
    exit();
}

// Configuración para la obtención de datos
$sql = "SELECT DNI, nombre, tipo_usuario FROM usuario ORDER BY DNI ASC";
// Se asume que $mysqli es la conexión de 'conexion.php'
$resultado = $mysqli->query($sql);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Gestión de usuarios con diseño SB Admin 2 y funcionalidad PHP.">
    <meta name="author" content="SB Admin 2 Template + Gemini">

    <title>SB Admin 2 - Gestión de Usuarios</title>

    <!-- Enlaces CDN de SB Admin 2 y FontAwesome (FontAwesome 6.3.0 para compatibilidad) -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <!-- CSS principal de SB Admin 2 -->
    <link href="https://cdn.jsdelivr.net/gh/startbootstrap/startbootstrap-sb-admin-2@latest/css/sb-admin-2.min.css" rel="stylesheet">

    <!-- Estilos locales para botones de acción -->
    <style>
        .btn-accion {
            border: none;
            border-radius: 0.35rem;
            /* rounded-sm */
            padding: 0.5rem 0.75rem;
            color: white;
            cursor: pointer;
            margin-right: 4px;
            font-size: 0.85rem;
            transition: opacity 0.2s;
        }

        .btn-editar {
            background-color: #36b9cc;
            /* Info */
        }

        .btn-eliminar {
            background-color: #e74a3b;
            /* Danger */
        }

        .btn-pdf {
            background-color: #1cc88a;
            /* Success */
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

            <li class="nav-item active">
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

            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseDeveloper"
                    aria-expanded="true" aria-controls="collapseDeveloper">
                    <i class="fas fa-fw fa-code"></i> <span>Información de contacto</span>
                </a>
                <div id="collapseDeveloper" class="collapse" aria-labelledby="headingDeveloper" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Datos del Autor</h6>
                        <a class="collapse-item" href="sobreMi.php">Info. del desarrollador</a>
                        <a class="collapse-item" <a href="https://api.whatsapp.com/send?phone=51954932421&text=Hola%20tengo%20una%20consulta" target="_blank" rel="noopener">WhatsApp</a>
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

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Título de la página y Botón PDF General (AHORA DISPONIBLE PARA TODOS LOS LOGUEADOS) -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Gestión de Usuarios</h1>
                        <!-- Botón de acción ahora es visible para todos los usuarios logueados -->
                        <a href="pdf_general.php" target="_blank" class="d-none d-sm-inline-block btn btn-sm btn-success shadow-sm">
                            <i class="fas fa-file-pdf fa-sm text-white-50"></i> Generar PDF General
                        </a>
                    </div>

                    <!-- Contenido Principal: Tabla de Usuarios (Visible para todos los logueados) -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Tabla de Usuarios Registrados</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <!-- La tabla usa clases de SB Admin 2 como 'table-bordered' y 'dataTable' -->
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr class="bg-primary text-white">
                                            <th>DNI</th>
                                            <th>Nombre</th>
                                            <th>Tipo de Usuario</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if ($resultado && $resultado->num_rows > 0) {
                                            while ($fila = $resultado->fetch_assoc()) {
                                                $tipo_id = $fila['tipo_usuario'];

                                                // Determinar el texto y color del badge según el tipo
                                                if ($tipo_id == 1) {
                                                    $tipo_badge = "<span class='badge badge-primary py-2 px-3'>Administrador</span>";
                                                } elseif ($tipo_id == 2) {
                                                    $tipo_badge = "<span class='badge badge-success py-2 px-3'>Estándar</span>";
                                                } else {
                                                    $tipo_badge = "<span class='badge badge-secondary py-2 px-3'>Desconocido</span>";
                                                }

                                                echo "<tr> 
                                                            <td>" . htmlspecialchars($fila['DNI']) . "</td> 
                                                            <td>" . htmlspecialchars($fila['nombre']) . "</td> 
                                                            <td>{$tipo_badge}</td> 
                                                            <td class='text-center'> 
                                                                ";
                                                // Los botones de acción son visibles y funcionales para todos los usuarios logueados
                                                echo "
                                                                    <button class='btn-accion btn-editar' title='Editar' onclick='editarUsuario(\"" . htmlspecialchars($fila['DNI']) . "\", {$tipo_id})'><i class=\"fas fa-edit\"></i></button> 
                                                                    <button class='btn-accion btn-eliminar' title='Eliminar' onclick='eliminarUsuario(\"" . htmlspecialchars($fila['DNI']) . "\")'><i class=\"fas fa-trash\"></i></button> 
                                                                    <a href='pdf_usuario.php?DNI=" . urlencode($fila['DNI']) . "' target='_blank' class='btn-accion btn-pdf' title='Generar PDF'><i class=\"fas fa-file-pdf\"></i></a>
                                                                ";
                                                echo "
                                                            </td> 
                                                        </tr>";
                                            }
                                        } else {
                                            echo "<tr><td colspan='4' class='text-center'>No hay usuarios registrados.</td></tr>";
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Your Website 2021 (Adaptado por Henry Díaz)</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Modal Editar Usuario (Mantenido el diseño SB Admin 2/Bootstrap por defecto) -->
    <div class="modal fade" id="modalEditar" tabindex="-1" role="dialog" aria-labelledby="modalEditarLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <!-- NOTA: Se ha agregado 'text-gray-800' al modal-content para un mejor contraste en el diseño SB Admin 2 -->
            <form method="POST" class="modal-content text-gray-800">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEditarLabel">Editar Tipo de Usuario</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="DNI" id="editar_DNI">
                    <div class="mb-3">
                        <label for="tipo_usuario" class="form-label">Tipo de Usuario:</label>
                        <select name="tipo_usuario" id="editar_tipo" class="form-control">
                            <option value="1">Administrador</option>
                            <option value="2">Estándar</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" name="editar" class="btn btn-primary">Confirmar cambios</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Eliminar Usuario (Mantenido el diseño SB Admin 2/Bootstrap por defecto) -->
    <div class="modal fade" id="modalEliminar" tabindex="-1" role="dialog" aria-labelledby="modalEliminarLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form method="POST" class="modal-content text-gray-800">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEliminarLabel">Confirmar Eliminación</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body text-danger">¿Estás seguro de que deseas eliminar este usuario? Esta acción es irreversible.</div>
                <input type="hidden" name="DNI" id="eliminar_DNI">
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" name="eliminar" class="btn btn-danger">Eliminar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Script de Bootstrap 4 y jQuery (Necesario para el JS original de SB Admin 2) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages (Toggle de Sidebar de SB Admin 2) -->
    <script src="https://cdn.jsdelivr.net/gh/startbootstrap/startbootstrap-sb-admin-2@latest/js/sb-admin-2.min.js"></script>

    <script>
        // Funcionalidad de Modales (usando jQuery/Bootstrap 4)
        function editarUsuario(DNI, tipo) {
            document.getElementById('editar_DNI').value = DNI;
            document.getElementById('editar_tipo').value = tipo;
            $('#modalEditar').modal('show');
        }

        function eliminarUsuario(DNI) {
            document.getElementById('eliminar_DNI').value = DNI;
            $('#modalEliminar').modal('show');
        }
    </script>
</body>

</html>