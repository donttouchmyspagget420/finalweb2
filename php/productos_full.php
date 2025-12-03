<?php
include_once("../componentes/conf/conf.php");

$consulta = "SELECT imagen,nombre,id_producto FROM productos";

$resulto = mysqli_query($con, $consulta);

while ($fila = mysqli_fetch_array($resulto)) {
  $imagen = htmlspecialchars($fila['imagen']);
  $nombre = htmlspecialchars($fila['nombre']);
  $id = htmlspecialchars($fila['id_producto']);
  echo "
      <!-- Producto -->
      <div class='col-12 col-md-6 col-lg-4'>
        <div class='card h-100 shadow-sm'>
          <img src='$imagen' class='card-img-top' alt='$nombre'>
          <div class='card-body text-center'>
            <a class='btn btn-dark' href='../paginas/single product.php?id=$id'>Ver más</a>
          </div>
        </div>
</div>
";
}
