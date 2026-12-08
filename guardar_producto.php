<?php
// =============================================================
// ACTIVIDAD 2: PROCESA, VALIDA Y REGISTRA UN PRODUCTO
// =============================================================
session_start();
require "conexion.php";

// Solo se aceptan datos enviados por el formulario (POST)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: productos.php");
    exit;
}

// 1. Recuperar los datos del formulario
$nombre = trim($_POST["nombre"] ?? "");
$descripcion = trim($_POST["descripcion"] ?? "");
$precio = filter_var($_POST["precio"] ?? "", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 99999999]]);
$stock = filter_var($_POST["stock"] ?? "", FILTER_VALIDATE_INT, ["options" => ["min_range" => 0, "max_range" => 100000]]);

// 2. Validar en el servidor (JavaScript ya validó, pero el navegador se puede saltar)
$errores = [];
if ($nombre === "" || mb_strlen($nombre) > 100) {
    $errores[] = "El nombre es obligatorio (máximo 100 caracteres).";
}
if ($descripcion === "" || mb_strlen($descripcion) > 255) {
    $errores[] = "La descripción es obligatoria (máximo 255 caracteres).";
}
if ($precio === false) {
    $errores[] = "El precio debe ser un número entero mayor que 0.";
}
if ($stock === false) {
    $errores[] = "El stock debe ser un número entero de 0 o más.";
}

if (count($errores) > 0) {
    $_SESSION["mensaje"] = implode(" ", $errores);
    $_SESSION["tipo"] = "error";
} else {
    // 3. Registrar con una consulta preparada (los datos nunca se mezclan con el SQL)
    $stmt = $conn->prepare("INSERT INTO producto (nombre, descripcion, precio, stock) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssii", $nombre, $descripcion, $precio, $stock);   // texto, texto, entero, entero
    $stmt->execute();

    $_SESSION["mensaje"] = "Producto \"$nombre\" registrado con el id " . $conn->insert_id . ".";
    $_SESSION["tipo"] = "exito";
}

$conn->close();
header("Location: productos.php");
exit;
