<?php
session_start();

/* destruir sesión */
$_SESSION = [];
session_unset();
session_destroy();

/* eliminar caché */
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

/* mandar al login */
header("Location: login.php");
exit;
?>