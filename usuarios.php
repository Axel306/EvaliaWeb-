<?php
session_start();

$conn = new mysqli("localhost", "root", "", "evalia");

// VALIDAR CONEXIÓN
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// =========================
// AGREGAR USUARIO
// =========================
if (isset($_POST['agregar'])) {

    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $password = $_POST['password'];
    $rol = $_POST['rol'];

    $sql = "INSERT INTO usuarios(nombre, correo, password, rol)
            VALUES('$nombre','$correo','$password','$rol')";

    $conn->query($sql);
}

// =========================
// ELIMINAR
// =========================
if (isset($_GET['eliminar'])) {

    $id = $_GET['eliminar'];

    $conn->query("DELETE FROM usuarios WHERE id = '$id'");
}

// =========================
// OBTENER USUARIOS
// =========================
$result = $conn->query("SELECT * FROM usuarios ORDER BY id DESC");

?>

<!DOCTYPE html>
<html lang="es">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Usuarios | Evalia</title>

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

/* APP */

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

    box-shadow:0 10px 40px rgba(0,0,0,.05);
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

    display:flex;
    align-items:center;
    justify-content:center;

    background:#10b981;

    color:white;
    font-weight:700;
}

/* HERO */

.hero{
    margin-bottom:24px;
}

.hero-card{
    background:rgba(255,255,255,.55);
    backdrop-filter:blur(20px);

    border:1px solid rgba(255,255,255,.7);

    border-radius:35px;

    padding:45px;

    box-shadow:0 10px 40px rgba(0,0,0,.05);
}

.scribble{
    font-family:'Caveat',cursive;
    font-size:24px;
    color:#10b981;
}

.hero-card h1{
    font-size:58px;
    line-height:1;

    margin:15px 0;
}

.hero-card span{
    background:linear-gradient(135deg,#10b981,#6ee7b7);

    -webkit-background-clip:text;
    color:transparent;
}

.hero-card p{
    color:#4a7a65;
    line-height:1.7;

    max-width:700px;
}

/* GRID */

.grid{
    display:grid;
    grid-template-columns:1.2fr .8fr;
    gap:24px;
}

/* CARD */

.card{
    background:rgba(255,255,255,.55);
    backdrop-filter:blur(20px);

    border:1px solid rgba(255,255,255,.7);

    border-radius:35px;

    padding:30px;

    box-shadow:0 10px 40px rgba(0,0,0,.05);
}

/* TITLES */

.title{
    display:flex;
    justify-content:space-between;
    align-items:center;

    margin-bottom:25px;
}

.title h2{
    font-size:28px;
}

.sub{
    color:#6b8f7e;
    font-size:14px;
    margin-top:5px;
}

/* FORM */

.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:15px;
}

.input-group{
    display:flex;
    flex-direction:column;
}

.input-group label{
    margin-bottom:8px;
    font-size:14px;
    font-weight:600;
}

input,
select{
    padding:14px 16px;

    border:none;
    outline:none;

    border-radius:16px;

    background:rgba(255,255,255,.8);

    border:1px solid rgba(0,0,0,.05);

    font-family:'Outfit',sans-serif;
    font-size:14px;
}

input:focus,
select:focus{
    border:1px solid #10b981;
}

.full{
    grid-column:1/3;
}

.btn{
    margin-top:20px;

    padding:15px 24px;

    border:none;
    border-radius:100px;

    background:#0e3b2e;
    color:#c6f5d7;

    font-weight:600;
    font-size:14px;

    cursor:pointer;
    transition:.2s;
}

.btn:hover{
    transform:translateY(-2px);
    background:#14503f;
}

/* STATS */

.stats{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:15px;
}

