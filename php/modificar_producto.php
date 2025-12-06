<?php
include_once("../componentes/conf/conf.php");

if (!(isset($_POST['id_producto'], $_POST['nombre'], $_POST['descripcion'], $_POST['cantidad'], $_POST['precio']))) {
  header("Location: ../paginas/productos.php?msg=todos cajas son obligatarios");
  die;
}
$id_producto = $_POST['id_producto'];
$nombre = $_POST['nombre'];
$descripcion = $_POST['descripcion'];
$cantidad = $_POST['cantidad'];
$precio = $_POST['precio'];

$nombre_imagen = "../imgs/" . $_FILES['imagen']['name'];

$nombre_tmp = $_FILES['imagen']['tmp_name'];

move_uploaded_file($nombre_tmp, $nombre_imagen);

$consulta = "UPDATE productos SET nombre = ?, descripcion = ?, cantidad = ?, imagen = ?, precio = ? WHERE id_producto = ?";

$resulto = $con->prepare($consulta);

$resulto->bind_param("ssisii", $nombre, $descripcion, $cantidad, $nombre_imagen, $precio, $id_producto);

$resulto->execute();

$resulto->close();

header("Location: ../paginas/productos.php?msg=lograste a modificar el producto");
die;
