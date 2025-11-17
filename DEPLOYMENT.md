Despliegue en XAMPP (resumen rápido)

1. Instala XAMPP y asegúrate de que Apache y MySQL estén activos.
2. Crea la base de datos `halloween` e importa las tablas descritas en `README.md`. Ejemplo de comandos SQL:

```sql
CREATE DATABASE IF NOT EXISTS halloween CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE halloween;
-- Crea tablas (asegúrate de adaptar tipos si es necesario)
CREATE TABLE IF NOT EXISTS `disfraces` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `descripcion` text NOT NULL,
  `votos` int(11) NOT NULL DEFAULT 0,
  `foto` varchar(255) NOT NULL,
  `foto_blob` blob,
  `eliminado` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
);

CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `clave` text NOT NULL,
  PRIMARY KEY (`id`)
);

CREATE TABLE IF NOT EXISTS `votos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_usuario` int(11) NOT NULL,
  `id_disfraz` int(11) NOT NULL,
  PRIMARY KEY (`id`)
);
```

3. Copia la carpeta del proyecto a `C:/xampp/htdocs/tu_carpeta`.
4. Revisa y, si hace falta, edita `conexion.php` para ajustar las credenciales de MySQL (usuario/contraseña/host).
5. Crea un usuario administrador manualmente en la tabla `usuarios` (por ejemplo, con nombre `admin`) o registra un usuario y luego cambia su nombre a `admin` en la BD.
6. Accede en el navegador a `http://localhost/tu_carpeta/` y prueba la aplicación.

Notas de seguridad y funcionamiento:
- Las contraseñas se almacenan con `password_hash`.
- Las consultas usan PDO con sentencias preparadas para evitar inyección SQL.
- La subida de imágenes guarda el archivo en `imagenes/` y también almacena el blob en la BD (opcional).

Si quieres que prepare scripts de prueba o fixtures para poblar la BD automáticamente, dímelo y los añado.
