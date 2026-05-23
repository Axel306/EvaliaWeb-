<?php

header('Content-Type: application/json; charset=utf-8');
header("Access-Control-Allow-Origin: *");

// CONEXIÓN CORRECTA
include __DIR__ . "/php/conexion.php";

// VALIDAR MÉTODO
if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    echo json_encode([
        "status" => "error",
        "mensaje" => "Método no permitido"
    ]);
    exit;
}

// RECIBIR DATOS
$correo = isset($_POST["correo"])
    ? trim($_POST["correo"])
    : "";

$password = isset($_POST["password"])
    ? trim($_POST["password"])
    : "";

// VALIDAR CAMPOS
if (empty($correo) || empty($password)) {

    echo json_encode([
        "status" => "error",
        "mensaje" => "Campos vacíos"
    ]);
    exit;
}

try {

    // BUSCAR USUARIO ACTIVO
    $sql = "SELECT *
            FROM usuarios
            WHERE correo = ?
            AND activo = 1
            LIMIT 1";

    $stmt = $conexion->prepare($sql);

    if (!$stmt) {

        echo json_encode([
            "status" => "error",
            "mensaje" => "Error en consulta SQL"
        ]);
        exit;
    }

    $stmt->bind_param("s", $correo);
    $stmt->execute();

    $resultado = $stmt->get_result();

    // SI EXISTE USUARIO
    if ($resultado->num_rows > 0) {

        $usuario = $resultado->fetch_assoc();

        // VALIDAR PASSWORD SIMPLE
        // (porque aún no usas password_hash)
        if ($password == $usuario["password"]) {

            echo json_encode([
                "status" => "ok",
                "id" => $usuario["id"],
                "nombre" => $usuario["nombre"],
                "correo" => $usuario["correo"],
                "rol" => $usuario["rol"]
            ]);

        } else {

            echo json_encode([
                "status" => "error",
                "mensaje" => "Contraseña incorrecta"
            ]);
        }

    } else {

        echo json_encode([
            "status" => "error",
            "mensaje" => "Usuario no encontrado"
        ]);
    }

} catch (Exception $e) {

    echo json_encode([
        "status" => "error",
        "mensaje" => "Error del servidor",
        "detalle" => $e->getMessage()
    ]);
}
?>