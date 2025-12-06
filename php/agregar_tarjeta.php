<?php
session_start();
include_once("../componentes/conf/conf.php");

if (!(isset($_POST['numero'], $_POST['codigo'], $_POST['fecha']))) {
  header("Location: ../paginas/agregar_tarjeta_front.php?msg=todos cajas son obligatorios");
  die;
}

$numero = password_hash($_POST['numero'], PASSWORD_DEFAULT);
$codigo = password_hash($_POST['codigo'], PASSWORD_DEFAULT);
$fecha = password_hash($_POST['fecha'], PASSWORD_DEFAULT);
$correo = $_SESSION['correo'];

$consulta = "UPDATE usuarios SET numero_de_tarjeta = ?,fecha_de_tarjeta = ?,codigo_de_tarjeta = ? WHERE correo = ?";

$resulto = $con->prepare($consulta);

$resulto->bind_param("ssss", $numero, $codigo, $fecha, $correo);

$resulto->execute();
$resulto->close();

header("Location: ../paginas/agregar_tarjeta_front.php?msg=lograste a agregar una tarjeta");
die;
