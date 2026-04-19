<?php
session_start();

// borrar datos de sesión
$_SESSION = [];

// destruir sesión
session_destroy();

// redirigir al login
header("Location: loginproducto.php");
exit();
?>