<?php
include_once("../componentes/conf/conf.php");

$consulta = "SELECT imagen,nombre,id_producto FROM productos";

$resulto = mysqli_query($con, $consulta);

while ($fila = mysqli_fetch_array($resulto)) {
  echo "
      <!-- Producto -->
      <div class='col-12 col-md-6 col-lg-4'>
        <div class='card h-100 shadow-sm'>
          <img src='$fila[imagen]' class='card-img-top' alt='$fila[nombre]'>
          <div class='card-body text-center'>
            <a class='btn btn-dark' href='../paginas/single product.php?id=$fila[id_producto]'>Ver más</a>
          </div>
        </div>
</div>
";
}
