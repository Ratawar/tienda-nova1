<?php
session_start();
require "conexion.php";

// Consulta simple: contenido completo de la tabla CLIENTE
$clientes = $conn->query("SELECT * FROM cliente ORDER BY id_cliente");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="estilos.css">
  <title>TiendaNova | Clientes</title>
</head>
<body>
  <?php require "encabezado.php"; ?>

  <main class="contenedor">
    <h2>Clientes</h2>

    <div class="dos-columnas">
      <!-- ACTIVIDAD 2: formulario de clientes (novalidate: la validación la hace JavaScript) -->
      <form id="form-cliente" action="guardar_cliente.php" method="post" class="formulario" novalidate>
        <h3>Registrar cliente</h3>

        <label for="nombre">Nombre completo</label>
        <input type="text" id="nombre" name="nombre" maxlength="100">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" maxlength="100">

        <label for="direccion">Dirección</label>
        <input type="text" id="direccion" name="direccion" maxlength="150">

        <ul id="errores-cliente" class="errores-js"></ul>
        <button type="submit">Guardar cliente</button>
      </form>

      <!-- Contenido de la tabla CLIENTE -->
      <section>
        <h3>Tabla cliente (<?= $clientes->num_rows ?> registros)</h3>
        <div class="tabla">
          <table>
            <tr>
              <th>id_cliente</th>
              <th>nombre</th>
              <th>email</th>
              <th>direccion</th>
            </tr>
            <?php while ($fila = $clientes->fetch_assoc()): ?>
              <tr>
                <td><?= $fila["id_cliente"] ?></td>
                <td><?= htmlspecialchars($fila["nombre"]) ?></td>
                <td><?= htmlspecialchars($fila["email"]) ?></td>
                <td><?= htmlspecialchars($fila["direccion"]) ?></td>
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
