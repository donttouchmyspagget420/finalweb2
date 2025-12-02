<?php
session_start();
include_once("../componentes/conf/conf.php");

if (!isset($_POST['correo'], $_POST['clave'])) {
  header("Location: ../paginas/acceder.php?msg=no hay bastante variables");
  die;
}

$correo = $_POST['correo'];
$clave = $_POST['clave'];
$hash;
$id;

$consulta = "SELECT id_usuario,clave FROM usuarios WHERE correo = ?";

$resulto = $con->prepare($consulta);

$resulto->bind_param("s", $correo);

if (!($resulto->execute())) {
  header("Location: ../paginas/acceder.php?msg=no hay este usuario");
  $resulto->close();
  die;
}

$resulto->bind_result($id, $hash);
$resulto->fetch();


if (!(password_verify($clave, $hash))) {
  header("Location: ../paginas/acceder.php?msg=clave es incorrecto");
  $resulto->close();
  die;
}

$_SESSION["id"] = $id;
$resulto->close();

header("Location: ../paginas/acceder.php?msg=success");
die;
