<?php
session_start();
include_once("../componentes/conf/conf.php");

if ($_SESSION['correo'] == null) {
  header("Location: ../paginas/registrarse.php?msg=tenes que tener cuenta para escribir un comentario");
  die;
}

if (!(isset($_POST['clasificacion'], $_POST['comentario'], $_POST['id_producto']))) {
  header("Location: ../paginas/single product.php?msg=todos cajas son obligatorios");
  die;
}

$correo = $_SESSION['correo'];
$clasificacion = $_POST['clasificacion'];
$comentario = $_POST['comentario'];
$id_producto = $_POST['id_producto'];
$id_usuario;

$consulta = "SELECT id_usuario FROM usuarios WHERE correo = ?";

$resulto = $con->prepare($consulta);

$resulto->bind_param("s", $correo);

$resulto->execute();

$resulto->bind_result($id_usuario);

$resulto->fetch();

$resulto->close();

$consulta = "INSERT INTO comentarios(id_usuario, id_producto, clasificacion, comentario) VALUES (?,?,?,?)";

$resulto = $con->prepare($consulta);

$resulto->bind_param("iiis", $id_usuario, $id_producto, $clasificacion, $comentario);

$resulto->execute();

$resulto->close();

header("Location: ../paginas/single product.php?msg=lograste a agregar un comentario");
die;
