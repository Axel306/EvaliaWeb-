<?php
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $codigo_ingresado = $_POST["codigo"];

    if ($codigo_ingresado == $_SESSION["codigo"]) {

        $_SESSION["usuario"] = $_SESSION["usuario_temp"];

        // limpiar
        unset($_SESSION["codigo"]);
        unset($_SESSION["usuario_temp"]);

        header("Location: dashboard.php");
        exit;

    } else {
        $error = "Código incorrecto";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Verificación</title>

<style>
body {
    font-family: Arial;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    background:#f5f5f5;
}

.box {
    background:white;
    padding:30px;
    border-radius:10px;
    text-align:center;
    box-shadow:0 0 10px rgba(0,0,0,0.2);
}

input {
    padding:10px;
    width:200px;
    margin-bottom:15px;
}

button {
    padding:10px;
    width:100%;
}
.error {
    color:red;
}
</style>
</head>

<body>

<div class="box">
    <h2>Verificación</h2>
    <p>Te enviamos un código a tu correo</p>

    <?php if ($error != ""): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="codigo" placeholder="Ingresa el código" required>
        <button type="submit">Verificar</button>
    </form>
</div>

</body>
</html>