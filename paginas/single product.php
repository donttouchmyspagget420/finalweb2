<?php
include_once("../componentes/header.php");
?>
<!-- CONTENIDO PRINCIPAL -->
<?php
include_once("../php/producto.php");
?>
<main class="flex-grow-1 py-4">
  <section id="single" class="container">
    <!-- Producto principal -->
    <div class="row align-items-center mb-5">
      <div class="col-md-6 text-center mb-4 mb-md-0">
        <?php
        echo "<img src='$imagen' alt='producto' class='img-fluid rounded shadow'>";
        ?>
      </div>
      <div class="col-md-6 text-center text-md-start">
        <?php
        echo "
        <h2 class='mb-3'>$nombre</h2>
        <p class='text-primary fs-4 mb-3'>$cantidad quedo</p>
        <p class='text-primary fs-4 mb-3'>$$precio dólares</p>"
        ?>
        <a class="btn btn-dark btn-lg" href="comprar_front.php">COMPRAR</a>
      </div>
    </div>

    <!-- Descripción -->
    <div class="text-center">
      <h3 class="mb-3">DESCRIPCIÓN DEL PRODUCTO</h3>
      <?php
      echo "
      <p class='mx-auto' style='max-width: 800px;'>
      $descripcion
      </p>"
      ?>
    </div>
  </section>
</main>

<?php
include_once("../componentes/footer.php");
?>
