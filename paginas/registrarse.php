<?php
include_once("../componentes/header.php");
?>

<?php
if (isset($_GET['msg'])) {
  $msg = $_GET['msg'];
  if (strcmp($msg, "tenes que tener cuenta para escribir un comentario") === 0) {
    echo "<div class='alert alert-dark' role='alert'>
    $msg
</div>";
  }
  if (strcmp($msg, "hay que ingresar para comprarlo") === 0) {
    echo "<div class='alert alert-dark' role='alert'>
    $msg
</div>";
  }
  if (strcmp($msg, "todos cajas son obligatorios") === 0) {
    echo "<div class='alert alert-warning' role='alert'>
    $msg
</div>";
  }
  if (strcmp($msg, "claves deben ser los mismos") === 0) {
    echo "<div class='alert alert-warning' role='alert'>
    $msg
</div>";
  }
  if (strcmp($msg, "lograste a crear una nueva cuenta") === 0) {
    echo "<div class='alert alert-success' role='alert'>
    $msg
</div>";
  }
}
?>

<!-- CONTENIDO PRINCIPAL -->
<main class="flex-grow-1 py-5">
  <section id="contacto" class="container">
    <h2 class="text-center mb-4">Crea una nueva cuenta</h2>
    <form action="../php/registrar.php" method="post">
      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <input
            name="nombre"
            type="text"
            class="form-control"
            placeholder="Nombre completo(p.e: Amangeldiuly Madi)"
            required />
        </div>
        <div class="col-md-6">
          <input
            name="correo"
            type="email"
            class="form-control"
            placeholder="Correo electronico(p.e: ejemplo69@gmail.com)"
            required />
        </div>
        <div class="col-md-6">
          <input
            name="direccion"
            type="text"
            class="form-control"
            placeholder="Dirección(p.e: casa de tu mama)"
            required />
        </div>
        <div class="col-md-6">
          <input
            name="ciudad"
            type="text"
            class="form-control"
            placeholder="Ciudad(p.e: La plata)"
            required />
        </div>
        <div class="col-md-6">
          <input
            name="pais"
            type="text"
            class="form-control"
            placeholder="País(p.e: Argentina)"
            required />
        </div>
        <div class="col-md-6">
          <input
            name="postal"
            type="text"
            class="form-control"
            placeholder="Codigo postal(p.e: 1212LOL)"
            required />
        </div>
        <div class="col-md-6">
          <input
            name="clave"
            type="password"
            class="form-control"
            required
            placeholder="Clave" />
        </div>
        <div class="col-md-6">
          <input
            name="repetido"
            type="password"
            class="form-control"
            required
            placeholder="Repetir Clave" />
        </div>
        <div class="col-12">
          <select class="form-select" required name="genero">
            <option disabled selected>Género</option>
            <option value="masculino">Masculino</option>
            <option value="femenino">Femenino</option>
            <option value="otro">Otro</option>
          </select>
        </div>
      </div>
      <div class="text-center">
        <button type="submit" class="btn btn-dark px-5">Crear</button>
      </div>
    </form>
  </section>
</main>
<?php
include_once("../componentes/footer.php");
?>
