<?php
include_once("../componentes/header.php");
?>

<main class="flex-grow-1 py-5">
  <section id="contacto" class="container">
    <h2 class="text-center mb-4">Agregar una tarjeta</h2>
    <form action="../php/agregar_tarjeta.php" method="post">
      <div class="row g-3 mb-3">
        <div class="col-12">
          <input
            name="numero"
            type="number"
            class="form-control"
            placeholder="Ingrese el numero de tarjeta"
            required />
        </div>
        <div class="col-6">
          <input
            name="fecha"
            type="number"
            class="form-control"
            placeholder="Ingrese la fecha de vencimiento"
            required />
        </div>
        <div class="col-6">
          <input
            name="codigo"
            type="number"
            class="form-control"
            placeholder="Ingrese el codigo de seguridad"
            required />
        </div>
      </div>
      <div class="text-center">
        <button type="submit" class="btn btn-dark px-5">Agregar</button>
      </div>
    </form>
  </section>
</main>

<?php
include_once("../componentes/footer.php");
?>
