<?php
session_start();
include "php/conexion.php";

// PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';
require 'phpmailer/src/Exception.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $correo = $_POST["correo"] ?? '';
    $pass = $_POST["password"] ?? '';

    if ($correo == '' || $pass == '') {
        $error = "Faltan datos";
    } else {

        $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE correo = ? AND password = ?");
        $stmt->bind_param("ss", $correo, $pass);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {

            $datos = $result->fetch_assoc();

            // 👉 SOLO OUTLOOK USA VERIFICACIÓN
            if (str_ends_with($correo, "@outlook.com")) {

                $codigo = rand(100000, 999999);

                $_SESSION["codigo"] = $codigo;
                $_SESSION["usuario_temp"] = $datos;
                $_SESSION["correo"] = $correo;

                $mail = new PHPMailer(true);

                try {
                    $mail->isSMTP();
                    $mail->Host = 'smtp.office365.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'ev4lia@outlook.com';
                    $mail->Password = 'lzxttcseoiyhpsek';
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;

                    $mail->setFrom('ev4lia@outlook.com', 'Evalia');
                    $mail->addAddress($correo);

                    $mail->isHTML(true);
                    $mail->Subject = 'Código de verificación - Evalia';
                    $mail->Body = "<h2>Tu código es:</h2><h1>$codigo</h1>";

                    $mail->send();

                    header("Location: verificar.php");
                    exit;

                } catch (Exception $e) {
                    // 👉 SI FALLA EL CORREO, NO TE BLOQUEA
                    echo "<script>
                        alert('No se pudo enviar el correo. Tu código es: $codigo');
                        window.location='verificar.php';
                    </script>";
                    exit;
                }

            } else {
                // 👉 USUARIOS EVALIA → ENTRAN DIRECTO
                $_SESSION["usuario"] = $datos;
                header("Location: dashboard.php");
                exit;
            }

        } else {
            $error = "Correo o contraseña incorrectos";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Login - Evalia</title>

<style>
body {
    margin: 0;
    font-family: Arial;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(-45deg, #97d0f1, #def0ad, #adf0d1, #80f1bd);
    background-size: 400% 400%;
    animation: gradientMove 10s ease infinite;
}

@keyframes gradientMove {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.login-box {
    display: flex;
    width: 700px;
    height: 350px;
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.lado-login {
    width: 50%;
    padding: 40px;
}

.lado-login h2 {
    margin-bottom: 20px;
}

input {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box;
}

.password-box {
    position: relative;
}

.toggle-password {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
}

button {
    width: 100%;
    padding: 10px;
    border: none;
    border-radius: 20px;
    color: white;
    font-weight: bold;
    cursor: pointer;
    background: linear-gradient(90deg, #84d3f3, #86e79b);
}

.error {
    color: red;
    margin-bottom: 10px;
}

.lado-img {
    width: 50%;
    background-image: url("img/logo.png");
    background-size: cover;
    background-position: center;
}
</style>
</head>

<body>

<div class="login-box">

<div class="lado-login">

<h2>Iniciar sesión</h2>

<?php if ($error != ""): ?>
<p class="error"><?php echo $error; ?></p>
<?php endif; ?>

<form method="POST">

<input type="email" name="correo" placeholder="Correo" required>

<div class="password-box">
<input type="password" name="password" id="password" placeholder="Contraseña" required>
<span class="toggle-password" onclick="verPassword()">👁</span>
</div>

<button type="submit">Entrar</button>

</form>

</div>

<div class="lado-img"></div>

</div>

<script>
function verPassword() {
    var input = document.getElementById("password");
    input.type = (input.type === "password") ? "text" : "password";
}
</script>

</body>
</html>