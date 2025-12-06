<?php
include_once("../componentes/conf/conf.php");

if (!(isset($_GET['id_comentario'], $_GET['id_producto']))) {
  header("Location: ../paginas/single product.php?msg=todos cajas son obligatorios");
  die;
}

$id_comentario = $_GET['id_comentario'];
$id_producto = $_GET['id_producto'];

$consulta = "DELETE FROM comentarios WHERE id_comentario = ?";

$resulto = $con->prepare($consulta);

$resulto->bind_param("i", $id_comentario);

$resulto->execute();

$resulto->close();

header("Location: ../paginas/single product.php?id=$id_producto");
die;
