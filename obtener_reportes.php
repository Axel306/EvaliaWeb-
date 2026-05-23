<?php
header("Content-Type: application/json");
include "conexion.php";

$sql = "SELECT * FROM reportes ORDER BY id DESC";
$resultado = mysqli_query($conexion, $sql);

$reportes = array();

while ($row = mysqli_fetch_assoc($resultado)) {
    $reportes[] = $row;
}

echo json_encode([
    "status" => "ok",
    "reportes" => $reportes
]);
?>