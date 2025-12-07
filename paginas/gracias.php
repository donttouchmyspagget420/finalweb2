<?php
include_once("../componentes/header.php");
?>

<main class="flex-grow-1 py-5">
  <section id="gracias" class="container">
    <?php
    if (isset($_GET['msg'])) {
      $msg = $_GET['msg'];
      if (strcmp($msg, "este producto no existe") === 0) {
        echo "<div class='alert alert-warning' role='alert'>
    $msg
</div>";
      }
      if (strcmp($msg, "no hay en stock") === 0) {
        echo "<div class='alert alert-dark' role='alert'>
    $msg
</div>";
      }
      if (strcmp($msg, "gracias por tu compra") === 0) {
        echo "<div class='alert alert-success' role='alert'>
    $msg
</div>";
      }
    }
    ?>
  </section>
</main>

<?php
include_once("../componentes/footer.php");
?>
