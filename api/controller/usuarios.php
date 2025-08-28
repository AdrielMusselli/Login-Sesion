<?php
require_once __DIR__ . "/../conexion.php"; // ajustá la ruta según tu estructura

function Login($username, $password) {
    session_start();

    global $conn;

    // Sanitizar y preparar consulta
    $username = trim($username);
    $password = trim($password);

    if (empty($username) || empty($password)) {
        echo json_encode(["success" => false, "error" => "Campos vacíos"]);
        return;
    }

    $stmt = $conn->prepare("SELECT id, username, password FROM usuarios WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $usuario = $resultado->fetch_assoc();

        if (password_verify($password, $usuario['password'])) {
            // Login exitoso
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['username'] = $usuario['username'];

            echo json_encode([
                "success" => true,
                "message" => "🚀 ¡Bienvenido al Torneo!",
                "usuario" => [
                    "id" => $usuario['id'],
                    "username" => $usuario['username']
                ]
            ]);
        } else {
            echo json_encode(["success" => false, "error" => "Contraseña incorrecta"]);
        }
    } else {
        echo json_encode(["success" => false, "error" => "Usuario no encontrado"]);
    }

    $stmt->close();
}
