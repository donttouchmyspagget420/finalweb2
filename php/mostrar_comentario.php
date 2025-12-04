<?php
session_start();
include_once("../componentes/conf/conf.php");

$array;
$consulta = "SELECT id_usuario,clasificacion,comentario FROM comentarios WHERE id_producto = ?";

$resulto = $con->prepare($consulta);

$resulto->bind_param("i", $id);

$resulto->execute();

$resulto->bind_result($array);

$resulto->fetch();

$resulto->close();

if (!$array == null) {
  while ($fila = mysqli_fetch_array($array)) {
    $id_usuario = $fila['id_usuario'];
    $clasificacion = $fila['clasificacion'];
    $comentario = htmlspecialchars($fila['comentario']);
    $nombre;
    $correo;

    $consulta = "SELECT nombre,correo from usuarios WHERE id_usuario = ?";

    $resulto = $con->prepare($consulta);

    $resulto->bind_param("i", $id_usuario);

    $resulto->execute();

    $resulto->bind_result($nombre, $correo);

    $resulto->fetch();

    $resulto->close();

    $nombre = htmlspecialchars($nombre);
    $correo = htmlspecialchars($correo);

    $estrellas = str_repeat("*", $clasificacion);

    $html = "
  <h4>$nombre</h4>
  <h5>$correo</h5>
  <p>$estrellas</p>
  <p>$comentario</p>
  ";

    echo $html;
  }
}
