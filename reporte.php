<?php
session_start();
require "conexion.php";

// ACTIVIDAD 3: número de compras de cada cliente (relación entre COMPRA y CLIENTE)
$comprasPorCliente = $conn->query(
    "SELECT cl.nombre, COUNT(co.id_compra) AS numero_compras
     FROM cliente cl
     LEFT JOIN compra co ON co.id_cliente = cl.id_cliente
     GROUP BY cl.id_cliente, cl.nombre
     ORDER BY numero_compras DESC, cl.nombre"
);

// ACTIVIDAD 3: consulta avanzada, clientes con más de dos compras registradas
// (INNER JOIN + COUNT y SUM + GROUP BY + HAVING)
$clientesFrecuentes = $conn->query(
    "SELECT cl.id_cliente, cl.nombre, cl.email,
            COUNT(co.id_compra) AS numero_compras,
            SUM(co.cantidad) AS unidades,
            SUM(co.total) AS total_gastado
     FROM cliente cl
     INNER JOIN compra co ON co.id_cliente = cl.id_cliente
     GROUP BY cl.id_cliente, cl.nombre, cl.email
     HAVING COUNT(co.id_compra) > 2
     ORDER BY numero_compras DESC, total_gastado DESC"
);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="estilos.css">
  <title>TiendaNova | Reporte de clientes</title>
</head>
<body>
  <?php require "encabezado.php"; ?>

  <main class="contenedor">
    <h2>Reporte de clientes</h2>

    <h3>Número de compras por cliente</h3>
    <div class="tabla angosta">
      <table>
        <tr>
          <th>Cliente</th>
          <th>Número de compras</th>
        </tr>
        <?php while ($fila = $comprasPorCliente->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($fila["nombre"]) ?></td>
            <td><?= $fila["numero_compras"] ?></td>
          </tr>
        <?php endwhile; ?>
      </table>
    </div>

    <h3>Clientes con más de dos compras registradas</h3>
    <?php if ($clientesFrecuentes->num_rows === 0): ?>
      <p class="aviso">Todavía no hay clientes con más de dos compras.</p>
    <?php else: ?>
      <div class="tabla">
        <table>
          <tr>
            <th>id_cliente</th>
            <th>Cliente</th>
            <th>Email</th>
            <th>Número de compras</th>
            <th>Unidades</th>
            <th>Total gastado</th>
          </tr>
          <?php while ($fila = $clientesFrecuentes->fetch_assoc()): ?>
            <tr>
              <td><?= $fila["id_cliente"] ?></td>
              <td><?= htmlspecialchars($fila["nombre"]) ?></td>
              <td><?= htmlspecialchars($fila["email"]) ?></td>
              <td><?= $fila["numero_compras"] ?></td>
              <td><?= $fila["unidades"] ?></td>
              <td>$<?= number_format($fila["total_gastado"], 0, ",", ".") ?></td>
            </tr>
          <?php endwhile; ?>
        </table>
      </div>
    <?php endif; ?>
  </main>
</body>
</html>
<?php $conn->close(); ?>
