<?php
include_once("../componentes/header.php");
?>

<?php
if (isset($_GET['msg'])) {
  $msg = $_GET['msg'];
  if (strcmp($msg, "correo y clave son obligatarios") === 0) {
    echo "<div class='alert alert-warning' role='alert'>
    $msg
</div>";
  }
  if (strcmp($msg, "no hay este usuario") === 0) {
    echo "<div class='alert alert-warning' role='alert'>
    $msg
</div>";
  }
  if (strcmp($msg, "clave es incorrecto") === 0) {
    echo "<div class='alert alert-warning' role='alert'>
    $msg
</div>";
  }
  if (strcmp($msg, "lograste a acceder a tu cuenta") === 0) {
    echo "<div class='alert alert-success' role='alert'>
    $msg
</div>";
  }
}
?>

<!-- CONTENIDO PRINCIPAL -->
<main class="flex-grow-1 py-5">
  <section id="contacto" class="container">
    <h2 class="text-center mb-4">Accede a tu cuenta</h2>
    <form action="../php/acceder.php" method="post">
      <div class="row g-3 mb-3">
        <div class="col-12">
          <input
            name="correo"
            type="text"
            class="form-control"
            placeholder="Correo electronico(p.e: ejemplo69@gmail.com)"
            required />
        </div>
        <div class="col-12">
          <input
            name="clave"
            type="password"
            class="form-control"
            placeholder="Clave"
            required />
        </div>
      </div>
      <div class="text-center">
        <button type="submit" class="btn btn-dark px-5">Acceder</button>
      </div>
    </form>
  </section>
</main>
<?php
include_once("../componentes/footer.php");
?>
