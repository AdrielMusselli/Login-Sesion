<?php
require_once __DIR__ . "/../conexion.php";


function obtenerMisTarjetas() {
    session_start();

    if (!isset($_SESSION['usuario_id'])) {
        echo json_encode(["success" => false, "error" => "🔒 Usted debe iniciar sesión para ver las tarjetas"]);
        return;
    }

    $usuario_id = $_SESSION['usuario_id'];

    global $conn;

    $sql = "
        SELECT 
            t.id, 
            t.nombre, 
            t.descripcion, 
            t.imagen,
            ut.favorita
        FROM tarjetas t
        INNER JOIN usuario_tarjetas ut ON t.id = ut.tarjeta_id
        WHERE ut.usuario_id = ?
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    $resultado = $stmt->get_result();

    $tarjetas = [];

    while ($fila = $resultado->fetch_assoc()) {
        $tarjetas[] = $fila;
    }

    echo json_encode([
        "success" => true,
        "tarjetas" => $tarjetas
    ]);

    $stmt->close();
}
