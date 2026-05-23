<?php
$conn = new mysqli("localhost", "root", "", "evalia");

if ($conn->connect_error) {
    die("Error de conexión");
}

$query = "SELECT id, id_empleado, calificacion, fecha 
          FROM evaluaciones 
          ORDER BY id DESC";

$resultado = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="es">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Retroalimentación - Evalia</title>

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Outfit',sans-serif;
    background:
    radial-gradient(circle at top left,#dff7e8,#c8f1d8 40%,#b6ebcb);
    min-height:100vh;
    color:#163c2d;
}

/* =========================
NAVBAR
========================= */

.navbar{
    width:92%;
    margin:20px auto;
    background:rgba(255,255,255,.55);
    backdrop-filter:blur(15px);
    border-radius:60px;
    padding:14px 25px;

    display:flex;
    justify-content:space-between;
    align-items:center;

    box-shadow:0 10px 25px rgba(0,0,0,.05);
}

.logo{
    display:flex;
    align-items:center;
    gap:10px;
    font-weight:700;
    font-size:20px;
}

.logo-circle{
    width:34px;
    height:34px;
    border-radius:50%;
    background:#18b56f;
    color:white;

    display:flex;
    align-items:center;
    justify-content:center;
}

.menu{
    display:flex;
    gap:12px;
}

.menu a{
    text-decoration:none;
    color:#194936;
    padding:10px 18px;
    border-radius:30px;
    transition:.2s;
    font-size:14px;
    font-weight:500;
}

.menu a:hover,
.menu .active{
    background:#0f3d2d;
    color:white;
}

.profile{
    width:45px;
    height:45px;
    border-radius:50%;
    background:#17b26a;
    color:white;

    display:flex;
    align-items:center;
    justify-content:center;

    font-weight:700;
}

/* =========================
CONTENIDO
========================= */

.container{
    width:92%;
    margin:auto;
}

.top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-top:30px;
    margin-bottom:25px;
}

.small{
    font-size:12px;
    letter-spacing:2px;
    color:#5e8572;
    margin-bottom:10px;
}

.title{
    font-size:58px;
    line-height:1;
    font-weight:800;
}

.title span{
    color:#1ac67d;
}

.desc{
    margin-top:15px;
    color:#4f7261;
    max-width:650px;
    line-height:1.6;
}

.btns{
    display:flex;
    gap:15px;
}

.btn{
    padding:14px 24px;
    border:none;
    border-radius:40px;
    font-weight:600;
    cursor:pointer;
    transition:.2s;
    text-decoration:none;
}

.btn:hover{
    transform:translateY(-2px);
}

.btn-light{
    background:white;
    color:#173c2d;
}

.btn-dark{
    background:#0f3d2d;
    color:white;
}

/* =========================
GRID
========================= */

.grid{
    display:grid;
    grid-template-columns:1.6fr .9fr;
    gap:25px;
}

/* =========================
COMENTARIOS
========================= */

.feed{
    display:flex;
    flex-direction:column;
    gap:22px;
}

.card{
    background:rgba(255,255,255,.55);
    backdrop-filter:blur(20px);
    border-radius:28px;
    padding:25px;

    border:1px solid rgba(255,255,255,.7);

    box-shadow:0 10px 25px rgba(0,0,0,.05);
}

.user{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:18px;
}

.left{
    display:flex;
    align-items:center;
    gap:15px;
}

.avatar{
    width:52px;
    height:52px;
    border-radius:50%;
    color:white;

    display:flex;
    align-items:center;
    justify-content:center;

    font-weight:700;
}

