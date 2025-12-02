<?php
include_once("../componentes/header.php") ?>
<main class="flex-grow-1 py-5">
  <section id="contacto" class="container">
    <h2 class="text-center mb-4">Cambiar tu clave</h2>
    <form action="../php/cambiar_clave.php" method="post">
      <div class="row g-3 mb-3">
        <div class="col-12">
          <input
            name="pasado"
            type="text"
            class="form-control"
            placeholder="Ingrese tu clave"
            required />
        </div>
        <div class="col-12">
          <input
            name="futuro"
            type="text"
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
