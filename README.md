# TiendaNova

Aplicación web de una tienda en línea desarrollada en la asignatura Programación Web II (IACC).
Permite registrar productos, clientes y compras, revisar la disponibilidad de los productos y ver un reporte de clientes.

**Tecnologías:** HTML, CSS, JavaScript, PHP 8 y MySQL/MariaDB (XAMPP).

## Cómo ejecutarlo en XAMPP

1. Copiar la carpeta del proyecto en `C:\xampp\htdocs\tienda-nova`.
2. Iniciar **Apache** y **MySQL** desde el panel de XAMPP.
3. Abrir `http://localhost/phpmyadmin`, ir a la pestaña **SQL** y ejecutar el contenido de `tienda.sql`.
4. Abrir `http://localhost/tienda-nova` en el navegador.

## Cómo colaborar en este repositorio

1. Crear una **issue** para la tarea o problema (o tomar una existente).
2. Actualizar `main` (`git pull`) y crear una rama: `feature/nombre` para funcionalidades o `fix/nombre` para correcciones.
3. Hacer commits pequeños, de una sola funcionalidad, con prefijo: `feat:`, `fix:`, `docs:`, `style:` o `chore:`.
4. Probar los cambios en XAMPP antes de cada commit.
5. Subir la rama y abrir un **pull request** hacia `main` y revisarlo en *Files changed* (revisión de un compañero o autorrevisión con comentarios).
6. Fusionar solo cuando las conversaciones de la revisión estén resueltas y la revisión automática de PHP esté en verde.

## Equipo

| Integrante | Usuario GitHub | Rol |
|---|---|---|
| Eduardo Ramirez | @ratawar | Propietario, desarrollo y autorrevisión |
