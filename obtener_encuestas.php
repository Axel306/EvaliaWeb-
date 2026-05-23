<?php

header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");

include __DIR__ . "/php/conexion.php";

$sql = "
SELECT *
FROM encuestas
ORDER BY id DESC
";

$resultado = mysqli_query(
    $conexion,
    $sql
);

$encuestas = [];

while($row = mysqli_fetch_assoc($resultado)){

    $encuestas[] = [
        "id" => $row["id"],
        "titulo" => $row["titulo"],
        "fecha" => $row["fecha"]
    ];
}

echo json_encode([
    "status" => "ok",
    "encuestas" => $encuestas
]);