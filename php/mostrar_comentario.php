<?php
include_once("../componentes/conf/conf.php");

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
$id_rol;
$correo = $_SESSION['correo'];

if ($correo != null) {
  $consulto = "SELECT id_rol FROM usuarios WHERE correo = ?";

  $resulto = $con->prepare($consulto);

  $resulto->bind_param("s", $correo);

  $resulto->execute();

  $resulto->bind_result($id_rol);

  $resulto->fetch();

  $resulto->close();
}

$consulta = "SELECT id_comentario,id_usuario,clasificacion,comentario FROM comentarios WHERE id_producto = ?";

$id_comentario;
$id_usuario;
$clasificacion;
$comentario;

$resulto = $con->prepare($consulta);

$resulto->bind_param("i", $id);

$resulto->execute();

$resulto->bind_result($id_comentario, $id_usuario, $clasificacion, $comentario);

$comentarios = [];

while ($resulto->fetch()) {
  $comentario = htmlspecialchars($comentario);
  $id_comentario = (int)htmlspecialchars($id_comentario);
  $id_usuario = (int)htmlspecialchars($id_usuario);
  $clasificacion = (int)htmlspecialchars($clasificacion);

  $comentarios[] = [
    "id_comentario" => $id_comentario,
    "id_usuario" => $id_usuario,
    "clasificacion" => $clasificacion,
    "comentario" => $comentario
  ];
}

$resulto->close();

foreach ($comentarios as $fila) {
  $nombre;
  $correo_usuario;
  $id_comentario = $fila["id_comentario"];
  $id_usuario = $fila["id_usuario"];
  $clasificacion = $fila["clasificacion"];
  $comentario = $fila["comentario"];

  $consulta = "SELECT nombre,correo from usuarios WHERE id_usuario = ?";

  $resulto = $con->prepare($consulta);

  $resulto->bind_param("i", $id_usuario);

  $resulto->execute();

  $resulto->bind_result($nombre, $correo_usuario);

  $resulto->fetch();

  $resulto->close();

  $nombre = htmlspecialchars($nombre);
  $correo = htmlspecialchars($correo);

  $estrellas = str_repeat("*", $clasificacion);

  $mod = "";
  $del = "";

  if ($correo === $correo_usuario) {
    $mod = "<a class='btn btn-warning' href='../paginas/modificar_comentario_front.php?id_comentario=$id_comentario&id_producto=$id'>Modificar</a>";
    $del = "<a class='btn btn-danger' href='../php/eliminar_comentario.php?id_comentario=$id_comentario&id_producto=$id'>Eliminar</a>";
  } elseif ($id_rol === 2) {
    $del = "<a class='btn btn-danger' href='../php/eliminar_comentario.php?id_comentario=$id_comentario&id_producto=$id'>Eliminar</a>";
  }


  $html = "
  <div class='container mt-5'>
  <h4>$nombre</h4>
  <h5>$correo_usuario</h5>
  <p>$estrellas</p>
  <p>$comentario</p>
  $mod
  $del 
  </div>
  ";

  echo $html;
}
