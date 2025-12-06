<?php
session_start();
include_once("../componentes/conf/conf.php");

$correo = $_SESSION['correo'];

if (!(isset($_POST['pasado'], $_POST['futuro']))) {
  header("Location: ../paginas/main.php?msg=todos cajas son obligatarios");
  die;
}

$pasado = $_POST['pasado'];
$futuro = $_POST['futuro'];
$hash;

$consulta = "SELECT clave FROM usuarios WHERE correo = ?";

$resulto = $con->prepare($consulta);

$resulto->bind_param("s", $correo);

$resulto->execute();

$resulto->bind_result($hash);
$resulto->fetch();

$resulto->close();

if (!(password_verify($pasado, $hash))) {
  header("Location: ../componentes/cambiar_clave_front.php?msg=clave is incorrecto");
  die;
}

$hash = password_hash($futuro, PASSWORD_DEFAULT);

$consulta = "UPDATE usuarios SET clave = ? WHERE correo = ?";
$resulto = $con->prepare($consulta);

$resulto->bind_param("ss", $hash, $correo);

$resulto->execute();
$resulto->close();

header("Location: ../paginas/main.php?msg=lograste a cambiar la clave");
die;
