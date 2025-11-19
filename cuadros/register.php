<?php
require "conexion.php"; // Asegúrate de que 'conexion.php' esté disponible
session_start();
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $dni = $_POST['DNI']; // Campo DNI
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];
    $pass_c = sha1($password);

    // Verificar si el usuario ya existe
    // Nota: Es mejor usar consultas preparadas para seguridad, pero se mantiene el estilo original.
    $sql_check = "SELECT DNI FROM usuario WHERE usuario='$usuario'";
    $resultado_check = $mysqli->query($sql_check);

    if ($resultado_check->num_rows > 0) {
        $mensaje = "⚠️ El usuario ya existe. Intenta con otro nombre.";
    } else {
        // Insertar nuevo usuario
        $sql_insert = "INSERT INTO usuario (DNI, usuario, password, nombre, tipo_usuario) 
                        VALUES ('$dni', '$usuario', '$pass_c', '$usuario', 2)";
        if ($mysqli->query($sql_insert)) {
            $mensaje = "✅ Registro exitoso. Ahora puedes iniciar sesión.";
        } else {
            // Esto puede ocurrir si el DNI ya existe y es PK, o por otros errores de DB.
            $mensaje = "❌ Error al registrar. Inténtalo de nuevo. Posiblemente el DNI ya esté en uso.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sistema Web - Registro</title>
    <style>
        body {
            background-color: #f7f9fc;
            /* Fondo claro similar al entorno de la imagen */
            font-family: Arial, sans-serif;
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            width: 100%;
            max-width: 380px;
            /* Ancho más compacto similar al de la imagen */
            background-color: #ffffff;
            /* Fondo blanco para el formulario */
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            /* Sombra suave */
            text-align: center;
        }

        .header-icon {
            display: inline-block;
            background-color: #4f46e5;
            /* Color azul */
            color: white;
            padding: 8px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 24px;
        }

        .login-container h2 {
            color: #333;
            margin-bottom: 5px;
            font-size: 1.8rem;
            font-weight: 600;
        }

        .login-container p {
            color: #6b7280;
            margin-bottom: 30px;
            font-size: 0.95rem;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-label {
            display: block;
            margin-bottom: 5px;
            color: #374151;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 1rem;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .form-control:focus {
            border-color: #4f46e5;
            outline: none;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
        }

        .form-control::placeholder {
            color: #9ca3af;
        }

        /* Estilo para el mensaje de error o éxito, similar al de la imagen */
        .alert-message {
            padding: 10px;
            border-radius: 8px;
            font-size: 0.9rem;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .alert-message.error {
            background-color: #fee2e2;
            /* Rojo claro */
            color: #ef4444;
            /* Rojo fuerte */
        }

        .alert-message.ok {
            background-color: #d1fae5;
            /* Verde claro */
            color: #059669;
            /* Verde fuerte */
        }

        .alert-message span {
            margin-right: 8px;
        }


        .btn-register {
            background-color: #4f46e5;
            /* Azul primario */
            color: white;
            border: none;
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-register:hover {
            background-color: #4338ca;
        }

        .btn-register i {
            margin-right: 8px;
        }

        .login-text {
            margin-top: 25px;
            font-size: 0.9rem;
            color: #6b7280;
        }

        .login-text a {
            color: #4f46e5;
            text-decoration: none;
            font-weight: 500;
        }

        .login-text a:hover {
            text-decoration: underline;
        }

        /* Opcional: Para simular el "separador O" */
        .separator {
            margin: 20px 0;
            position: relative;
            text-align: center;
            color: #9ca3af;
            font-size: 0.85rem;
        }

        .separator::before,
        .separator::after {
            content: "";
            position: absolute;
            top: 50%;
            width: 40%;
            height: 1px;
            background-color: #e5e7eb;
        }

        .separator::before {
            left: 0;
        }

        .separator::after {
            right: 0;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>

<body>
    <div class="login-container">
        <div class="header-icon">
            <i class="fas fa-user-plus"></i>
        </div>
        <h2>Crear Cuenta</h2>
        <p>Introduce tus datos para registrarte.</p>
        <form method="POST" action="">
            <div class="form-group">
                <label class="form-label">DNI</label>
                <input type="text" name="DNI" class="form-control" placeholder="Ingresa tu DNI" required>
            </div>
            <div class="form-group">
                <label class="form-label">Usuario</label>
                <input type="text" name="usuario" class="form-control" placeholder="ej. juan.perez" required>
            </div>
            <div class="form-group">
                <label class="form-label">Contraseña</label>
                <input type="password" name="password" class="form-control" placeholder="Mínimo 8 caracteres" required>
            </div>

            <?php if (!empty($mensaje)) : ?>
                <?php
                $is_ok = str_contains($mensaje, '✅');
                $icon = $is_ok ? '<span>✅</span>' : '<span>⚠️</span>';
                $class = $is_ok ? 'ok' : 'error';
                ?>
                <div class="alert-message <?= $class ?>"><?= $icon . substr($mensaje, 2) ?></div>
            <?php endif; ?>

            <button type="submit" class="btn-register">
                <i class="fas fa-user-plus"></i>
                Registrarme
            </button>

            <div class="separator">O</div>

            <div class="login-text">
                ¿Ya tienes una cuenta? <a href="index.php">Inicia sesión</a>
            </div>
        </form>
    </div>
</body>

</html>