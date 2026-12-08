-- =============================================================
-- ACTIVIDAD 1: CREACIÓN DE LA BASE DE DATOS TIENDA
-- Se puede pegar en la pestaña SQL de phpMyAdmin (http://localhost/phpmyadmin)
-- Los nombres van en minúsculas y sin tildes para evitar problemas entre sistemas
-- =============================================================

CREATE DATABASE IF NOT EXISTS tienda CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tienda;

-- Tabla PRODUCTO
CREATE TABLE producto (
    id_producto INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion VARCHAR(255) NOT NULL,
    precio INT UNSIGNED NOT NULL,              -- en pesos chilenos (sin decimales)
    stock INT UNSIGNED NOT NULL DEFAULT 0
);

-- Tabla CLIENTE
CREATE TABLE cliente (
    id_cliente INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,        -- no se repiten correos
    direccion VARCHAR(150) NOT NULL
);

-- Tabla COMPRA (relacionada con PRODUCTO y CLIENTE mediante claves foráneas)
CREATE TABLE compra (
    id_compra INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    cantidad INT UNSIGNED NOT NULL,
    total INT UNSIGNED NOT NULL,
    fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_producto INT UNSIGNED NOT NULL,
    id_cliente INT UNSIGNED NOT NULL,
    FOREIGN KEY (id_producto) REFERENCES producto(id_producto),
    FOREIGN KEY (id_cliente) REFERENCES cliente(id_cliente)
);

-- Opcional, para un servidor real: usuario con solo los permisos necesarios
-- (en XAMPP se usa root sin contraseña, como en conexion.php)
-- CREATE USER 'tienda_web'@'localhost' IDENTIFIED BY 'Una-Clave-Larga-2026';
-- GRANT SELECT, INSERT, UPDATE, DELETE ON tienda.* TO 'tienda_web'@'localhost';
