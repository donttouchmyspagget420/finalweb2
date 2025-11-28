<?php
include_once("../componentes/header.php");
?>
<!-- CONTENIDO PRINCIPAL -->
<main class="flex-grow-1 py-4">
  <section id="single" class="container">
    <!-- Producto principal -->
    <div class="row align-items-center mb-5">
      <div class="col-md-6 text-center mb-4 mb-md-0">
        <img src="../imgs/singleproduct.jpg" alt="Batería Roadshow Pearl" class="img-fluid rounded shadow">
      </div>
      <div class="col-md-6 text-center text-md-start">
        <h2 class="mb-3">BATERÍA ROADSHOW PEARL</h2>
        <p class="text-primary fs-4 mb-3">$1500 dólares</p>
        <button class="btn btn-dark btn-lg">COMPRAR</button>
      </div>
    </div>

    <!-- Galería secundaria -->
    <div class="row justify-content-center mb-5">
      <div class="col-6 col-sm-4 col-md-3 mb-3">
        <img src="../imgs/singleproduct2.jpg" alt="Imagen adicional 1" class="img-fluid rounded">
      </div>
      <div class="col-6 col-sm-4 col-md-3 mb-3">
        <img src="../imgs/singleproduct3.jpg" alt="Imagen adicional 2" class="img-fluid rounded">
      </div>
      <div class="col-6 col-sm-4 col-md-3 mb-3">
        <img src="../imgs/singleproduct4.jpg" alt="Imagen adicional 3" class="img-fluid rounded">
      </div>
    </div>

    <!-- Descripción -->
    <div class="text-center">
      <h3 class="mb-3">DESCRIPCIÓN DEL PRODUCTO</h3>
      <p class="mx-auto" style="max-width: 800px;">
        La batería Roadshow Pearl con platillos es el instrumento perfecto para músicos principiantes e intermedios. Incluye todo lo necesario para tocar: cascos de álamo, herrajes duraderos y excelente sonido.
      </p>
    </div>
  </section>
</main>
<?php
include_once("../componentes/footer.php");
?>
