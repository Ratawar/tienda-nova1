<?php
// =============================================================
// ACTIVIDAD 1: CONEXIÓN SEGURA ENTRE PHP Y MYSQL (MySQLi orientado a objetos)
// Se incluye con require en cada script que usa la base de datos
// =============================================================

// Parámetros de conexión (valores de XAMPP)
$servidor = "localhost";   // equipo donde está MySQL
$usuario = "root";         // usuario de MySQL
$clave = "";               // contraseña (en XAMPP viene vacía)
$baseDatos = "tienda";     // base de datos creada con tienda.sql
$puerto = 3306;            // puerto por defecto de MySQL

try {
    $conn = new mysqli($servidor, $usuario, $clave, $baseDatos, $puerto);
    $conn->set_charset("utf8mb4");   // guarda correctamente tildes y ñ
} catch (mysqli_sql_exception $e) {
    // El detalle técnico queda en el registro del servidor; el usuario ve un mensaje general
    error_log("Error de conexión: " . $e->getMessage());
    die("No se pudo conectar con la base de datos. Intenta más tarde.");
}
