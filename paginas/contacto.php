<?php
include_once("../componentes/header.php");
?>
<!-- CONTENIDO PRINCIPAL -->
<main class="flex-grow-1 py-5">
  <section id="contacto" class="container">
    <h2 class="text-center mb-4">CONTACTO</h2>
    <form>
      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <input
            type="text"
            class="form-control"
            placeholder="Nombre"
            required />
        </div>
        <div class="col-md-6">
          <input
            type="text"
            class="form-control"
            placeholder="Apellido"
            required />
        </div>
        <div class="col-md-6">
          <input
            type="text"
            class="form-control"
            placeholder="Dirección"
            required />
        </div>
        <div class="col-md-6">
          <input
            type="text"
            class="form-control"
            placeholder="Ciudad"
            required />
        </div>
        <div class="col-md-6">
          <input
            type="text"
            class="form-control"
            placeholder="País"
            required />
        </div>
        <div class="col-md-6">
          <input
            type="date"
            class="form-control"
            required />
        </div>
        <div class="col-12">
          <select class="form-select" required>
            <option value="" disabled selected>Género</option>
            <option value="masculino">Masculino</option>
            <option value="femenino">Femenino</option>
            <option value="otro">Otro</option>
          </select>
        </div>
        <div class="col-12">
          <textarea
            class="form-control"
            rows="5"
            placeholder="Escribí tu comentario..."
            required></textarea>
        </div>
      </div>
      <div class="text-center">
        <button type="submit" class="btn btn-dark px-5">Enviar</button>
      </div>
    </form>
  </section>
</main>
<?php
include_once("../componentes/footer.php");
?>
