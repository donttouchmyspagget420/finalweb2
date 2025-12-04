<?php
include_once("../componentes/conf/conf.php");
if (isset($_GET['id'])) {
  $id = (int)$_GET['id'];
} else {
  $id = 1;
}

$consulta = "SELECT nombre, descripcion, cantidad, imagen, precio FROM productos WHERE id_producto = ?";
$resulto = $con->prepare($consulta);

$resulto->bind_param("i", $id);

$resulto->execute();

$nombre;
$descripcion;
$cantidad;
$imagen;
$precio;

$resulto->bind_result($nombre, $descripcion, $cantidad, $imagen, $precio);
$resulto->fetch();

if ($nombre == null) {
  header("Location: ../paginas/single product.php");
  die;
}

$resulto->close();

$nombre = htmlspecialchars($nombre);
$descripcion = htmlspecialchars($descripcion);
$cantidad = htmlspecialchars($cantidad);
$imagen = htmlspecialchars($imagen);
$precio = htmlspecialchars($precio);
