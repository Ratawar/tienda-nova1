<?php
session_start();
require "conexion.php";

// Consulta simple: contenido completo de la tabla PRODUCTO
$productos = $conn->query("SELECT * FROM producto ORDER BY id_producto");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="estilos.css">
  <title>TiendaNova | Productos</title>
</head>
<body>
  <?php require "encabezado.php"; ?>

  <main class="contenedor">
    <h2>Productos</h2>

    <div class="dos-columnas">
      <!-- ACTIVIDAD 2: formulario de productos (novalidate: la validación la hace JavaScript) -->
      <form id="form-producto" action="guardar_producto.php" method="post" class="formulario" novalidate>
        <h3>Registrar producto</h3>

        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" maxlength="100">

        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion" maxlength="255" rows="3"></textarea>

        <label for="precio">Precio (CLP)</label>
        <input type="number" id="precio" name="precio" min="1">

        <label for="stock">Stock (unidades)</label>
        <input type="number" id="stock" name="stock" min="0">

        <ul id="errores-producto" class="errores-js"></ul>
        <button type="submit">Guardar producto</button>
      </form>

      <!-- Contenido de la tabla PRODUCTO -->
      <section>
        <h3>Tabla producto (<?= $productos->num_rows ?> registros)</h3>
        <div class="tabla">
          <table>
            <tr>
              <th>id_producto</th>
              <th>nombre</th>
              <th>descripcion</th>
              <th>precio</th>
              <th>stock</th>
            </tr>
            <?php while ($fila = $productos->fetch_assoc()): ?>
              <tr>
                <td><?= $fila["id_producto"] ?></td>
                <td><?= htmlspecialchars($fila["nombre"]) ?></td>
                <td><?= htmlspecialchars($fila["descripcion"]) ?></td>
                <td>$<?= number_format($fila["precio"], 0, ",", ".") ?></td>
                <td><?= $fila["stock"] ?></td>
              </tr>
            <?php endwhile; ?>
          </table>
        </div>
      </section>
    </div>
  </main>

  <script src="validaciones.js"></script>
</body>
</html>
<?php $conn->close(); ?>
