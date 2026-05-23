<?php
$conn = new mysqli("localhost", "root", "", "evalia");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

/* =========================================
   CONSULTAS
========================================= */

$query = "
SELECT 
    id_empleado,
    AVG(calificacion) AS promedio,
    COUNT(*) AS cantidad
FROM evaluaciones
GROUP BY id_empleado
ORDER BY promedio DESC
";

$result = $conn->query($query);

// ARRAYS PARA GRÁFICAS
$empleados = [];
$promedios = [];
$cantidades = [];

while ($row = $result->fetch_assoc()) {

    $empleados[] = "Empleado " . $row['id_empleado'];
    $promedios[] = round($row['promedio'], 2);
    $cantidades[] = $row['cantidad'];
}

// SI NO HAY DATOS
if (empty($empleados)) {

    $empleados = ["Sin datos"];
    $promedios = [0];
    $cantidades = [1];
}

// KPIS
$totalEvaluaciones = 0;
$q1 = $conn->query("SELECT COUNT(*) total FROM evaluaciones");

if($q1){
    $totalEvaluaciones = $q1->fetch_assoc()['total'];
}

$promedioGeneral = 0;
$q2 = $conn->query("SELECT ROUND(AVG(calificacion),1) promedio FROM evaluaciones");

if($q2){
    $promedioGeneral = $q2->fetch_assoc()['promedio'];
}

$totalEmpleados = count($empleados);

?>

