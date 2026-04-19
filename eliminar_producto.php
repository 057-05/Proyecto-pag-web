<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: loginproducto.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: admin_productos.php");
    exit;
}

$conexion = mysqli_connect("localhost", "root", "", "pollo_roberto");
$id = intval($_GET['id']);

// Obtener imagen para borrarla del servidor
$resultado = mysqli_query($conexion, "SELECT imagen FROM productos WHERE id=$id");
if (mysqli_num_rows($resultado) === 0) {
    header("Location: admin_productos.php");
    exit;
}

$fila = mysqli_fetch_assoc($resultado);

// Eliminar de la BD
mysqli_query($conexion, "DELETE FROM productos WHERE id=$id");

// Borrar imagen del servidor si existe
if (!empty($fila['imagen']) && file_exists($fila['imagen'])) {
    unlink($fila['imagen']);
}

header("Location: admin_productos.php");
exit;
?>