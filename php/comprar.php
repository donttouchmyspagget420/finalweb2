<?php
session_start();

include_once("../componentes/conf/conf.php");

if (!(isset($_GET['id']))) {
  header("Location: ../paginas/single product.php?msg=este producto no existe");
  die;
}

$id_producto = (int)$_GET['id'];

if ($_SESSION['correo'] == null) {
  header("Location: ../paginas/registrarse.php?msg=hay que ingresar para comprarlo");
  die;
}

$correo = $_SESSION['correo'];
$tarjeta;
$id_usuario;

$consulto = "SELECT id_usuario,numero_de_tarjeta FROM usuarios WHERE correo = ?";
$resulto = $con->prepare($consulto);

$resulto->bind_param("s", $correo);

$resulto->execute();

$resulto->bind_result($id_usuario, $tarjeta);
$resulto->fetch();

$resulto->close();

if ($tarjeta == null) {
  header("Location: ../paginas/agregar_tarjeta_front.php");
  die;
}

$precio;
$cantidad;

$consulto = "SELECT precio,cantidad FROM productos WHERE id_producto = ?";

$resulto = $con->prepare($consulto);

$resulto->bind_param("i", $id_producto);
$resulto->execute();

$resulto->bind_result($precio, $cantidad);

$resulto->fetch();
$resulto->close();

if ($precio == null) {
  header("Location: ../paginas/gracias.php?msg=este producto no existe");
  die;
}

$consulto = "INSERT INTO operaciones(id_producto, id_usuario, total) VALUES (?, ?, ?)";

$resulto = $con->prepare($consulto);

$resulto->bind_param("iii", $id_producto, $id_usuario, $precio);

$resulto->execute();
$resulto->close();

$cantidad = (int)$cantidad;

if ($cantidad <= 0) {
  header("Location: ../paginas/gracias.php?msg=no hay en stock");
  die;
}

$cantidad = $cantidad - 1;

$consulto = "UPDATE productos SET cantidad = ? WHERE id_producto = ?";

$resulto = $con->prepare($consulto);

$resulto->bind_param("ii", $cantidad, $id_producto);

$resulto->execute();

$resulto->close();

header("Location: ../paginas/gracias.php?msg=gracias por tu compra");
die;
