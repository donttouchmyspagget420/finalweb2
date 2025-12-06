<?php
include_once("../componentes/header.php");
?>

<?php
if (isset($_GET['msg'])) {
  $msg = $_GET['msg'];
  if (strcmp($msg, "todos cajas son obligatarios") === 0) {
    echo "<div class='alert alert-warning' role='alert'>
    $msg
</div>";
  }
  if (strcmp($msg, "lograste a agregar un producto") === 0) {
    echo "<div class='alert alert-success' role='alert'>
    $msg
</div>";
  }
  if (strcmp($msg, "lograste a modificar el producto") === 0) {
    echo "<div class='alert alert-success' role='alert'>
    $msg
</div>";
  }
  if (strcmp($msg, "no hay este producto") === 0) {
    echo "<div class='alert alert-warning' role='alert'>
    $msg
</div>";
  }
  if (strcmp($msg, "lograste a eliminar el producto") === 0) {
    echo "<div class='alert alert-success' role='alert'>
    $msg
</div>";
  }
}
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
