<header class="encabezado">
  <h1>TiendaNova</h1>
  <nav>
    <a href="productos.php">Productos</a>
    <a href="clientes.php">Clientes</a>
    <a href="compras.php">Compras</a>
    <a href="reporte.php">Reporte de clientes</a>
  </nav>
</header>

<!-- Resultado del último registro (guardado en la sesión por el script que procesó el formulario) -->
<?php if (isset($_SESSION["mensaje"])): ?>
  <p class="aviso <?= $_SESSION["tipo"] ?>"><?= htmlspecialchars($_SESSION["mensaje"]) ?></p>
  <?php unset($_SESSION["mensaje"], $_SESSION["tipo"]); ?>
<?php endif; ?>
