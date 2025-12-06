<?php
include_once("../componentes/conf/conf.php");

if (!(isset($_GET['id']))) {
  header("Location: ../paginas/productos.php");
  die;
}

$id_producto = $_GET['id'];

$consulta = "DELETE FROM productos WHERE id_producto = ?";

$resulto = $con->prepare($consulta);

$resulto->bind_param("i", $id_producto);

$resulto->execute();

$resulto->close();

header("Location: ../paginas/productos.php");
die;