.stat{
    padding:22px;
    border-radius:24px;

    background:linear-gradient(135deg,#0e3b2e,#164d3c);

    color:white;
}

.stat h3{
    font-size:38px;
    margin-bottom:8px;
}

.stat p{
    color:#c6f5d7;
    font-size:13px;
}

/* TABLE */

.table-box{
    margin-top:24px;

    background:rgba(255,255,255,.55);
    backdrop-filter:blur(20px);

    border:1px solid rgba(255,255,255,.7);

    border-radius:35px;

    overflow:hidden;

    box-shadow:0 10px 40px rgba(0,0,0,.05);
}

.table-header{
    padding:30px;
}

.table-header h2{
    font-size:28px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    text-align:left;

    padding:18px 25px;

    background:#e8f7ef;

    color:#0e3b2e;
    font-size:14px;
}

td{
    padding:20px 25px;
    border-bottom:1px solid rgba(0,0,0,.05);
}

tr:hover{
    background:rgba(255,255,255,.4);
}

/* BADGES */

.rol{
    padding:7px 14px;
    border-radius:100px;

    color:white;
    font-size:12px;
    font-weight:600;
}

.admin{
    background:#2563eb;
}

.evaluador{
    background:#9333ea;
}

.empleado{
    background:#16a34a;
}

/* BUTTONS */

.actions{
    display:flex;
    gap:10px;
}

.delete-btn{
    padding:10px 16px;

    border:none;
    border-radius:12px;

    background:#ef4444;
    color:white;

    font-weight:600;

    cursor:pointer;
    transition:.2s;
}

.delete-btn:hover{
    background:#dc2626;
}

/* RESPONSIVE */

@media(max-width:1000px){

    .grid{
        grid-template-columns:1fr;
    }

    .form-grid{
        grid-template-columns:1fr;
    }

    .full{
        grid-column:auto;
    }

    .menu{
        display:none;
    }

    .hero-card h1{
        font-size:42px;
    }

    table{
        font-size:13px;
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
            <a class="active" href="usuarios.php">Usuarios</a>
            <a href="evaluar.php">Evaluaciones</a>
            <a href="reportes.php">Reportes</a>
            <a href="logout.php">Salir</a>
        </div>

        <div class="avatar">AD</div>

    </nav>

    <!-- HERO -->

    <section class="hero">

        <div class="hero-card">

            <div class="scribble">
                Gestión inteligente ✦
            </div>

            <h1>
                Panel de<br>
                <span>Usuarios</span>
            </h1>

            <p>
                Administra cuentas, permisos y accesos del sistema Evalia desde una interfaz moderna y organizada.
            </p>

        </div>

    </section>

    <!-- GRID -->

    <section class="grid">

        <!-- FORM -->

        <div class="card">

            <div class="title">
                <div>
                    <h2>Agregar usuario</h2>
                    <div class="sub">
                        Crea nuevos usuarios dentro del sistema
                    </div>
                </div>
            </div>

            <form method="POST">

                <div class="form-grid">

                    <div class="input-group">
                        <label>Nombre</label>
                        <input type="text" name="nombre" placeholder="Ingresa el nombre" required>
                    </div>

                    <div class="input-group">
                        <label>Correo</label>
                        <input type="email" name="correo" placeholder="correo@evalia.com" required>
                    </div>

                    <div class="input-group">
                        <label>Contraseña</label>
                        <input type="password" name="password" placeholder="********" required>
                    </div>

                    <div class="input-group">
                        <label>Rol</label>

                        <select name="rol" required>
                            <option value="">Selecciona un rol</option>
                            <option value="admin">Administrador</option>
                            <option value="evaluador">Evaluador</option>
                            <option value="empleado">Empleado</option>
                        </select>
                    </div>

                </div>

                <button type="submit" name="agregar" class="btn">
                    + Agregar usuario
                </button>

            </form>

        </div>

        <!-- STATS -->

        <div class="card">

            <div class="title">
                <div>
                    <h2>Resumen</h2>
                    <div class="sub">
                        Estadísticas rápidas del sistema
                    </div>
                </div>
            </div>

            <div class="stats">

                <div class="stat">
                    <h3>
                        <?php echo $result->num_rows; ?>
                    </h3>

                    <p>
                        Usuarios registrados
                    </p>
                </div>

                <div class="stat">
                    <h3>3</h3>

                    <p>
                        Tipos de roles
                    </p>
                </div>

                <div class="stat">
                    <h3>98%</h3>

                    <p>
                        Actividad del sistema
                    </p>
                </div>

                <div class="stat">
                    <h3>24h</h3>

                    <p>
                        Monitoreo activo
                    </p>
                </div>

            </div>

        </div>

    </section>

    <!-- TABLA -->

    <section class="table-box">

        <div class="table-header">

            <h2>Usuarios registrados</h2>

            <div class="sub">
                Lista completa de usuarios del sistema Evalia
            </div>

        </div>

        <table>

            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Acciones</th>
            </tr>

            <?php while($row = $result->fetch_assoc()) { ?>

            <tr>

                <td>
                    <?php echo $row['id']; ?>
                </td>

                <td>
                    <?php echo $row['nombre']; ?>
                </td>

                <td>
                    <?php echo $row['correo']; ?>
                </td>

                <td>

                    <span class="rol <?php echo $row['rol']; ?>">
                        <?php echo ucfirst($row['rol']); ?>
                    </span>

                </td>

                <td>

                    <div class="actions">

                        <a href="usuarios.php?eliminar=<?php echo $row['id']; ?>">

                            <button class="delete-btn">
                                Eliminar
                            </button>

                        </a>

                    </div>

                </td>

            </tr>

            <?php } ?>

        </table>

    </section>

</div>

</body>
</html>