<?php
session_start();
include "php/conexion.php";

$id=$_SESSION["usuario"]["id"];

$datos=$conexion->query("
SELECT fecha, calificacion 
FROM evaluaciones 
WHERE id_empleado='$id'
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Mis Resultados</title>
<link rel="stylesheet" href="/evalia/css/style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="panel" style="width:700px">

<h2>Mis Evaluaciones</h2>

<canvas id="grafica"></canvas>

</div>

<script>
const ctx = document.getElementById('grafica');

new Chart(ctx, {
type: 'line',
data: {
labels: [
<?php while($row=$datos->fetch_assoc()){ ?>
'<?php echo $row["fecha"]; ?>',
<?php } ?>
],
datasets: [{
label: 'Calificación',
data: [
<?php
$datos2=$conexion->query("
SELECT calificacion FROM evaluaciones WHERE id_empleado='$id'
");
while($r=$datos2->fetch_assoc()){
echo $r["calificacion"].",";
}
?>
],
borderWidth: 2
}]
}
});
</script>

</body>
</html>