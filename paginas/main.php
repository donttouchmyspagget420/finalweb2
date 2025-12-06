<?php
include_once("../componentes/header.php");
?>

<?php
if (isset($_GET['msg'])) {
  $msg = $_GET['msg'];
  if (strcmp($msg, "todos cajas son obligatarios") === 0) {
    echo "<div class='alert alert-warning' role='alert'>
    $msg
</div>";
  }
  if (strcmp($msg, "lograste a cambiar la clave") === 0) {
    echo "<div class='alert alert-success' role='alert'>
    $msg
</div>";
  }
  if (strcmp($msg, "lograste a eliminar tu cuenta") === 0) {
    echo "<div class='alert alert-success' role='alert'>
    $msg
</div>";
  }
}
?>

<section id="home" class="text-center p-5 bg-dark text-white">
  <img src="../imgs/banner.jpg" class="img-fluid" alt="Banner">
</section>

<section id="galeria" class="galeria-section">
  <div class="titulo-recuadro">GALERÍA</div>
  <div class="galeria-grid">
    <div><img src="../imgs/toms.jpg" class="galeria-img"></div>
    <div><img src="../imgs/exportbateria.jpg" class="galeria-img"></div>

  </div>
</section>

<section id="home" class="container py-5">
  <div class="row gy-4">
    <!-- Parte superior: 2 columnas -->
    <div class="col-md-6">
      <img src="../imgs/acabados.jpg" alt="Acabados 2025" class="img-fluid rounded mb-3" />
      <h3 class="text-center fw-bold">ACABADOS 2025</h3>
      <p class="text-center small text-uppercase mb-0">Introducete a los nuevos acabados del 2025</p>
    </div>
    <div class="col-md-6">
      <img src="../imgs/asientos.jpg" alt="Asientos de Tela" class="img-fluid rounded mb-3" />
      <h3 class="text-center fw-bold">ASIENTOS DE TELA</h3>
      <p class="text-center small text-uppercase mb-0">Introducete a los nuevos asientos de tela</p>
    </div>

    <!-- Parte inferior: 3 columnas -->
    <div class="col-md-4 text-center">
      <img src="../imgs/r2suspension.jpg" alt="Suspensión R2" class="img-fluid rounded mb-3" />
      <h5 class="fw-bold">SUSPENSIÓN R2</h5>
      <p class="small text-uppercase mb-2">Suspensión totalmente equilibrada y unificada</p>
      <a class="btn btn-sm btn-dark" href="./single product.php?id=2">Ver más</a>
    </div>
    <div class="col-md-4 text-center">
      <img src="../imgs/exportbateria.jpg" alt="Serie Export" class="img-fluid rounded mb-3" />
      <h5 class="fw-bold">SERIE EXPORT</h5>
      <p class="small text-uppercase mb-2">Nuevos colores para la serie Export</p>
      <a class="btn btn-sm btn-dark" href="./single product.php?id=3">Ver más</a>
    </div>
    <div class="col-md-4 text-center">
      <img src="../imgs/toms.jpg" alt="Soporte de Toms" class="img-fluid rounded mb-3" />
      <h5 class="fw-bold">SOPORTE DE TOMS</h5>
      <p class="small text-uppercase mb-2">Toms inteligentes y aprueba de fallos</p>
      <a class="btn btn-sm btn-dark" href="./single product.php?id=4">Ver más</a>
    </div>
  </div>
</section>
<?php
include_once("../componentes/footer.php");
?>
