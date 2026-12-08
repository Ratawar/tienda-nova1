<?php
// =============================================================
// ACTIVIDAD 2: PROCESA, VALIDA Y REGISTRA UN CLIENTE
// =============================================================
session_start();
require "conexion.php";

// Solo se aceptan datos enviados por el formulario (POST)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: clientes.php");
    exit;
}

// 1. Recuperar los datos del formulario
$nombre = trim($_POST["nombre"] ?? "");
$email = trim($_POST["email"] ?? "");
$direccion = trim($_POST["direccion"] ?? "");

// 2. Validar en el servidor
$errores = [];
if ($nombre === "" || mb_strlen($nombre) > 100) {
    $errores[] = "El nombre es obligatorio (máximo 100 caracteres).";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) {
    $errores[] = "El email no es válido.";
}
if ($direccion === "" || mb_strlen($direccion) > 150) {
    $errores[] = "La dirección es obligatoria (máximo 150 caracteres).";
}

// El email no se puede repetir: se revisa si ya existe en la tabla
if (count($errores) === 0) {
    $stmt = $conn->prepare("SELECT id_cliente FROM cliente WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        $errores[] = "Ya existe un cliente con el email $email.";
    }
}

if (count($errores) > 0) {
    $_SESSION["mensaje"] = implode(" ", $errores);
    $_SESSION["tipo"] = "error";
} else {
    // 3. Registrar con una consulta preparada
    $stmt = $conn->prepare("INSERT INTO cliente (nombre, email, direccion) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nombre, $email, $direccion);
    $stmt->execute();

    $_SESSION["mensaje"] = "Cliente \"$nombre\" registrado con el id " . $conn->insert_id . ".";
    $_SESSION["tipo"] = "exito";
}

$conn->close();
header("Location: clientes.php");
exit;
