<?php

$conexion = mysqli_connect("localhost", "root", "", "pollo_roberto");

$id = $_GET['id'];

$sql = "UPDATE mensajes SET eliminado = 1 WHERE id='$id'";

mysqli_query($conexion, $sql);

header("Location: ver_mensaje.php");

?>