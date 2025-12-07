<?php
include_once("../componentes/header.php") ?>

<?php
if (isset($_GET['msg'])) {
  $msg = $_GET['msg'];
  if (strcmp($msg, "clave is incorrecto") === 0) {
    echo "<div class='alert alert-danger' role='alert'>
    $msg
</div>";
  }
}
?>

<main class="flex-grow-1 py-5">
  <section id="contacto" class="container">
    <h2 class="text-center mb-4">Cambiar tu clave</h2>
    <form action="../php/cambiar_clave.php" method="post">
      <div class="row g-3 mb-3">
        <div class="col-12">
          <input
            name="pasado"
            type="password"
            class="form-control"
            placeholder="Ingrese tu clave"
            required />
        </div>
        <div class="col-12">
          <input
            name="futuro"
            type="password"
            class="form-control"
            placeholder="Ingrese tu clave nueva"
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
include_once("../componentes/footer.php") ?>
