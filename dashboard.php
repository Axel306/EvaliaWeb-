<?php
session_start();

/* =========================
   EVITAR CACHE (ANTI FLECHA ATRÁS)
========================= */
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

/* =========================
   VALIDAR SESIÓN
========================= */
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
}

include("php/conexion.php");

/* =========================
   DATOS USUARIO
========================= */
$nombreUsuario = $_SESSION["usuario"]["nombre"] ?? "Usuario";

$avatar = strtoupper(
    substr($nombreUsuario, 0, 1)
);

/* =========================
   CONSULTAS
========================= */

// Usuarios
$usuarios = 0;
$qUsuarios = mysqli_query($conexion, "SELECT COUNT(*) total FROM usuarios");

if($qUsuarios){
    $usuarios = mysqli_fetch_assoc($qUsuarios)['total'];
}

// Evaluaciones
$evaluaciones = 0;
$qEvaluaciones = mysqli_query($conexion, "SELECT COUNT(*) total FROM evaluaciones");

if($qEvaluaciones){
    $evaluaciones = mysqli_fetch_assoc($qEvaluaciones)['total'];
}

// Promedio
$promedio = 0;
$qPromedio = mysqli_query($conexion, "
    SELECT ROUND(AVG(calificacion),1) promedio 
    FROM evaluaciones
");

if($qPromedio){
    $promedio = mysqli_fetch_assoc($qPromedio)['promedio'];

    if($promedio == null){
        $promedio = 0;
    }
}

// Reportes
$reportes = 0;
$qReportes = mysqli_query($conexion, "
    SELECT COUNT(*) total 
    FROM reportes
");

if($qReportes){
    $reportes = mysqli_fetch_assoc($qReportes)['total'];
}

// ACTIVIDAD
$actividad = mysqli_query($conexion,"
    SELECT nombre, accion, fecha
    FROM actividad
    ORDER BY id DESC
    LIMIT 5
");

// TABLA RECIENTE
$tabla = mysqli_query($conexion,"
    SELECT 
        id_empleado,
        calificacion,
        comentario
    FROM evaluaciones
    ORDER BY id DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="es">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Evalia Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Caveat:wght@500;700&display=swap" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Outfit',sans-serif;
    min-height:100vh;
    color:#0e3b2e;

    background:
    radial-gradient(circle at 10% 10%, #b8f0d4 0%, transparent 40%),
    radial-gradient(circle at 90% 20%, #a0e8c4 0%, transparent 50%),
    radial-gradient(circle at 80% 90%, #86dbb1 0%, transparent 40%),
    linear-gradient(135deg, #e9faf0, #d4f5e1);
}

.app{
    max-width:1450px;
    margin:auto;
    padding:28px;
}

/* NAV */

.nav{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:16px 24px;
    margin-bottom:30px;

    background:rgba(255,255,255,.45);
    backdrop-filter:blur(20px);

    border-radius:100px;
    border:1px solid rgba(255,255,255,.7);

    box-shadow:0 10px 30px rgba(0,0,0,.05);
}

.brand{
    display:flex;
    align-items:center;
    gap:10px;
    font-size:22px;
    font-weight:700;
}

.dot{
    width:35px;
    height:35px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;

    background:linear-gradient(135deg,#10b981,#34d399);
    color:white;
    font-weight:700;
}

.menu{
    display:flex;
    gap:10px;
}

.menu a{
    text-decoration:none;
    color:#1c5c47;
    padding:10px 18px;
    border-radius:100px;
    transition:.2s;
    font-weight:500;
}

.menu a:hover,
.menu .active{
    background:#0e3b2e;
    color:#c6f5d7;
}

.avatar{
    width:45px;
    height:45px;
    border-radius:50%;
    background:#10b981;
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    font-weight:700;
}

/* HERO */

.hero{
    display:grid;
    grid-template-columns:1.4fr 1fr;
    gap:24px;
    margin-bottom:24px;
}

.card{
    background:rgba(255,255,255,.55);
    backdrop-filter:blur(20px);
    border:1px solid rgba(255,255,255,.7);
    box-shadow:0 10px 40px rgba(0,0,0,.05);
}

.greet{
    border-radius:35px;
    padding:45px;
}

.scribble{
    font-family:'Caveat',cursive;
    font-size:24px;
    color:#10b981;
}

.greet h1{
    font-size:64px;
    line-height:1;
    margin:15px 0;
}

.greet span{
    background:linear-gradient(135deg,#10b981,#6ee7b7);
    -webkit-background-clip:text;
    color:transparent;
}

.greet p{
    color:#4a7a65;
    line-height:1.7;
    margin-bottom:25px;
    max-width:600px;
}

.btns{
    display:flex;
    gap:12px;
}

.btn{
    padding:14px 24px;
    border:none;
    border-radius:100px;
    cursor:pointer;
    font-weight:600;
    text-decoration:none;
    transition:.2s;
}

.btn:hover{
    transform:translateY(-2px);
}

.btn-primary{
    background:#0e3b2e;
    color:#c6f5d7;
}

.btn-secondary{
    background:white;
    color:#0e3b2e;
}

/* RESUMEN */

.quick{
    border-radius:35px;
    padding:35px;
    background:linear-gradient(135deg,#0e3b2e,#164d3c);
    color:white;
}

.quick h2{
    font-size:42px;
    margin:10px 0;
}

.mini-stats{
    margin-top:30px;
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:15px;
}

.mini{
    background:rgba(255,255,255,.08);
    padding:18px;
    border-radius:20px;
}

.mini .n{
    font-size:28px;
    font-weight:700;
}

.mini .t{
    font-size:12px;
    color:#c6f5d7;
}

/* KPI */

.grid4{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:20px;
    margin-bottom:24px;
}

.tile{
    border-radius:28px;
    padding:24px;
    color:#0e3b2e;
    transition:.3s;
}

.tile:hover{
    transform:translateY(-5px);
}

.ico{
    width:55px;
    height:55px;
    border-radius:16px;
    display:flex;
    align-items:center;
    justify-content:center;
    margin-bottom:15px;
    font-size:24px;
}

.i1{background:#d1fae5;}
.i2{background:#bfdbfe;}
.i3{background:#fde68a;}
.i4{background:#fca5a5;color:white;}

.tile h4{
    font-size:17px;
}

.tile .v{
    font-size:38px;
    font-weight:700;
    margin-top:10px;
}

.tile .ch{
    font-size:13px;
    color:#10b981;
}

/* CHARTS */

.charts{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
    margin-bottom:24px;
}

.panel{
    border-radius:32px;
    padding:30px;
}

.panel h3{
    font-size:22px;
    margin-bottom:5px;
}

.sub{
    color:#6b8f7e;
    margin-bottom:20px;
    font-size:14px;
}

.chart-container{
    position:relative;
    width:100%;
    height:320px;
}

.pie-container{
    position:relative;
    width:100%;
    max-width:320px;
    height:320px;
    margin:auto;
}

canvas{
    width:100% !important;
    height:100% !important;
}

/* BOTTOM */

.bottom{
    display:grid;
    grid-template-columns:1.5fr 1fr;
    gap:20px;
}

.activity{
    display:flex;
    flex-direction:column;
    gap:15px;
}

.act{
    display:flex;
    align-items:center;
    gap:15px;
    padding:14px;
    border-radius:18px;
    transition:.2s;
}

.act:hover{
    background:rgba(255,255,255,.45);
}

.av{
    width:45px;
    height:45px;
    border-radius:50%;
    background:linear-gradient(135deg,#10b981,#34d399);
    color:white;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:700;
}

.txt{
    flex:1;
}

.txt .t{
    font-weight:600;
}

.txt .s{
    font-size:13px;
    color:#6b8f7e;
}

.time{
    font-size:12px;
    color:#87a897;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th{
    text-align:left;
    padding:14px 10px;
    color:#4a7a65;
    font-size:13px;
}

table td{
    padding:16px 10px;
    border-top:1px solid rgba(0,0,0,.06);
}

.score{
    color:#10b981;
    font-weight:700;
}

.empty{
    padding:20px;
    text-align:center;
    color:#6b8f7e;
}

@media(max-width:1000px){

    .hero,
    .charts,
    .bottom{
        grid-template-columns:1fr;
    }

    .grid4{
        grid-template-columns:1fr 1fr;
    }

    .menu{
        display:none;
    }

    .greet h1{
        font-size:48px;
    }
}

</style>
</head>

<body>

<div class="app">

    <!-- NAV -->

    <nav class="nav">

        <div class="brand">
            <div class="dot">e</div>
            Evalia
        </div>

        <div class="menu">
            <a class="active" href="dashboard.php">Inicio</a>
            <a href="usuarios.php">Usuarios</a>
            <a href="eva.php">Evaluaciones</a>
            <a href="estadisticas.php">Estadísticas</a>
            <a href="reportes.php">Reportes</a>
        </div>

        <div class="avatar">AD</div>

    </nav>

    <!-- HERO -->

    <section class="hero">

        <div class="greet card">

            <div class="scribble">
                ¡Hola de nuevo! ✦
            </div>

            <h1>
                Bienvenido,<br>
                <span>Admin</span>
            </h1>

            <p>
                Administra usuarios, revisa estadísticas y monitorea las evaluaciones de forma moderna y profesional.
            </p>

            <div class="btns">

                <a href="editar_encuesta.php" class="btn btn-primary">
                    + Nueva evaluación
                </a>

                <a href="reportes.php" class="btn btn-secondary">
                    Ver reportes
                </a>

            </div>

        </div>

        <!-- RESUMEN -->

        <div class="quick">

            <small>RESUMEN GENERAL</small>

            <h2>Tu sistema crece 🚀</h2>

            <p>
                Todas las métricas principales de Evalia en tiempo real.
            </p>

            <div class="mini-stats">

                <div class="mini">
                    <div class="n"><?php echo $usuarios; ?></div>
                    <div class="t">USUARIOS</div>
                </div>

                <div class="mini">
                    <div class="n"><?php echo $evaluaciones; ?></div>
                    <div class="t">EVALUACIONES</div>
                </div>

                <div class="mini">
                    <div class="n"><?php echo $promedio; ?>%</div>
                    <div class="t">PROMEDIO</div>
                </div>

                <div class="mini">
                    <div class="n"><?php echo $reportes; ?></div>
                    <div class="t">REPORTES</div>
                </div>

            </div>

        </div>

    </section>

    <!-- KPIS -->

    <section class="grid4">

        <div class="tile card">
            <div class="ico i1">👥</div>
            <h4>Usuarios</h4>
            <div class="v"><?php echo $usuarios; ?></div>
            <div class="ch">Usuarios registrados</div>
        </div>

        <div class="tile card">
            <div class="ico i2">📝</div>
            <h4>Evaluaciones</h4>
            <div class="v"><?php echo $evaluaciones; ?></div>
            <div class="ch">Evaluaciones realizadas</div>
        </div>

        <div class="tile card">
            <div class="ico i3">📊</div>
            <h4>Promedio</h4>
            <div class="v"><?php echo $promedio; ?>%</div>
            <div class="ch">Promedio general</div>
        </div>

        <div class="tile card">
            <div class="ico i4">📋</div>
            <h4>Reportes</h4>
            <div class="v"><?php echo $reportes; ?></div>
            <div class="ch">Reportes generados</div>
        </div>

    </section>

    <!-- GRAFICAS -->

    <section class="charts">

        <div class="panel card">

            <h3>Rendimiento general</h3>
            <div class="sub">Estadísticas del sistema</div>

            <div class="chart-container">
                <canvas id="barChart"></canvas>
            </div>

        </div>

        <div class="panel card">

            <h3>Distribución</h3>
            <div class="sub">Resumen visual del sistema</div>

            <div class="pie-container">
                <canvas id="pieChart"></canvas>
            </div>

        </div>

    </section>

    <!-- BOTTOM -->

    <section class="bottom">

        <!-- ACTIVIDAD -->

        <div class="panel card">

            <h3>Actividad reciente</h3>
            <div class="sub">Últimos movimientos del sistema</div>

            <div class="activity">

                <?php if($actividad && mysqli_num_rows($actividad) > 0){ ?>

                    <?php while($a = mysqli_fetch_assoc($actividad)){ ?>

                        <div class="act">

                            <div class="av">
                                <?php echo strtoupper(substr($a['nombre'],0,1)); ?>
                            </div>

                            <div class="txt">

                                <div class="t">
                                    <?php echo $a['nombre']; ?>
                                </div>

                                <div class="s">
                                    <?php echo $a['accion']; ?>
                                </div>

                            </div>

                            <div class="time">
                                <?php echo $a['fecha']; ?>
                            </div>

                        </div>

                    <?php } ?>

                <?php } else { ?>

                    <div class="empty">
                        No hay actividad reciente.
                    </div>

                <?php } ?>

            </div>

        </div>

        <!-- TABLA -->

        <div class="panel card">

            <h3>Evaluaciones recientes</h3>
            <div class="sub">Últimas evaluaciones registradas</div>

            <table>

                <tr>
                    <th>Empleado</th>
                    <th>Comentario</th>
                    <th>Calificación</th>
                </tr>

                <?php if($tabla && mysqli_num_rows($tabla) > 0){ ?>

                    <?php while($t = mysqli_fetch_assoc($tabla)){ ?>

                        <tr>

                            <td>
                                EMP-<?php echo $t['id_empleado']; ?>
                            </td>

                            <td>
                                <?php echo substr($t['comentario'],0,25); ?>...
                            </td>

                            <td class="score">
                                <?php echo $t['calificacion']; ?>%
                            </td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="3" class="empty">
                            No hay evaluaciones.
                        </td>
                    </tr>

                <?php } ?>

            </table>

        </div>

    </section>

</div>

<!-- CHARTS -->

<script>

// BARRAS

new Chart(document.getElementById('barChart'), {

    type: 'bar',

    data: {

        labels: [
            'Usuarios',
            'Evaluaciones',
            'Promedio',
            'Reportes'
        ],

        datasets: [{

            label: 'Sistema Evalia',

            data: [
                <?php echo $usuarios; ?>,
                <?php echo $evaluaciones; ?>,
                <?php echo $promedio; ?>,
                <?php echo $reportes; ?>
            ],

            borderRadius: 12,

            backgroundColor: [
                '#10b981',
                '#3b82f6',
                '#f59e0b',
                '#ef4444'
            ]

        }]
    },

    options: {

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
                ticks:{
                    color:'#356859'
                },
                grid:{
                    color:'rgba(0,0,0,.05)'
                }
            },

            x:{
                ticks:{
                    color:'#356859'
                },
                grid:{
                    display:false
                }
            }

        }

    }

});

// DONA

new Chart(document.getElementById('pieChart'), {

    type: 'doughnut',

    data: {

        labels: [
            'Usuarios',
            'Evaluaciones',
            'Reportes'
        ],

        datasets: [{

            data: [
                <?php echo $usuarios; ?>,
                <?php echo $evaluaciones; ?>,
                <?php echo $reportes; ?>
            ],

            backgroundColor: [
                '#10b981',
                '#3b82f6',
                '#f59e0b'
            ],

            borderColor:'#ffffff',
            borderWidth:5,
            hoverOffset:15

        }]
    },

    options: {

        responsive:true,
        maintainAspectRatio:false,

        cutout:'62%',

        plugins:{

            legend:{

                position:'bottom',

                labels:{
                    padding:20,
                    color:'#184737',
                    font:{
                        size:14,
                        weight:'600'
                    }
                }

            }

        }

    }

});

</script>

</body>
</html>