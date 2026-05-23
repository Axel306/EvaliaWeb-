<?php
$conn = new mysqli("localhost", "root", "", "evalia");

if ($conn->connect_error) {
    die("Error: " . $conn->connect_error);
}

$query = "SELECT id_empleado, AVG(calificacion) as promedio, COUNT(*) as cantidad 
          FROM evaluaciones 
          GROUP BY id_empleado";

$result = $conn->query($query);

// ARRAYS
$empleados = [];
$promedios = [];
$cantidades = [];

while ($row = $result->fetch_assoc()) {
    $empleados[] = "Emp " . $row['id_empleado'];
    $promedios[] = round($row['promedio'], 2);
    $cantidades[] = $row['cantidad'];
}

// 👉 SI NO HAY DATOS (para que SIEMPRE se vea la gráfica)
if (empty($empleados)) {
    $empleados = ["Sin datos"];
    $promedios = [0];
    $cantidades = [1];
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
<meta charset="UTF-8">
<title>Evalia - Estadísticas</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    margin: 0;
    background: linear-gradient(135deg, #1e2f26, #2f4f3e);
    color: #333;
}

/* NAVBAR */
.navbar {
    background: rgba(0,0,0,0.2);
    padding: 15px 40px;
    display: flex;
    justify-content: space-between;
}

.logo {
    color: #fff;
    font-size: 20px;
    font-weight: bold;
}

.menu a {
    color: #fff;
    margin-left: 20px;
    text-decoration: none;
}

/* CONTENEDOR */
.container {
    width: 1100px;
    margin: 40px auto;
}

/* TARJETA GENERAL */
.box {
    background: #f4f6f3;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.3);
}

/* TABLA */
table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 30px;
}

th {
    background: #3e6b55;
    color: white;
    padding: 15px;
}

td {
    padding: 15px;
    border-bottom: 1px solid #ddd;
}

/* GRAFICAS */
.graficas {
    display: flex;
    gap: 20px;
}

.chart-box {
    flex: 1;
    background: #ffffff;
    padding: 20px;
    border-radius: 15px;
}
</style>

</head>

<body>

<div class="navbar">
    <div class="logo">Evalia</div>
    <div class="menu">
        <a href="dashboard.php">Inicio</a>
        <a href="estadisticas.php">Estadísticas</a>
    </div>
</div>

<div class="container">
<div class="box">

<!-- TABLA -->
<table>
<tr>
    <th>Empleado</th>
    <th>Promedio</th>
    <th>Total</th>
</tr>

<?php
$result->data_seek(0);
while ($row = $result->fetch_assoc()) {
?>
<tr>
    <td>Emp <?php echo $row['id_empleado']; ?></td>
    <td><?php echo round($row['promedio'], 2); ?></td>
    <td><?php echo $row['cantidad']; ?></td>
</tr>
<?php } ?>
</table>

<!-- GRAFICAS -->
<div class="graficas">

<div class="chart-box">
    <canvas id="barChart"></canvas>
</div>

<div class="chart-box">
    <canvas id="pieChart"></canvas>
</div>

</div>

</div>
</div>

<script>
const labels = <?php echo json_encode($empleados); ?>;
const promedios = <?php echo json_encode($promedios); ?>;
const cantidades = <?php echo json_encode($cantidades); ?>;

// 🎨 CONFIG GLOBAL (ARREGLA COLORES DE TEXTO)
Chart.defaults.color = "#222";
Chart.defaults.font.size = 14;

// 📊 BARRAS PRO
new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Promedio',
            data: promedios,
            backgroundColor: '#2f4f3e',
            borderRadius: 8
        }]
    },
    options: {
        plugins: {
            legend: {
                labels: { color: '#000' }
            }
        },
        scales: {
            x: {
                ticks: { color: '#000' }
            },
            y: {
                ticks: { color: '#000' }
            }
        }
    }
});

// 🥧 PASTEL PRO (SIEMPRE VISIBLE)
new Chart(document.getElementById('pieChart'), {
    type: 'doughnut',
    data: {
        labels: labels,
        datasets: [{
            data: cantidades,
            backgroundColor: [
                '#2f4f3e',
                '#3e6b55',
                '#5f8f73',
                '#8fbfa1',
                '#cfe8dc'
            ],
            borderWidth: 2
        }]
    },
    options: {
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    color: '#000',
                    padding: 15
                }
            }
        }
    }
});
</script>

</body>
</html>