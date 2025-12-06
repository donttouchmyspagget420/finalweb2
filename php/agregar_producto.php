<?php
include_once("../componentes/conf/conf.php");

if (!(isset($_POST['nombre'], $_POST['descripcion'], $_POST['cantidad'], $_POST['precio'], $_FILES['imagen']['name']))) {
  header("Location: ../paginas/productos.php?msg=todos cajas son obligatarios");
  die;
}

$nombre = $_POST['nombre'];
$descripcion = $_POST['descripcion'];
$cantidad = $_POST['cantidad'];
$precio = $_POST['precio'];

$nombre_imagen = "../imgs/" . $_FILES['imagen']['name'];

$nombre_tmp = $_FILES['imagen']['tmp_name'];

move_uploaded_file($nombre_tmp, $nombre_imagen);

$consulta = "INSERT INTO productos(nombre, descripcion, cantidad, imagen, precio) VALUES (?,?,?,?,?)";

$resulto = $con->prepare($consulta);

$resulto->bind_param("ssisi", $nombre, $descripcion, $cantidad, $nombre_imagen, $precio);

$resulto->execute();

$resulto->close();

header("Location: ../paginas/productos.php?msg=lograste a agragar un producto");
die;
