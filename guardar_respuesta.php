<?php

header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");

include __DIR__ . "/php/conexion.php";

$id_pregunta = $_POST["id_pregunta"] ?? 0;
$respuesta = $_POST["respuesta"] ?? "";

if ($id_pregunta == 0 || empty($respuesta)) {

    echo json_encode([
        "status" => "error"
    ]);
    exit;
}

$sql = "
INSERT INTO respuestas
(id_pregunta, respuesta, fecha)
VALUES (?, ?, NOW())
";

$stmt = $conexion->prepare($sql);
$stmt->bind_param(
    "is",
    $id_pregunta,
    $respuesta
);

if ($stmt->execute()) {

    echo json_encode([
        "status" => "ok"
    ]);

} else {

    echo json_encode([
        "status" => "error"
    ]);
}