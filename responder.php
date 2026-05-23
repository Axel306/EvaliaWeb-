<?php
include __DIR__ . "/php/conexion.php";

$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;

// 🔥 OBTENER ENCUESTA
$result = $conexion->query("SELECT * FROM encuestas WHERE id = $id");

if (!$result || $result->num_rows == 0) {
    die("❌ Encuesta no encontrada");
}

$data = $result->fetch_assoc();
$titulo = $data["titulo"];

// 🔥 OBTENER PREGUNTAS DESDE TABLA (AQUÍ ESTÁ EL FIX)
$preguntas = $conexion->query("SELECT * FROM preguntas WHERE id_encuesta = $id");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title><?php echo htmlspecialchars($titulo); ?></title>

<style>
body {
    font-family: 'Segoe UI';
    background: #f4f6f3;
    padding: 30px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    width: 600px;
    margin: auto;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}

.pregunta {
    margin-bottom: 20px;
}

.opcion {
    display: block;
    margin-bottom: 5px;
}

button {
    background: #2e7d32;
    color: white;
    padding: 10px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}
</style>
</head>

<body>

<div class="card">

<h2><?php echo htmlspecialchars($titulo); ?></h2>

<?php if ($preguntas && $preguntas->num_rows > 0) { ?>

<form method="POST">

<?php while($p = $preguntas->fetch_assoc()){ ?>

<div class="pregunta">

<p><b><?php echo htmlspecialchars($p["pregunta"]); ?></b></p>

<?php if ($p["opcion1"] != "") { ?>
<label class="opcion">
<input type="radio" name="p<?php echo $p["id"]; ?>" value="<?php echo htmlspecialchars($p["opcion1"]); ?>">
<?php echo htmlspecialchars($p["opcion1"]); ?>
</label>
<?php } ?>

<?php if ($p["opcion2"] != "") { ?>
<label class="opcion">
<input type="radio" name="p<?php echo $p["id"]; ?>" value="<?php echo htmlspecialchars($p["opcion2"]); ?>">
<?php echo htmlspecialchars($p["opcion2"]); ?>
</label>
<?php } ?>

<?php if ($p["opcion3"] != "") { ?>
<label class="opcion">
<input type="radio" name="p<?php echo $p["id"]; ?>" value="<?php echo htmlspecialchars($p["opcion3"]); ?>">
<?php echo htmlspecialchars($p["opcion3"]); ?>
</label>
<?php } ?>

<?php if ($p["opcion4"] != "") { ?>
<label class="opcion">
<input type="radio" name="p<?php echo $p["id"]; ?>" value="<?php echo htmlspecialchars($p["opcion4"]); ?>">
<?php echo htmlspecialchars($p["opcion4"]); ?>
</label>
<?php } ?>

</div>

<?php } ?>

<button type="submit">Enviar</button>

</form>

<?php } else { ?>

<p>⚠️ Esta encuesta no tiene preguntas aún</p>

<?php } ?>

</div>

</body>
</html>