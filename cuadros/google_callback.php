<?php
require "conexion.php";
session_start();

// Leer el JSON desde JS
$input = file_get_contents("php://input");
$dataInput = json_decode($input, true);

if (isset($dataInput['credential'])) {
    $token = $dataInput['credential'];

    // Verificar el token con Google
    $response = file_get_contents("https://oauth2.googleapis.com/tokeninfo?id_token=" . $token);
    $data = json_decode($response, true);

    if (isset($data['email'])) {
        $email = $data['email'];
        $nombre_google = $data['name'];

        // Buscar si el usuario ya existe
        $sql = "SELECT * FROM usuario WHERE email = '$email'";
        $result = mysqli_query($mysqli, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $dni = $row['DNI'];
            $nombre = $row['nombre'];
            $tipo_usuario = $row['tipo_usuario'];
        } else {
            // Usuario nuevo
            $dni = time();
            $password_generada = sha1(uniqid(rand(), true));
            $tipo_usuario = 2;

            $insert = "INSERT INTO usuario (DNI, usuario, password, nombre, tipo_usuario, email)
                       VALUES ('$dni', '$email', '$password_generada', '$nombre_google', '$tipo_usuario', '$email')";
            mysqli_query($mysqli, $insert);

            $nombre = $nombre_google;
        }

        // Crear variables de sesión
        $_SESSION['DNI'] = $dni;
        $_SESSION['nombre'] = $nombre;
        $_SESSION['tipo_usuario'] = $tipo_usuario;

        // Enviar JSON de éxito
        echo json_encode(["success" => true]);
        exit();
    } else {
        echo json_encode(["success" => false, "error" => "Token inválido."]);
    }
} else {
    echo json_encode(["success" => false, "error" => "No se recibió token."]);
}
