<?php
session_start();
include __DIR__ . "/php/conexion.php";

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
}

$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
$titulo = "";
$preguntas = [];

/* ==========================
   MODO EDICIÓN
========================== */
if ($id > 0) {

    $enc = $conexion->query("
        SELECT * FROM encuestas
        WHERE id = $id
    ");

    if ($enc && $enc->num_rows > 0) {
        $data = $enc->fetch_assoc();
        $titulo = $data["titulo"];
    }

    $res = $conexion->query("
        SELECT *
        FROM preguntas
        WHERE id_encuesta = $id
    ");

    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $preguntas[] = $row;
        }
    }
}

/* ==========================
   GUARDAR
========================== */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $titulo = trim($_POST["titulo"]);
    $titulo = $conexion->real_escape_string($titulo);

    $id_usuario = $_SESSION["usuario"]["id"];

    if ($id == 0) {

        $conexion->query("
            INSERT INTO encuestas
            (titulo,id_evaluador,fecha)
            VALUES
            ('$titulo','$id_usuario',NOW())
        ");

        $id = $conexion->insert_id;

    } else {

        $conexion->query("
            UPDATE encuestas
            SET titulo='$titulo'
            WHERE id=$id
        ");

        $conexion->query("
            DELETE FROM preguntas
            WHERE id_encuesta=$id
        ");
    }

    if (isset($_POST["pregunta"])) {

        foreach ($_POST["pregunta"] as $i => $p) {

            $p = trim($p);

            if ($p == "") continue;

            $op1 = $_POST["opcion1"][$i] ?? "";
            $op2 = $_POST["opcion2"][$i] ?? "";
            $op3 = $_POST["opcion3"][$i] ?? "";
            $op4 = $_POST["opcion4"][$i] ?? "";

            $p = $conexion->real_escape_string($p);
            $op1 = $conexion->real_escape_string($op1);
            $op2 = $conexion->real_escape_string($op2);
            $op3 = $conexion->real_escape_string($op3);
            $op4 = $conexion->real_escape_string($op4);

            $conexion->query("
                INSERT INTO preguntas
                (id_encuesta,pregunta,opcion1,opcion2,opcion3,opcion4)
                VALUES
                ('$id','$p','$op1','$op2','$op3','$op4')
            ");
        }
    }

    header("Location: evaluar.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Evalia | Crear Encuesta</title>

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Outfit',sans-serif;
    min-height:100vh;

    background:
    radial-gradient(circle at top left,#dff8e8 0%,transparent 30%),
    radial-gradient(circle at bottom right,#baf7d2 0%,transparent 30%),
    linear-gradient(135deg,#edfdf3,#d9f8e5);

    color:#12372b;
}

.hero{
    text-align:center;
    padding:50px 20px 20px;
}

.logo{
    width:90px;
    height:90px;
    margin:auto;
    border-radius:50%;

    background:linear-gradient(135deg,#10b981,#34d399);

    display:flex;
    justify-content:center;
    align-items:center;

    color:white;
    font-size:38px;
    font-weight:800;

    box-shadow:0 15px 30px rgba(16,185,129,.25);
}

.hero h1{
    font-size:52px;
    margin-top:20px;
}

.hero span{
    color:#10b981;
}

.hero p{
    margin-top:10px;
    color:#5c7b6e;
}

.container{
    max-width:1000px;
    margin:auto;
    padding:20px;
}

.card{
    background:rgba(255,255,255,.60);
    backdrop-filter:blur(20px);

    border:1px solid rgba(255,255,255,.7);

    border-radius:35px;

    padding:35px;

    box-shadow:0 15px 40px rgba(0,0,0,.06);
}

label{
    display:block;
    font-weight:600;
    margin-bottom:8px;
}

input{
    width:100%;
    border:none;
    outline:none;

    padding:16px;
    border-radius:16px;

    margin-bottom:15px;

    border:1px solid #d6e8de;
    background:white;

    font-size:15px;
    transition:.25s;
}

input:focus{
    border-color:#10b981;
    box-shadow:0 0 0 4px rgba(16,185,129,.15);
}

.pregunta-box{
    background:white;
    border-radius:28px;

    padding:25px;
    margin-top:20px;

    border:1px solid rgba(0,0,0,.06);

    transition:.3s;
}

.pregunta-box:hover{
    transform:translateY(-4px);
}

.pregunta-title{
    font-size:20px;
    font-weight:700;
    margin-bottom:15px;
    color:#0f5132;
}

.btns{
    display:flex;
    gap:15px;
    flex-wrap:wrap;
    margin-top:30px;
}

button,a{
    border:none;
    text-decoration:none;
    cursor:pointer;

    font-family:'Outfit';
    transition:.25s;
}

.btn{
    padding:15px 25px;
    border-radius:100px;
    font-weight:600;
    font-size:15px;
}

.btn-add{
    background:#10b981;
    color:white;
}

.btn-save{
    background:#083d2d;
    color:white;
}

.btn-home{
    background:#2563eb;
    color:white;
}

.btn-evaluar{
    background:#8b5cf6;
    color:white;
}

.btn-cancel{
    background:#ef4444;
    color:white;
}

.btn:hover{
    transform:translateY(-3px);
}

.eliminar{
    width:100%;
    margin-top:10px;
    background:#fee2e2;
    color:#dc2626;
    padding:14px;
    border-radius:14px;
    font-weight:700;
}

.eliminar:hover{
    background:#fecaca;
}

@media(max-width:700px){

    .hero h1{
        font-size:38px;
    }

    .card{
        padding:25px;
    }

    .btns{
        flex-direction:column;
    }
}

</style>
</head>
<body>

<div class="hero">

    <div class="logo">E</div>

    <h1>
        <?= ($id == 0)
            ? 'Crear <span>Encuesta</span>'
            : 'Editar <span>Encuesta</span>' ?>
    </h1>

    <p>
        Diseña evaluaciones modernas y profesionales en Evalia 🚀
    </p>

</div>

<div class="container">

<div class="card">

<form method="POST">

<label>Título de la encuesta</label>

<input
type="text"
name="titulo"
required
placeholder="Ejemplo: Evaluación de desempeño"
value="<?= htmlspecialchars($titulo) ?>">

<div id="contenedor">

<?php if(count($preguntas) > 0): ?>

<?php foreach($preguntas as $index => $p): ?>

<div class="pregunta-box">

<div class="pregunta-title">
Pregunta <?= $index + 1 ?>
</div>

<input
name="pregunta[]"
placeholder="Escribe tu pregunta"
value="<?= htmlspecialchars($p["pregunta"]) ?>">

<input
name="opcion1[]"
placeholder="Opción 1"
value="<?= htmlspecialchars($p["opcion1"]) ?>">

<input
name="opcion2[]"
placeholder="Opción 2"
value="<?= htmlspecialchars($p["opcion2"]) ?>">

<input
name="opcion3[]"
placeholder="Opción 3"
value="<?= htmlspecialchars($p["opcion3"]) ?>">

<input
name="opcion4[]"
placeholder="Opción 4"
value="<?= htmlspecialchars($p["opcion4"]) ?>">

<button
type="button"
class="eliminar"
onclick="eliminar(this)">
🗑 Eliminar pregunta
</button>

</div>

<?php endforeach; ?>

<?php else: ?>

<div class="pregunta-box">

<div class="pregunta-title">
Pregunta 1
</div>

<input name="pregunta[]" placeholder="Escribe tu pregunta">

<input name="opcion1[]" placeholder="Opción 1">
<input name="opcion2[]" placeholder="Opción 2">
<input name="opcion3[]" placeholder="Opción 3">
<input name="opcion4[]" placeholder="Opción 4">

</div>

<?php endif; ?>

</div>

<div class="btns">

<button
type="button"
onclick="agregar()"
class="btn btn-add">
➕ Agregar pregunta
</button>

<button
type="submit"
class="btn btn-save">
💾 Guardar encuesta
</button>

<a href="index.php" class="btn btn-home">
🏠 Inicio
</a>

<a href="evaluar.php" class="btn btn-evaluar">
📋 Evaluaciones
</a>

<a href="javascript:history.back()"
class="btn btn-cancel">
❌ Regresar
</a>

</div>

</form>

</div>
</div>

<script>

function renumerar() {

    let preguntas =
    document.querySelectorAll('.pregunta-box');

    preguntas.forEach((item,index)=>{

        item.querySelector('.pregunta-title')
        .innerHTML =
        `Pregunta ${index + 1}`;
    });
}

function agregar(){

    let div =
    document.createElement("div");

    div.classList.add("pregunta-box");

    div.innerHTML = `

        <div class="pregunta-title">
            Nueva pregunta
        </div>

        <input
        name="pregunta[]"
        placeholder="Escribe tu pregunta">

        <input
        name="opcion1[]"
        placeholder="Opción 1">

        <input
        name="opcion2[]"
        placeholder="Opción 2">

        <input
        name="opcion3[]"
        placeholder="Opción 3">

        <input
        name="opcion4[]"
        placeholder="Opción 4">

        <button
        type="button"
        class="eliminar"
        onclick="eliminar(this)">
        🗑 Eliminar pregunta
        </button>
    `;

    document
    .getElementById("contenedor")
    .appendChild(div);

    renumerar();
}

function eliminar(btn){

    if(confirm("¿Eliminar esta pregunta?")){

        btn.parentElement.remove();

        renumerar();
    }
}

</script>

</body>
</html>