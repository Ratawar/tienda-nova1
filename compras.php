<?php
session_start();
require "conexion.php";

// Datos registrados previamente: clientes y productos con stock para el formulario de compra
$clientes = $conn->query("SELECT id_cliente, nombre FROM cliente ORDER BY nombre");
$productosDisponibles = $conn->query("SELECT id_producto, nombre, precio, stock FROM producto WHERE stock > 0 ORDER BY nombre");

// ACTIVIDAD 3: consulta compleja de disponibilidad de los productos
// (LEFT JOIN + funciones de agregación + GROUP BY + CASE)
$disponibilidad = $conn->query(
    "SELECT p.id_producto, p.nombre, p.precio, p.stock,
            COUNT(c.id_compra) AS veces_comprado,
            COALESCE(SUM(c.cantidad), 0) AS unidades_vendidas,
            CASE
                WHEN p.stock = 0 THEN 'Agotado'
                WHEN p.stock <= 3 THEN 'Últimas unidades'
                ELSE 'Disponible'
            END AS estado
     FROM producto p
     LEFT JOIN compra c ON c.id_producto = p.id_producto
     GROUP BY p.id_producto, p.nombre, p.precio, p.stock
     ORDER BY p.nombre"
);

// Consulta simple: contenido completo de la tabla COMPRA
$compras = $conn->query("SELECT * FROM compra ORDER BY id_compra");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="estilos.css">
  <title>TiendaNova | Compras</title>
</head>
<body>
  <?php require "encabezado.php"; ?>

  <main class="contenedor">
    <h2>Compras</h2>

    <div class="dos-columnas">
      <!-- ACTIVIDAD 3: formulario de compra con los clientes y productos registrados -->
      <form id="form-compra" action="guardar_compra.php" method="post" class="formulario" novalidate>
        <h3>Registrar compra</h3>

        <label for="id_cliente">Cliente</label>
        <select id="id_cliente" name="id_cliente">
          <option value="">Selecciona un cliente</option>
          <?php while ($cliente = $clientes->fetch_assoc()): ?>
            <option value="<?= $cliente["id_cliente"] ?>"><?= htmlspecialchars($cliente["nombre"]) ?></option>
          <?php endwhile; ?>
        </select>

        <label for="id_producto">Producto (solo con stock)</label>
        <select id="id_producto" name="id_producto">
          <option value="">Selecciona un producto</option>
          <?php while ($producto = $productosDisponibles->fetch_assoc()): ?>
            <option value="<?= $producto["id_producto"] ?>" data-stock="<?= $producto["stock"] ?>">
              <?= htmlspecialchars($producto["nombre"]) ?> - $<?= number_format($producto["precio"], 0, ",", ".") ?> (stock: <?= $producto["stock"] ?>)
            </option>
          <?php endwhile; ?>
        </select>

        <label for="cantidad">Cantidad</label>
        <input type="number" id="cantidad" name="cantidad" min="1" value="1">

        <ul id="errores-compra" class="errores-js"></ul>
        <button type="submit">Registrar compra</button>
      </form>

      <!-- Disponibilidad de productos (consulta compleja) -->
      <section>
        <h3>Disponibilidad de productos</h3>
        <div class="tabla">
          <table>
            <tr>
              <th>Producto</th>
              <th>Precio</th>
              <th>Stock</th>
              <th>Veces comprado</th>
              <th>Unidades vendidas</th>
              <th>Estado</th>
            </tr>
            <?php while ($fila = $disponibilidad->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($fila["nombre"]) ?></td>
                <td>$<?= number_format($fila["precio"], 0, ",", ".") ?></td>
                <td><?= $fila["stock"] ?></td>
                <td><?= $fila["veces_comprado"] ?></td>
                <td><?= $fila["unidades_vendidas"] ?></td>
                <td><span class="estado"><?= $fila["estado"] ?></span></td>
              </tr>
            <?php endwhile; ?>
          </table>
        </div>
      </section>
    </div>

    <!-- Contenido de la tabla COMPRA -->
    <h3>Tabla compra (<?= $compras->num_rows ?> registros)</h3>
    <div class="tabla">
      <table>
        <tr>
          <th>id_compra</th>
          <th>cantidad</th>
          <th>total</th>
          <th>fecha</th>
          <th>id_producto</th>
          <th>id_cliente</th>
        </tr>
        <?php while ($fila = $compras->fetch_assoc()): ?>
          <tr>
            <td><?= $fila["id_compra"] ?></td>
            <td><?= $fila["cantidad"] ?></td>
            <td>$<?= number_format($fila["total"], 0, ",", ".") ?></td>
            <td><?= $fila["fecha"] ?></td>
            <td><?= $fila["id_producto"] ?></td>
            <td><?= $fila["id_cliente"] ?></td>
          </tr>
        <?php endwhile; ?>
      </table>
    </div>
  </main>

  <script src="validaciones.js"></script>
</body>
</html>
<?php $conn->close(); ?>
