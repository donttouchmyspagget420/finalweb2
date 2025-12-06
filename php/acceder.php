<?php
session_start();
include_once("../componentes/conf/conf.php");

if (!isset($_POST['correo'], $_POST['clave'])) {
  header("Location: ../paginas/acceder.php?msg=correo y clave son obligatarios");
  die;
}

$correo = $_POST['correo'];
$clave = $_POST['clave'];
$hash;
$id;

$consulta = "SELECT clave FROM usuarios WHERE correo = ?";

$resulto = $con->prepare($consulta);

$resulto->bind_param("s", $correo);

$resulto->execute();


$resulto->bind_result($hash);
$resulto->fetch();

if ($hash == null) {
  header("Location: ../paginas/acceder.php?msg=no hay este usuario");
  $resulto->close();
  die;
}

if (!(password_verify($clave, $hash))) {
  header("Location: ../paginas/acceder.php?msg=clave es incorrecto");
  $resulto->close();
  die;
}

$_SESSION['correo'] = $correo;
$resulto->close();

header("Location: ../paginas/acceder.php?msg=lograste a acceder a tu cuenta");
die;