.orange{ background:#ff8b2b; }
.pink{ background:#ef5da8; }
.blue{ background:#7b61ff; }
.green{ background:#17b26a; }

.user h3{
    font-size:17px;
}

.user p{
    font-size:13px;
    color:#688675;
}

.time{
    font-size:13px;
    color:#6f8b7d;
}

.tag{
    display:inline-block;
    background:#c9f7df;
    color:#148653;
    padding:7px 14px;
    border-radius:20px;
    font-size:12px;
    margin-bottom:15px;
    font-weight:600;
}

.message{
    color:#355847;
    line-height:1.7;
    margin-bottom:20px;
}

.bottom-card{
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.reactions{
    display:flex;
    gap:15px;
    color:#597766;
    font-size:14px;
}

.reply{
    background:white;
    border:none;
    padding:10px 18px;
    border-radius:30px;
    cursor:pointer;
    font-weight:600;
}

/* =========================
SIDE PANEL
========================= */

.side{
    display:flex;
    flex-direction:column;
    gap:20px;
}

.panel{
    background:rgba(255,255,255,.55);
    backdrop-filter:blur(20px);

    border-radius:28px;
    padding:25px;

    border:1px solid rgba(255,255,255,.7);

    box-shadow:0 10px 25px rgba(0,0,0,.05);
}

.panel h2{
    margin-bottom:8px;
}

.panel p{
    color:#5f7e6e;
    margin-bottom:20px;
}

textarea{
    width:100%;
    height:140px;
    border:none;
    resize:none;
    border-radius:18px;
    padding:18px;
    font-family:'Outfit';
    background:#f4f7f5;
    margin-bottom:15px;
    outline:none;
}

select{
    width:100%;
    padding:14px;
    border:none;
    border-radius:15px;
    background:#f4f7f5;
    margin-bottom:15px;
    outline:none;
}

.publish{
    width:100%;
    padding:15px;
    border:none;
    border-radius:40px;
    background:#0f3d2d;
    color:white;
    font-weight:700;
    cursor:pointer;
}

.stats{
    display:grid;
    grid-template-columns:1fr 1fr 1fr;
    gap:15px;
    margin-top:20px;
}

.stat{
    background:white;
    border-radius:18px;
    padding:20px;
    text-align:center;
}

.stat h3{
    font-size:28px;
    margin-bottom:5px;
}

.stat p{
    margin:0;
    font-size:12px;
    letter-spacing:1px;
}

/* =========================
RESPONSIVE
========================= */

@media(max-width:1000px){

    .grid{
        grid-template-columns:1fr;
    }

    .menu{
        display:none;
    }

    .title{
        font-size:42px;
    }

    .top{
        flex-direction:column;
        align-items:flex-start;
        gap:20px;
    }

}

</style>

</head>

<body>

<!-- NAVBAR -->

<div class="navbar">

    <div class="logo">
        <div class="logo-circle">e</div>
        Evalia
    </div>

    <div class="menu">
        <a href="dashboard.php">Inicio</a>
        <a href="usuarios.php">Usuarios</a>
        <a href="eva.php">Evaluaciones</a>
        <a href="estadisticas.php">Estadísticas</a>
        <a class="active" href="retroalimentacion.php">Retroalim.</a>
    </div>

    <div class="profile">AD</div>

</div>

<!-- CONTENIDO -->

<div class="container">

    <div class="top">

        <div>

            <div class="small">
                — COMUNICACIÓN
            </div>

            <div class="title">
                Retroalim<span>entación</span>
            </div>

            <div class="desc">
                Espacio para comentarios, sugerencias y observaciones sobre las evaluaciones realizadas en Evalia.
            </div>

        </div>

        <div class="btns">

            <button class="btn btn-light">
                🔔 Suscripciones
            </button>

            <button class="btn btn-dark">
                + Nuevo mensaje
            </button>

        </div>

    </div>

    <div class="grid">

        <!-- FEED -->

        <div class="feed">

            <?php
            $colors = ['orange','pink','blue','green'];
            $i = 0;

            if($resultado && $resultado->num_rows > 0){

                while($fila = $resultado->fetch_assoc()){

                    $color = $colors[$i % 4];
                    $i++;
            ?>

            <div class="card">

                <div class="user">

                    <div class="left">

                        <div class="avatar <?php echo $color; ?>">
                            <?php echo strtoupper(substr("EMP".$fila['id_empleado'],0,2)); ?>
                        </div>

                        <div>
                            <h3>
                                Empleado <?php echo $fila['id_empleado']; ?>
                            </h3>

                            <p>
                                Evaluación registrada
                            </p>
                        </div>

                    </div>

                    <div class="time">
                        <?php echo $fila['fecha']; ?>
                    </div>

                </div>

                <div class="tag">
                    📘 Evaluación #<?php echo $fila['id']; ?>
                </div>

                <div class="message">

                    El empleado obtuvo una calificación de 
                    <strong><?php echo $fila['calificacion']; ?></strong>.
                    Se recomienda revisar el desempeño general y continuar monitoreando futuras evaluaciones para mejorar resultados.

                </div>

                <div class="bottom-card">

                    <div class="reactions">
                        👍 12
                        ❤️ 5
                        💡 3
                    </div>

                    <button class="reply">
                        💬 Responder
                    </button>

                </div>

            </div>

            <?php
                }
            } else {
            ?>

            <div class="card">
                No hay retroalimentaciones registradas.
            </div>

            <?php } ?>

        </div>

        <!-- PANEL DERECHO -->

        <div class="side">

            <div class="panel">

                <h2>Comparte tu voz</h2>

                <p>
                    ¿Qué piensas hoy?
                </p>

                <textarea placeholder="Escribe tu observación, sugerencia o comentario..."></textarea>

                <select>
                    <option>General</option>
                    <option>Sugerencia</option>
                    <option>Elogio</option>
                    <option>Incidencia</option>
                </select>

                <button class="publish">
                    📥 Publicar mensaje
                </button>

                <div class="stats">

                    <div class="stat">
                        <h3>156</h3>
                        <p>MENSAJES</p>
                    </div>

                    <div class="stat">
                        <h3>42</h3>
                        <p>AUTORES</p>
                    </div>

                    <div class="stat">
                        <h3>94%</h3>
                        <p>POSITIVAS</p>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>