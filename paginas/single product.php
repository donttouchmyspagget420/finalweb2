<?php
include_once("../componentes/header.php");
?>

<?php
if (isset($_GET['msg'])) {
  $msg = $_GET['msg'];
  if (strcmp($msg, "todos cajas son obligatorios") === 0) {
    echo "<div class='alert alert-warning' role='alert'>
    $msg
</div>";
  }
  if (strcmp($msg, "lograste a agregar un comentario") === 0) {
    echo "<div class='alert alert-success' role='alert'>
    $msg
</div>";
  }
  if (strcmp($msg, "este producto no existe") === 0) {
    echo "<div class='alert alert-warning' role='alert'>
    $msg
</div>";
  }
  if (strcmp($msg, "") === 0) {
    echo "<div class='alert alert-warning' role='alert'>
    $msg
</div>";
  }
}
?>

<!-- CONTENIDO PRINCIPAL -->
<?php
include_once("../php/producto.php");
?>
<main class="flex-grow-1 pt-5">
  <section id="single" class="container">
    <!-- Producto principal -->
    <div class="row align-items-center mb-5 mt-5">
      <div class="col-md-6 text-center mb-4 mb-md-0">
        <?php
        echo "<img src='$imagen' alt='$nombre' class='img-fluid rounded shadow'>";
        ?>
      </div>
      <div class="col-md-6 text-center text-md-start">
        <?php
        echo "
        <h2 class='mb-3'>$nombre</h2>
        <p class='text-primary fs-4 mb-3'>quedan $cantidad</p>
        <p class='text-primary fs-4 mb-3'>$$precio dólares</p>
        <a class='btn btn-dark btn-lg' href='../php/comprar.php?id=$id'>COMPRAR</a>
        "; ?>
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

    <!-- Comentarios -->
    <div class="container pt-5">
      <h3>COMENTARIOS</h3>

      <form action="../php/agregar_comentario.php" method="post">
        <input type="hidden" value="<?php echo $id ?>" name="id_producto">
        <div class="container flex">
          <input class="visually-hidden" type="radio" id="1" name="clasificacion" value="1" required><label for="1">*</label>
          <input class="visually-hidden" type="radio" id="2" name="clasificacion" value="2"><label for="2">*</label>
          <input class="visually-hidden" type="radio" id="3" name="clasificacion" value="3"><label for="3">*</label>
          <input class="visually-hidden" type="radio" id="4" name="clasificacion" value="4"><label for="4">*</label>
          <input class="visually-hidden" type="radio" id="5" name="clasificacion" value="5"><label for="5">*</label>
        </div>
        <div class="container">
          <textarea rows="5" cols="10" name="comentario" required placeholder="Escribi tu comentario"></textarea>
        </div>
        <div class="container">
          <input type="submit" value="Enviar">
        </div>
      </form>

      <?php
      include_once("../php/mostrar_comentario.php");
      ?>
    </div>
  </section>
</main>

<?php
include_once("../componentes/footer.php");
?>
