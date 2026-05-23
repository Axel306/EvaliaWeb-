<?php
session_start();
include("php/conexion.php");

/* =========================
   TOTALES
========================= */

$total = 0;
$activas = 0;
$finalizadas = 0;
$archivadas = 0;

$qTotal = mysqli_query($conexion,"
    SELECT COUNT(*) total
    FROM evaluaciones
");

if($qTotal){
    $total = mysqli_fetch_assoc($qTotal)['total'];
}

$qActivas = mysqli_query($conexion,"
    SELECT COUNT(*) total
    FROM evaluaciones
    WHERE estado='activa'
");

if($qActivas){
    $activas = mysqli_fetch_assoc($qActivas)['total'];
}

$qFinalizadas = mysqli_query($conexion,"
    SELECT COUNT(*) total
    FROM evaluaciones
    WHERE estado='finalizada'
");

if($qFinalizadas){
    $finalizadas = mysqli_fetch_assoc($qFinalizadas)['total'];
}

$qArchivadas = mysqli_query($conexion,"
    SELECT COUNT(*) total
    FROM evaluaciones
    WHERE estado='archivada'
");

if($qArchivadas){
    $archivadas = mysqli_fetch_assoc($qArchivadas)['total'];
}

/* =========================
   EVALUACIONES
========================= */

$evaluaciones = mysqli_query($conexion,"
    SELECT *
    FROM evaluaciones
    ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html lang="es">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Evaluaciones | Evalia</title>

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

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

    min-height:100vh;
    color:#12372b;
}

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

/* HEADER */

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;

    margin-bottom:30px;
}

.small{
    color:#6e8f81;
    font-size:13px;
    letter-spacing:2px;
    margin-bottom:10px;
}

.header h1{
    font-size:60px;
    line-height:1;
    margin-bottom:12px;
}

.header h1 span{
    color:#10b981;
}

.desc{
    color:#557466;
    max-width:650px;
    line-height:1.6;
}

.actions{
    display:flex;
    gap:12px;
}

.btn{
    border:none;
    padding:14px 22px;
    border-radius:100px;
    cursor:pointer;

    font-weight:600;
    transition:.2s;
    text-decoration:none;
}

.btn:hover{
    transform:translateY(-2px);
}

.btn-light{
    background:white;
    color:#184737;
}

.btn-dark{
    background:#083d2d;
    color:#d9ffe7;
}

/* TABS */

.tabs{
    display:flex;
    gap:25px;
    margin-bottom:30px;
    flex-wrap:wrap;
}

.tab{
    background:white;
    padding:12px 18px;
    border-radius:100px;
    font-size:14px;
    font-weight:600;

    box-shadow:0 5px 15px rgba(0,0,0,.05);
}

.tab.active{
    background:#083d2d;
    color:#d9ffe7;
}

/* GRID */

.grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:24px;
}

/* CARD */

.card{
    background:rgba(255,255,255,.65);

    backdrop-filter:blur(18px);

    border-radius:28px;

    padding:24px;

    border:1px solid rgba(255,255,255,.8);

    box-shadow:0 10px 25px rgba(0,0,0,.05);

    transition:.3s;
}

.card:hover{
    transform:translateY(-5px);
}

.card.featured{
    background:linear-gradient(135deg,#083d2d,#0b5a41);
    color:white;
}

.estado{
    display:inline-block;

    padding:6px 14px;
    border-radius:100px;

    font-size:11px;
    font-weight:700;

    margin-bottom:18px;
}

.activa{
    background:#dcfce7;
    color:#166534;
}

.finalizada{
    background:#dbeafe;
    color:#1d4ed8;
}

.archivada{
    background:#f3f4f6;
    color:#374151;
}

.featured .estado{
    background:rgba(255,255,255,.15);
    color:white;
}

.card h3{
    font-size:28px;
    margin-bottom:10px;
}

.card p{
    font-size:14px;
    line-height:1.6;
    opacity:.85;

    margin-bottom:25px;
}

/* PROGRESS */

.progress-title{
    font-size:13px;
    margin-bottom:8px;
}

.progress{
    width:100%;
    height:10px;

    background:rgba(255,255,255,.2);

    border-radius:20px;
    overflow:hidden;

    margin-bottom:12px;
}

.progress-light{
    background:#d7f7e3;
}

.bar{
    height:100%;
    border-radius:20px;
    background:#34d399;
}

/* FOOTER */

.card-footer{
    display:flex;
    justify-content:space-between;
    align-items:center;

    font-size:13px;
    margin-top:12px;
}

.time{
    opacity:.7;
}

/* EMPTY */

.empty{
    grid-column:1/4;

    background:white;
    padding:40px;
    border-radius:30px;

    text-align:center;

    color:#6b8f7e;

    font-size:18px;
}

/* RESPONSIVE */

@media(max-width:1100px){

    .grid{
        grid-template-columns:1fr 1fr;
    }

}

@media(max-width:800px){

    .grid{
        grid-template-columns:1fr;
    }

    .header{
        flex-direction:column;
        align-items:flex-start;
        gap:20px;
    }

    .menu{
        display:none;
    }

    .header h1{
        font-size:42px;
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
            <a href="eva.php" class="active">Evaluaciones</a>
            <a href="estadisticas.php">Estadísticas</a>
            <a href="reportes.php">Reportes</a>
        </div>

        <div class="avatar">AD</div>

    </nav>

    <!-- HEADER -->

    <section class="header">

        <div>

            <div class="small">
                — BIBLIOTECA
            </div>

            <h1>
                Tus <span>evaluaciones</span>
            </h1>

            <div class="desc">
                Diseña, administra y monitorea evaluaciones de manera moderna y profesional dentro de Evalia.
            </div>

        </div>

        <div class="actions">

            <a href="#" class="btn btn-light">
                📄 Plantillas
            </a>

            <a href="editar_encuesta.php" class="btn btn-dark">
                + Nueva evaluación
            </a>

        </div>

    </section>

    <!-- TABS -->

    <section class="tabs">

        <div class="tab active">
            Activas (<?php echo $activas; ?>)
        </div>

        <div class="tab">
            Finalizadas (<?php echo $finalizadas; ?>)
        </div>

        <div class="tab">
            Archivadas (<?php echo $archivadas; ?>)
        </div>

        <div class="tab">
            Total (<?php echo $total; ?>)
        </div>

    </section>

    <!-- GRID -->

    <section class="grid">

<?php if($evaluaciones && mysqli_num_rows($evaluaciones) > 0){ ?>

<?php
$i = 0;

while($e = mysqli_fetch_assoc($evaluaciones)){

$i++;

$estado = $e['estado'] ?? 'activa';
?>

<div class="card <?php echo $i == 1 ? 'featured' : ''; ?>">

    <div class="estado <?php echo $estado; ?>">
        <?php echo strtoupper($estado); ?>
    </div>

    <h3>
        Empleado #<?php echo $e['id_empleado']; ?>
    </h3>

    <p>
        <?php echo $e['comentario']; ?>
    </p>

    <div class="progress-title">
        Calificación
    </div>

    <div class="progress <?php echo $i == 1 ? '' : 'progress-light'; ?>">

        <div class="bar"
             style="width:<?php echo $e['calificacion']; ?>%">
        </div>

    </div>

    <div class="card-footer">

        <div>
            ⭐ <?php echo $e['calificacion']; ?>/100
        </div>

        <div class="time">
            📅 <?php echo $e['fecha']; ?>
        </div>

    </div>

</div>

<?php } ?>

<?php } else { ?>

<div class="empty">
    ⚠️ No hay evaluaciones registradas
</div>

<?php } ?>

    </section>

</div>

</body>
</html>