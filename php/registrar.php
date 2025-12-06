<?php
session_start();
include_once("../componentes/conf/conf.php");

if (!isset($_POST['nombre'], $_POST['correo'], $_POST['direccion'], $_POST['ciudad'], $_POST['pais'], $_POST['postal'], $_POST['clave'], $_POST['repetido'], $_POST['genero'])) {
  header("Location: ../paginas/registrarse.php?msg=todos cajas son obligatorios");
  die;
}

$genero = $_POST['genero'];
$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$direccion = $_POST['direccion'];
$ciudad = $_POST['ciudad'];
$pais = $_POST['pais'];
$postal = $_POST['postal'];
$clave = $_POST['clave'];
$clave_repetido = $_POST['repetido'];

if ($clave !== $clave_repetido) {
  header("Location: ../paginas/registrarse.php?msg=claves deben ser los mismos");
  die;
}

$clave = password_hash($clave, PASSWORD_DEFAULT);
$postal = password_hash($postal, PASSWORD_DEFAULT);
$direccion = password_hash($direccion, PASSWORD_DEFAULT);

$consulta = "INSERT INTO usuarios(correo, nombre, clave, direccion, ciudad, pais, genero, postal, id_rol) VALUES (?,?,?,?,?,?,?,?,1)";
$resulto = $con->prepare($consulta);

$resulto->bind_param(
  "ssssssss",
  $correo,
  $nombre,
  $clave,
  $direccion,
  $ciudad,
  $pais,
  $genero,
  $postal
);

$resulto->execute();
$resulto->close();
header("Location: ../paginas/registrarse.php?msg=lograste a crear una nueva cuenta");

$_SESSION['correo'] = $correo;

die;
