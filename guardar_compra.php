<?php
// =============================================================
// ACTIVIDAD 3: REGISTRA UNA COMPRA CON LOS CLIENTES Y PRODUCTOS YA REGISTRADOS
// =============================================================
session_start();
require "conexion.php";

// Solo se aceptan datos enviados por el formulario (POST)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: compras.php");
    exit;
}

// 1. Recuperar y validar los datos del formulario
$idCliente = filter_var($_POST["id_cliente"] ?? "", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
$idProducto = filter_var($_POST["id_producto"] ?? "", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
$cantidad = filter_var($_POST["cantidad"] ?? "", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 100]]);

$errores = [];
if ($idCliente === false) {
    $errores[] = "Selecciona un cliente.";
}
if ($idProducto === false) {
    $errores[] = "Selecciona un producto.";
}
if ($cantidad === false) {
    $errores[] = "La cantidad debe ser un número entero entre 1 y 100.";
}

// 2. Se buscan el cliente y el producto en la base de datos y se revisa la disponibilidad
if (count($errores) === 0) {
    $stmt = $conn->prepare("SELECT nombre FROM cliente WHERE id_cliente = ?");
    $stmt->bind_param("i", $idCliente);
    $stmt->execute();
    $cliente = $stmt->get_result()->fetch_assoc();

    $stmt = $conn->prepare("SELECT nombre, precio, stock FROM producto WHERE id_producto = ?");
    $stmt->bind_param("i", $idProducto);
    $stmt->execute();
    $producto = $stmt->get_result()->fetch_assoc();

    if ($cliente === null) {
        $errores[] = "El cliente no existe.";
    }
    if ($producto === null) {
        $errores[] = "El producto no existe.";
    } elseif ($cantidad > $producto["stock"]) {
        $errores[] = "Solo quedan " . $producto["stock"] . " unidades de " . $producto["nombre"] . ".";
    }
}

if (count($errores) > 0) {
    $_SESSION["mensaje"] = implode(" ", $errores);
    $_SESSION["tipo"] = "error";
} else {
    // 3. El total se calcula en el servidor con el precio guardado (el usuario no puede alterarlo)
    $total = $producto["precio"] * $cantidad;

    // Transacción: la compra y el descuento de stock se guardan juntos, o no se guarda ninguno
    $conn->begin_transaction();
    try {
        $stmt = $conn->prepare("INSERT INTO compra (cantidad, total, id_producto, id_cliente) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiii", $cantidad, $total, $idProducto, $idCliente);
        $stmt->execute();
        $idCompra = $conn->insert_id;

        $stmt = $conn->prepare("UPDATE producto SET stock = stock - ? WHERE id_producto = ?");
        $stmt->bind_param("ii", $cantidad, $idProducto);
        $stmt->execute();

        $conn->commit();
        $_SESSION["mensaje"] = "Compra N° $idCompra registrada: " . $cliente["nombre"] . " compró " . $cantidad . " x "
            . $producto["nombre"] . " (total $" . number_format($total, 0, ",", ".") . ").";
        $_SESSION["tipo"] = "exito";
    } catch (mysqli_sql_exception $e) {
        $conn->rollback();   // se deshacen los cambios
        error_log("Error al registrar la compra: " . $e->getMessage());
        $_SESSION["mensaje"] = "No se pudo registrar la compra. Intenta nuevamente.";
        $_SESSION["tipo"] = "error";
    }
}

$conn->close();
header("Location: compras.php");
exit;
