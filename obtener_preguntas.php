<?php

header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");

include __DIR__ . "/php/conexion.php";

$id_encuesta = isset($_GET["id"])
    ? intval($_GET["id"])
    : 0;

if ($id_encuesta <= 0) {

    echo json_encode([
        "status" => "error",
        "mensaje" => "ID inválido"
    ]);
    exit;
}

$sql = "
SELECT *
FROM preguntas
WHERE id_encuesta = ?
";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id_encuesta);
$stmt->execute();

$resultado = $stmt->get_result();

$preguntas = [];

while ($row = $resultado->fetch_assoc()) {

    $preguntas[] = [
        "id" => $row["id"],
        "pregunta" => $row["pregunta"],
        "opcion1" => $row["opcion1"],
        "opcion2" => $row["opcion2"],
        "opcion3" => $row["opcion3"],
        "opcion4" => $row["opcion4"]
    ];
}

echo json_encode([
    "status" => "ok",
    "preguntas" => $preguntas
]);