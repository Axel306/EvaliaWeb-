<?php
session_start();
include __DIR__ . "/php/conexion.php";

/* VALIDAR SESION */
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
}

/* SOLO EVALUADOR */
if ($_SESSION["usuario"]["rol"] != "evaluador") {
    header("Location: dashboard.php");
    exit;
}

$id_usuario = intval($_SESSION["usuario"]["id"]);

/* OBTENER ENCUESTAS */
$sql = "SELECT * FROM encuestas
        WHERE id_evaluador = $id_usuario
        ORDER BY id DESC";

$encuestas = mysqli_query($conexion, $sql);

?>

<!DOCTYPE html>
<html lang="es">

<head>
<meta charset="UTF-8">
<title>Evaluaciones - Evalia</title>

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Caveat:wght@500;700&display=swap" rel="stylesheet">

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
    max-width:1400px;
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
    font-size:60px;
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
}

/* BOTONES */

.btns{
    display:flex;
    gap:12px;
}

.btn{
    padding:14px 22px;
    border:none;
    border-radius:100px;
    cursor:pointer;
    font-weight:600;
    text-decoration:none;
    transition:.2s;
    display:inline-block;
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

/* TABLA */

.panel{
    border-radius:32px;
    padding:30px;
}

.panel h3{
    font-size:24px;
    margin-bottom:5px;
}

.sub{
    color:#6b8f7e;
    margin-bottom:25px;
    font-size:14px;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th{
    text-align:left;
    padding:16px;
    color:#4a7a65;
    font-size:14px;
}

table td{
    padding:18px 16px;
    border-top:1px solid rgba(0,0,0,.06);
}

.link-box{
    width:100%;
    padding:12px;
    border-radius:12px;
    border:none;
    background:#f3fdf7;
    color:#0e3b2e;
}

.actions{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}

.empty{
    padding:30px;
    text-align:center;
    color:#6b8f7e;
}

@media(max-width:1000px){

    .hero{
        grid-template-columns:1fr;
    }

    .menu{
        display:none;
    }

    .greet h1{
        font-size:48px;
    }

    table{
        display:block;
        overflow:auto;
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
            <a href="dashboard.php">Inicio</a>
            <a href="usuarios.php">Usuarios</a>
            <a class="active" href="evaluar.php">Evaluaciones</a>
            <a href="reportes.php">Reportes</a>
            <a href="logout.php">Salir</a>
        </div>

        <div class="avatar">
            <?php echo strtoupper(substr($_SESSION["usuario"]["nombre"],0,1)); ?>
        </div>

    </nav>

    <!-- HERO -->

    <section class="hero">

        <div class="greet card">

            <div class="scribble">
                Panel de evaluaciones ✦
            </div>

            <h1>
                Gestiona tus<br>
                <span>encuestas</span>
            </h1>

            <p>
                Crea formularios modernos, comparte enlaces y revisa tus evaluaciones en tiempo real.
            </p>

            <div class="btns">

                <a href="editar_encuesta.php?id=0" class="btn btn-primary">
                    + Nueva encuesta
                </a>

                <a href="dashboard.php" class="btn btn-secondary">
                    Volver al inicio
                </a>

            </div>

        </div>

        <div class="quick">

            <small>RESUMEN</small>

            <h2>
                <?php echo mysqli_num_rows($encuestas); ?>
                encuestas 🚀
            </h2>

            <p>
                Todas tus evaluaciones creadas en un solo lugar.
            </p>

            <div class="mini-stats">

                <div class="mini">
                    <div class="n">
                        <?php echo mysqli_num_rows($encuestas); ?>
                    </div>

                    <div class="t">
                        ENCUESTAS
                    </div>
                </div>

                <div class="mini">
                    <div class="n">100%</div>

                    <div class="t">
                        ACTIVO
                    </div>
                </div>

            </div>

        </div>

    </section>

    <!-- TABLA -->

    <section class="panel card">

        <h3>Mis encuestas</h3>

        <div class="sub">
            Administra y comparte tus evaluaciones
        </div>

        <table>

            <tr>
                <th>Título</th>
                <th>Fecha</th>
                <th>Link</th>
                <th>Acciones</th>
            </tr>

            <?php if($encuestas && mysqli_num_rows($encuestas) > 0){ ?>

                <?php while($e = mysqli_fetch_assoc($encuestas)){ ?>

                    <?php
                    $link = "http://localhost/evalia/responder.php?id=".$e["id"];
                    ?>

                    <tr>

                        <td>
                            <?php echo htmlspecialchars($e["titulo"]); ?>
                        </td>

                        <td>
                            <?php echo $e["fecha"]; ?>
                        </td>

                        <td>
                            <input
                                type="text"
                                class="link-box"
                                value="<?php echo $link; ?>"
                                readonly
                            >
                        </td>

                        <td>

                            <div class="actions">

                                <a href="editar_encuesta.php?id=<?php echo $e["id"]; ?>" class="btn btn-primary">
                                    ✏️ Editar
                                </a>

                                <button onclick="copiarLink('<?php echo $link; ?>')" class="btn btn-secondary">
                                    📋 Copiar
                                </button>

                                <a href="<?php echo $link; ?>" target="_blank" class="btn btn-secondary">
                                    🔗 Abrir
                                </a>

                            </div>

                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>

                    <td colspan="4" class="empty">
                        ⚠️ No has creado encuestas todavía
                    </td>

                </tr>

            <?php } ?>

        </table>

    </section>

</div>

<script>

function copiarLink(link){

    navigator.clipboard.writeText(link);

    alert("Link copiado ✅");
}

</script>

</body>
</html>