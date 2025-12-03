<?php
session_start();

if ($_SESSION['correo'] == null) {
  echo "<li class='nav-item'><a class='nav-link' href='../paginas/acceder.php'>Acceder</a></li>";
  echo "<li class='nav-item'><a class='nav-link' href='../paginas/registrarse.php'>Registrarse</a></li>";
} else {

  $correo = htmlspecialchars($_SESSION['correo']);

  $html = "<div class='dropdown'>
  <button class='btn btn-secondary dropdown-toggle' type='button' data-bs-toggle='dropdown' aria-expanded='false'>
    $correo
  </button>
  <ul class='dropdown-menu dropdown-menu-dark'>
    <li><a class='nav-link' href='../paginas/agregar_tarjeta_front.php'>Agregar una tarjeta</a></li>
    <li><hr class='dropdown-divider'></li>
    <li><a class='nav-link' href='../paginas/acceder.php'>Cambiar la cuenta</a></li>
    <li><hr class='dropdown-divider'></li>
    <li><a class='nav-link' href='../paginas/cambiar_clave_front.php'>Cambiar la clave</a></li>
    <li><hr class='dropdown-divider'></li>
    <li><a class='nav-link' href='../paginas/registrarse.php'>Crear una cuenta</a></li>
    <li><hr class='dropdown-divider'></li>
    <li><a class='nav-link' href='../php/quitar_cuenta.php'>Quitar la cuenta</a></li>
    <li><hr class='dropdown-divider'></li>
    <li><a class='nav-link' href='../php/eliminar_cuenta.php'>Eliminar la cuenta</a></li>
  </ul>
</div>";

  echo $html;
}
