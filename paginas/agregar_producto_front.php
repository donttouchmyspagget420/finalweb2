<?php
include_once("../componentes/header.php");
?>

<main>
  <form action="../php/agregar_producto.php" method="post" enctype="multipart/form-data">
    <div class="container">
      <input type="text" name="nombre" placeholder="nombre del producto(p.e: Bateria SUPER PRO MAX 69)" required>
      <textarea rows="10" cols="20" name="descripcion" placeholder="descripcion del producto(p.e: Bateria SUPER PRO MAX 69 es ....)" required></textarea>
      <input type="number" name="cantidad" placeholder="cantidad del producto(p.e: 69)" required>
      <input type="file" name="imagen" accept="image/*" required>
      <input type="number" name="precio" placeholder="precio del producto(p.e: 420)" required>
      <input type="submit" value="Enviar">
    </div>
  </form>
</main>

<?php
include_once("../componentes/footer.php");
?>
