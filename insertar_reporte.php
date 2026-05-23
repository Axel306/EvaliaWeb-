<?php
include "conexion.php";

$descripcion = $_POST['descripcion'];

$sql = "INSERT INTO reportes(descripcion) VALUES('$descripcion')";
mysqli_query($conexion, $sql);

echo "ok";
?>