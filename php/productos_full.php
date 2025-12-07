<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
include_once("../componentes/conf/conf.php");

$id_rol;
$del = "";
$mod = "";
$agregar = "<a class='btn btn-success' href='../paginas/agregar_producto_front.php'>Agregar producto</a>";

if (isset($_SESSION['correo'])) {
  $correo = $_SESSION['correo'];

  $consulta = "SELECT id_rol FROM usuarios WHERE correo = ?";

  $resulto = $con->prepare($consulta);

  $resulto->bind_param("s", $correo);

  $resulto->execute();

  $resulto->bind_result($id_rol);

  $resulto->fetch();

  $resulto->close();
}

$consulta = "SELECT imagen,nombre,id_producto FROM productos";

$resulto = mysqli_query($con, $consulta);

while ($fila = mysqli_fetch_array($resulto)) {
  $imagen = htmlspecialchars($fila['imagen']);
  $nombre = htmlspecialchars($fila['nombre']);
  $id = htmlspecialchars($fila['id_producto']);

  if ($id_rol == 2) {
    $del = "<a class='btn btn-danger' href='../php/eliminar_producto.php?id=$id'>Eliminar</a>";
    $mod = "<a class='btn btn-warning' href='../paginas/modificar_producto_front.php?id=$id'>Modificar</a>";
  }

  $html = "
      <!-- Producto -->
      <div class='col-12 col-md-6 col-lg-4'>
        <div class='card h-100 shadow-sm'>
          <img src='$imagen' class='card-img-top' alt='$nombre'>
          <div class='card-body text-center'>
            <a class='btn btn-dark' href='../paginas/single product.php?id=$id'>Ver más</a>
            $del
            $mod
          </div>
        </div>
</div>
";

  echo $html;
}

if ($id_rol == 2) {
  echo $agregar;
}
