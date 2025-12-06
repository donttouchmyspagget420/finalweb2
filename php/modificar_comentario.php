<?php
include_once("../componentes/conf/conf.php");

if (!(isset($_POST['id_comentario'], $_POST['clasificacion'], $_POST['comentario']))) {
  header("Location: ../paginas/single product.php?msg=todos cajas son obligatorios");
  die;
}

$id_comentario = $_POST['id_comentario'];
$clasificacion = $_POST['clasificacion'];
$comentario = $_POST['comentario'];

$consulta = "UPDATE comentarios SET clasificacion = ?, comentario = ? WHERE id_comentario = ?";

$resulto = $con->prepare($consulta);

$resulto->bind_param("isi",  $clasificacion, $comentario, $id_comentario);

$resulto->execute();

$resulto->close();

header("Location: ../paginas/single product.php?id=$id_producto");
die;
