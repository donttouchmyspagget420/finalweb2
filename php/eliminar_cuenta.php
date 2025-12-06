<?php
session_start();
include_once("../componentes/conf/conf.php");

$correo = $_SESSION['correo'];

$consulta = "DELETE FROM usuarios WHERE correo = ?";
$resulto = $con->prepare($consulta);

$resulto->bind_param("s", $correo);

$resulto->execute();
$resulto->close();
include_once("./quitar_cuenta.php");

header("Location: ../paginas/main.php?msg=lograste a eliminar tu cuenta");
die;
