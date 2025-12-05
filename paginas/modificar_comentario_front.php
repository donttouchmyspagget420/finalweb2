<?php
include_once("../componentes/header.php");
?>
<main>
  <form action="../php/modificar_comentario.php" method="post">
    <input type="hidden" value="<?php echo $_GET['id_comentario'] ?>" name="id_comentario">
    <div class="container flex">
      <input class="visually-hidden" type="radio" id="1" name="clasificacion" value="1" required><label for="1">*</label>
      <input class="visually-hidden" type="radio" id="2" name="clasificacion" value="2"><label for="2">*</label>
      <input class="visually-hidden" type="radio" id="3" name="clasificacion" value="3"><label for="3">*</label>
      <input class="visually-hidden" type="radio" id="4" name="clasificacion" value="4"><label for="4">*</label>
      <input class="visually-hidden" type="radio" id="5" name="clasificacion" value="5"><label for="5">*</label>
    </div>
    <div class="container">
      <textarea rows="5" cols="10" name="comentario" required placeholder="Escribi tu comentario"></textarea>
    </div>
    <div class="container">
      <input type="submit" value="Enviar">
    </div>
  </form>
</main>

<?php
include_once("../componentes/footer.php");
?>
