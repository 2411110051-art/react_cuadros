<?php
require "conexion.php";
session_start();
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // ⚠️ ¡ADVERTENCIA DE SEGURIDAD! La consulta SQL aquí es vulnerable a SQL Injection.
    // Deberías usar sentencias preparadas (prepared statements).
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    $sql = "SELECT DNI, password, nombre, tipo_usuario FROM usuario WHERE usuario='$usuario'";
    $resultado = $mysqli->query($sql);
    $num = $resultado->num_rows;

    if ($num > 0) {
        $row = $resultado->fetch_assoc();
        $password_bd = $row['password'];
        $pass_c = sha1($password);

        if ($password_bd == $pass_c) {
            $_SESSION['DNI'] = $row['DNI'];
            $_SESSION['nombre'] = $row['nombre'];
            $_SESSION['tipo_usuario'] = $row['tipo_usuario'];
            header("Location: principal.php");
            exit;
        } else {
            $error = "⚠️ La contraseña no coincide.";
        }
    } else {
        $error = "⚠️ El usuario no existe.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sistema Web - Iniciar Sesión</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #0d6efd;
            /* Azul de Bootstrap */
            --background-color: #f3f4f6;
            /* Gris muy claro */
            --card-color: #ffffff;
            /* Blanco puro */
            --text-color: #374151;
            /* Gris oscuro */
            --input-bg: #f9fafb;
            /* Gris más claro para inputs */
            --shadow-color: rgba(17, 24, 39, 0.1);
            /* Sombra suave */
        }

        body {
            background-color: var(--background-color);
            color: var(--text-color);
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
            transition: background-color 0.3s;
        }

        .login-card {
            background-color: var(--card-color);
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 10px 25px var(--shadow-color);
            width: 100%;
            max-width: 420px;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .login-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px var(--shadow-color);
        }

        .login-card h2 {
            text-align: center;
            margin-bottom: 5px;
            font-weight: 700;
            color: var(--primary-color);
            font-size: 1.75rem;
        }

        .login-card p {
            text-align: center;
            color: #6b7280;
            /* Gris medio */
            margin-bottom: 30px;
            font-weight: 400;
        }

        .form-label {
            font-weight: 500;
            color: var(--text-color);
            margin-bottom: 5px;
        }

        .form-control {
            background-color: var(--input-bg);
            border: 1px solid #d1d5db;
            /* Borde gris claro */
            color: var(--text-color);
            border-radius: 8px;
            padding: 10px 15px;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .form-control:focus {
            background-color: var(--card-color);
            color: var(--text-color);
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
            /* Sombra de enfoque de Bootstrap */
        }

        .btn-login {
            background-color: var(--primary-color);
            border: none;
            color: white;
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            margin-top: 15px;
            transition: background-color 0.3s, transform 0.1s;
        }

        .btn-login:hover {
            background-color: #0b5ed7;
            transform: translateY(-1px);
        }

        .alerta {
            color: #dc3545;
            /* Rojo de error de Bootstrap */
            background-color: #fcebeb;
            /* Fondo rojo claro */
            border: 1px solid #f8d7da;
            padding: 10px;
            border-radius: 6px;
            font-size: 0.875rem;
            text-align: center;
            margin-top: 15px;
        }

        .register-text {
            margin-top: 25px;
            text-align: center;
            font-size: 0.9rem;
            color: #6b7280;
        }

        .register-text a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
        }

        .register-text a:hover {
            text-decoration: underline;
        }

        /* Estilos para el botón de Google Sign-In */
        .g_id_signin {
            width: 100% !important;
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="login-card">
        <div class="text-center mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="var(--primary-color)" class="bi bi-box-arrow-in-right" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M6 3.5a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v9a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-2a.5.5 0 0 0-1 0v2A1.5 1.5 0 0 0 6.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-9A1.5 1.5 0 0 0 14.5 2h-8A1.5 1.5 0 0 0 5 3.5v2a.5.5 0 0 0 1 0z" />
                <path fill-rule="evenodd" d="M10 8a.5.5 0 0 0-.5-.5H3.707l2.147-2.146a.5.5 0 1 0-.708-.708l-3 3a.5.5 0 0 0 0 .708l3 3a.5.5 0 0 0 .708-.708L3.707 8.5H9.5a.5.5 0 0 0 .5-.5" />
            </svg>
        </div>
        <h2>Bienvenido</h2>
        <p>Introduce tus credenciales para acceder.</p>

        <form method="POST" action="">
            <div class="mb-3">
                <label for="inputUsuario" class="form-label">Nombre de Usuario</label>
                <input type="text" id="inputUsuario" name="usuario" class="form-control" placeholder="ej. juan.perez" required>
            </div>
            <div class="mb-3">
                <label for="inputPassword" class="form-label">Contraseña</label>
                <input type="password" id="inputPassword" name="password" class="form-control" placeholder="Mínimo 8 caracteres" required>
            </div>

            <?php if (!empty($error)) : ?>
                <div class="alerta"><?= $error ?></div>
            <?php endif; ?>

            <button type="submit" class="btn-login">
                <span class="me-2">🔑</span> Iniciar Sesión
            </button>

            <div class="register-text">
                ¿Aún no tienes cuenta? <a href="register.php">Regístrate</a>
            </div>
        </form>

        <div class="d-flex align-items-center my-4">
            <div style="flex-grow: 1; height: 1px; background-color: #e5e7eb;"></div>
            <span class="px-3" style="font-size: 0.85rem; color: #9ca3af; font-weight: 500;">O</span>
            <div style="flex-grow: 1; height: 1px; background-color: #e5e7eb;"></div>
        </div>

        <div
            id="g_id_onload"
            data-client_id="811174401989-jf03ajrrmomijc0irk5hf5pd5e9bslak.apps.googleusercontent.com"
            data-context="signin"
            data-ux_mode="popup"
            data-callback="handleCredentialResponse"
            data-auto_select="false"
            data-itp_support="false"
            data-auto_prompt="false">
        </div>

        <div
            class="g_id_signin"
            data-type="standard"
            data-shape="rectangular"
            data-theme="outline" data-text="signin_with"
            data-size="large"
            data-width="100%"
            data-logo_alignment="left"
            data-auto_select="false">
        </div>

    </div>

    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <script>
        function handleCredentialResponse(response) {
            fetch("google_callback.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({
                        credential: response.credential
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        // ✅ Redirige correctamente
                        window.location.href = "principal.php";
                    } else {
                        console.error("Error:", data.error);
                        alert("Error en el inicio de sesión con Google: " + data.error);
                    }
                })
                .catch(error => {
                    console.error("Error de red:", error);
                });
        }
    </script>

</body>

</html>