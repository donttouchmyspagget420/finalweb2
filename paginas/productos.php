<?php
include_once("../componentes/header.php");
?>

<!-- Sección Productos -->
<section id="productos" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center bg-dark text-white py-3 mb-4">PRODUCTOS</h2>

    <div class="row g-4">
      <?php
      include_once("../php/productos_full.php");
      ?>
    </div>
</section>

<?php
include_once("../componentes/footer.php");
?>
