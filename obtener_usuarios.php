<?php

header('Content-Type: application/json; charset=utf-8');
header("Access-Control-Allow-Origin: *");

// conexión
include __DIR__ . "/php/conexion.php";

try {

    $sql = "SELECT 
                id,
                nombre,
                correo,
                rol
            FROM usuarios
            WHERE activo = 1
            ORDER BY nombre ASC";

    $resultado = mysqli_query($conexion, $sql);

    $usuarios = [];

    while ($fila = mysqli_fetch_assoc($resultado)) {

        $usuarios[] = [
            "id" => $fila["id"],
            "nombre" => $fila["nombre"],
            "correo" => $fila["correo"],
            "rol" => $fila["rol"]
        ];
    }

    echo json_encode([
        "status" => "ok",
        "usuarios" => $usuarios
    ]);

} catch (Exception $e) {

    echo json_encode([
        "status" => "error",
        "mensaje" => $e->getMessage()
    ]);
}
?>