<!DOCTYPE html>
<html lang="es">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Evalia | Estadísticas</title>

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Outfit',sans-serif;

    background:
    radial-gradient(circle at top left,#dff8e8 0%,transparent 30%),
    radial-gradient(circle at bottom right,#b6f0cd 0%,transparent 30%),
    linear-gradient(135deg,#edfdf3,#d7f7e3);

    color:#12372b;
    min-height:100vh;
}

/* APP */

.app{
    max-width:1450px;
    margin:auto;
    padding:25px;
}

/* NAV */

.nav{
    background:rgba(255,255,255,.55);
    backdrop-filter:blur(18px);

    border:1px solid rgba(255,255,255,.7);

    border-radius:100px;

    padding:14px 22px;

    display:flex;
    justify-content:space-between;
    align-items:center;

    box-shadow:0 10px 30px rgba(0,0,0,.05);

    margin-bottom:40px;
}

.logo{
    display:flex;
    align-items:center;
    gap:12px;

    font-weight:700;
    font-size:22px;
}

.logo-circle{
    width:38px;
    height:38px;
    border-radius:50%;

    background:linear-gradient(135deg,#10b981,#34d399);

    color:white;

    display:flex;
    align-items:center;
    justify-content:center;

    font-weight:700;
}

.menu{
    display:flex;
    gap:10px;
}

.menu a{
    text-decoration:none;
    color:#184737;

    padding:10px 18px;
    border-radius:100px;

    transition:.2s;
    font-size:14px;
    font-weight:500;
}

.menu a:hover,
.menu .active{
    background:#083d2d;
    color:#d9ffe7;
}

.avatar{
    width:45px;
    height:45px;
    border-radius:50%;

    background:#10b981;
    color:white;

    display:flex;
    align-items:center;
    justify-content:center;

    font-weight:700;
}

/* HERO */

.hero{
    margin-bottom:35px;
}

.small{
    color:#6e8f81;
    font-size:13px;
    letter-spacing:2px;
    margin-bottom:10px;
}

.hero h1{
    font-size:60px;
    margin-bottom:10px;
}

.hero h1 span{
    color:#10b981;
}

.hero p{
    color:#557466;
    max-width:700px;
    line-height:1.7;
}

/* KPIS */

.grid4{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:20px;

    margin-bottom:30px;
}

.card{
    background:rgba(255,255,255,.6);

    backdrop-filter:blur(18px);

    border-radius:28px;

    padding:25px;

    border:1px solid rgba(255,255,255,.8);

    box-shadow:0 10px 25px rgba(0,0,0,.05);
}

.kpi{
    transition:.3s;
}

.kpi:hover{
    transform:translateY(-5px);
}

.icon{
    width:60px;
    height:60px;

    border-radius:18px;

    display:flex;
    align-items:center;
    justify-content:center;

    font-size:28px;

    margin-bottom:18px;
}

.i1{background:#d1fae5;}
.i2{background:#bfdbfe;}
.i3{background:#fde68a;}
.i4{
    background:#8b5cf6;
    color:white;
}

.kpi h3{
    font-size:18px;
    margin-bottom:10px;
}

.number{
    font-size:42px;
    font-weight:700;
}

.sub{
    margin-top:8px;
    color:#6b8f7e;
    font-size:14px;
}

/* CHARTS */

.charts{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;

    margin-bottom:30px;
}

.chart-box{
    min-height:520px;
    position:relative;
}

.chart-box h2{
    margin-bottom:8px;
}

.chart-box p{
    color:#6b8f7e;
    margin-bottom:20px;
}

.chart-container{
    position:relative;
    width:100%;
    height:360px;
}

.chart-container.pie{
    width:100%;
    max-width:340px;
    height:340px;
    margin:0 auto;
}

canvas{
    width:100% !important;
    height:100% !important;
}

/* TABLE */

.table-card h2{
    margin-bottom:8px;
}

.table-card p{
    color:#6b8f7e;
    margin-bottom:25px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    text-align:left;
    padding:15px;
    color:#4d6d60;
    font-size:14px;

    border-bottom:1px solid rgba(0,0,0,.08);
}

td{
    padding:18px 15px;
    border-bottom:1px solid rgba(0,0,0,.05);
}

tr:hover{
    background:rgba(255,255,255,.4);
}

.badge{
    background:#d1fae5;
    color:#065f46;

    padding:7px 14px;
    border-radius:100px;

    font-size:13px;
    font-weight:600;
}

.score{
    color:#10b981;
    font-weight:700;
}

/* RESPONSIVE */

@media(max-width:1000px){

    .grid4{
        grid-template-columns:1fr 1fr;
    }

    .charts{
        grid-template-columns:1fr;
    }

    .menu{
        display:none;
    }

    .hero h1{
        font-size:42px;
    }

}

@media(max-width:700px){

    .grid4{
        grid-template-columns:1fr;
    }

}

</style>
</head>

<body>

<div class="app">

    <!-- NAV -->

    <nav class="nav">

        <div class="logo">
            <div class="logo-circle">e</div>
            Evalia
        </div>

        <div class="menu">
            <a href="dashboard.php">Inicio</a>
            <a href="usuarios.php">Usuarios</a>
            <a href="eva.php">Evaluaciones</a>
            <a href="estadisticas.php" class="active">Estadísticas</a>
            <a href="reportes.php">Reportes</a>
        </div>

        <div class="avatar">
            AD
        </div>

    </nav>

    <!-- HERO -->

    <section class="hero">

        <div class="small">
            — ANALÍTICAS
        </div>

        <h1>
            Panel de <span>estadísticas</span>
        </h1>

        <p>
            Visualiza métricas, promedios y rendimiento general de empleados mediante gráficas dinámicas y reportes inteligentes.
        </p>

    </section>

    <!-- KPIS -->

    <section class="grid4">

        <div class="card kpi">

            <div class="icon i1">👥</div>

            <h3>Empleados</h3>

            <div class="number">
                <?php echo $totalEmpleados; ?>
            </div>

            <div class="sub">
                Empleados evaluados
            </div>

        </div>

        <div class="card kpi">

            <div class="icon i2">📝</div>

            <h3>Evaluaciones</h3>

            <div class="number">
                <?php echo $totalEvaluaciones; ?>
            </div>

            <div class="sub">
                Evaluaciones registradas
            </div>

        </div>

        <div class="card kpi">

            <div class="icon i3">📊</div>

            <h3>Promedio</h3>

            <div class="number">
                <?php echo $promedioGeneral; ?>
            </div>

            <div class="sub">
                Promedio general
            </div>

        </div>

        <div class="card kpi">

            <div class="icon i4">🚀</div>

            <h3>Sistema</h3>

            <div class="number">
                100%
            </div>

            <div class="sub">
                Funcionando correctamente
            </div>

        </div>

    </section>

    <!-- GRAFICAS -->

    <section class="charts">

        <div class="card chart-box">

            <h2>Promedio por empleado</h2>

            <p>
                Comparación de rendimiento entre empleados.
            </p>

            <div class="chart-container">
                <canvas id="barChart"></canvas>
            </div>

        </div>

        <div class="card chart-box">

            <h2>Distribución de evaluaciones</h2>

            <p>
                Cantidad de evaluaciones realizadas.
            </p>

            <div class="chart-container pie">
                <canvas id="pieChart"></canvas>
            </div>

        </div>

    </section>

    <!-- TABLA -->

    <section class="card table-card">

        <h2>
            Tabla de estadísticas
        </h2>

        <p>
            Resumen detallado del rendimiento por empleado.
        </p>

        <table>

            <tr>
                <th>Empleado</th>
                <th>Promedio</th>
                <th>Total</th>
                <th>Estado</th>
            </tr>

<?php
$result->data_seek(0);

while ($row = $result->fetch_assoc()) {
?>

<tr>

    <td>
        Empleado <?php echo $row['id_empleado']; ?>
    </td>

    <td class="score">
        <?php echo round($row['promedio'],2); ?>
    </td>

    <td>
        <?php echo $row['cantidad']; ?>
    </td>

    <td>

        <?php
        if($row['promedio'] >= 80){
            echo "<span class='badge'>Excelente</span>";
        }
        elseif($row['promedio'] >= 60){
            echo "<span class='badge'>Bueno</span>";
        }
        else{
            echo "<span class='badge'>Mejorable</span>";
        }
        ?>

    </td>

</tr>

<?php } ?>

        </table>

    </section>

</div>

<script>

const labels = <?php echo json_encode($empleados); ?>;
const promedios = <?php echo json_encode($promedios); ?>;
const cantidades = <?php echo json_encode($cantidades); ?>;

Chart.defaults.color = "#1f2937";
Chart.defaults.font.family = "Outfit";

// BARRAS

new Chart(document.getElementById('barChart'), {

    type:'bar',

    data:{
        labels:labels,

        datasets:[{
            label:'Promedio',

            data:promedios,

            backgroundColor:[
                '#10b981',
                '#3b82f6',
                '#f59e0b',
                '#8b5cf6',
                '#ef4444'
            ],

            borderRadius:14,
            borderSkipped:false,
            maxBarThickness:60
        }]
    },

    options:{
        responsive:true,
        maintainAspectRatio:false,

        plugins:{
            legend:{
                display:false
            }
        },

        scales:{
            y:{
                beginAtZero:true,
                max:100,
                grid:{
                    color:'rgba(0,0,0,.05)'
                }
            },
            x:{
                grid:{
                    display:false
                }
            }
        }
    }

});

// DONA

new Chart(document.getElementById('pieChart'), {

    type:'doughnut',

    data:{
        labels:labels,

        datasets:[{
            data:cantidades,

            backgroundColor:[
                '#10b981',
                '#3b82f6',
                '#f59e0b',
                '#8b5cf6',
                '#ef4444',
                '#14b8a6'
            ],

            borderColor:'#ffffff',
            borderWidth:5,
            hoverOffset:10
        }]
    },

    options:{
        responsive:true,
        maintainAspectRatio:false,

        cutout:'65%',

        plugins:{
            legend:{
                position:'bottom',
                labels:{
                    padding:20,
                    usePointStyle:true,
                    pointStyle:'circle'
                }
            }
        }
    }

});

</script>

</body>
</html>