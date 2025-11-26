<?php
include_once("../componentes/header.php");
?>
<!-- Header -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.html">
      <img src="imgs/Pearl_drum_logo.png" alt="Logo" width="100">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="single product.html">Single Product</a></li>
        <li class="nav-item"><a class="nav-link" href="index.html#contacto">Contacto</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Sección Productos -->
<section id="productos" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center bg-dark text-white py-3 mb-4">PRODUCTOS</h2>

    <div class="row g-4">
      <!-- Producto 1 -->
      <div class="col-12 col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <img src="imgs/MW_Whiteback kit_4thumbnail_MW_Whiteback Kit_0.jpg" class="card-img-top" alt="MW Whiteback Kit">
          <div class="card-body text-center">
            <button class="btn btn-dark" onclick="location.href='index.html#single'">Ver más</button>
          </div>
        </div>
      </div>

      <!-- Producto 2 -->
      <div class="col-12 col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <img src="imgs/FR1_ReferenceOne_858KobaltBlue Fade_4thumbnail_MM6_2.jpg" class="card-img-top" alt="Reference One">
          <div class="card-body text-center">
            <button class="btn btn-dark" onclick="location.href='index.html#single'">Ver más</button>
          </div>
        </div>
      </div>

      <!-- Producto 3 -->
      <div class="col-12 col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <img src="imgs/CRB524PC_Crystal Beat_730_Ultra Clear_IMG_4thumbnail_CRYSTAL BEAT.jpg" class="card-img-top" alt="Crystal Beat">
          <div class="card-body text-center">
            <button class="btn btn-dark" onclick="location.href='index.html#single'">Ver más</button>
          </div>
        </div>
      </div>

      <!-- Producto 4 -->
      <div class="col-12 col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <img src="imgs/DMPA_DecadeMapleArtisan_875BlackSatinMarble_4thumbnail_IMG_DMPA.jpg" class="card-img-top" alt="Decade Maple Artisan">
          <div class="card-body text-center">
            <button class="btn btn-dark" onclick="location.href='index.html#single'">Ver más</button>
          </div>
        </div>
      </div>

      <!-- Producto 5 -->
      <div class="col-12 col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <img src="imgs/STS_SessionStudioSelect_314_GlossBarnwoodBrown_4thumbnail_STS.jpg" class="card-img-top" alt="Session Studio Select">
          <div class="card-body text-center">
            <button class="btn btn-dark" onclick="location.href='index.html#single'">Ver más</button>
          </div>
        </div>
      </div>

      <!-- Producto 6 -->
      <div class="col-12 col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <img src="imgs/EXX_ExportSeries_31_JetBlack_4thumbnail_EXX_2024.jpg" class="card-img-top" alt="Export Series Jet Black">
          <div class="card-body text-center">
            <button class="btn btn-dark" onclick="location.href='index.html#single'">Ver más</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
include_once("../componentes/footer.php");
?>
