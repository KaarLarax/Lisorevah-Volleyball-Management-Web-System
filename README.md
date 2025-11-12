# 🏐 VLMS — Sistema de Gestión de Liga de Voleibol (actualizado)

Proyecto web en PHP (PDO), HTML, CSS y JavaScript para administrar una liga de voleibol.

Este README se ha actualizado para reflejar la estructura actual del repositorio, instrucciones de instalación en Windows (XAMPP) y notas prácticas para desarrollo y despliegue.

## ✔ Resumen rápido

- Lenguaje: PHP (compatible con 7.4, 8.0+)
- Base de datos: MySQL / MariaDB
- Servidor recomendado en desarrollo: XAMPP (Windows) o cualquier LAMP/MAMP

## 📁 Estructura principal (raíz del repositorio)

```
./
├─ admin/                 # Panel de administración (vistas y acciones del admin)
├─ api/                   # Endpoints JSON (por ej. api/cargar_jugadores.php)
├─ auth/                  # login/logout, procesamiento de sesiones
├─ css/                   # estilos (style.css)
├─ database/              # schema.sql y scripts de BD
├─ includes/              # db_connect.php, functions.php, header/footer
├─ js/                    # main.js y scripts front
├─ uploads/               # subidas (galeria/, otros)
├─ index.php              # vista pública
└─ login.php              # formulario de inicio de sesión
```

Nota: la estructura arriba resume los archivos usados por la app; revisa `includes/` y `admin/` para ver todos los endpoints.

## Requisitos

- PHP 7.4 o superior (compatible con PHP 8)
- MySQL 5.7+ o MariaDB
- Extensiones PHP: pdo_mysql

Recomendado en Windows: XAMPP (https://www.apachefriends.org/)

## Instalación y puesta en marcha (Windows / XAMPP)

1) Copia/coloca todo el repositorio en el directorio público de XAMPP, por ejemplo:

```powershell
# Desde PowerShell (ajusta la ruta origen si es necesario)
# Copy-Item -Path 'C:\ruta\al\repo\*' -Destination 'C:\xampp\htdocs\vlms' -Recurse
```

2) Importa la base de datos usando phpMyAdmin o la línea de comandos:

phpMyAdmin:

1. Abre http://localhost/phpmyadmin
2. Crea una nueva base de datos (ej. `liga_voleibol`)
3. Usa la pestaña "Importar" y sube `database/schema.sql`

Línea de comandos (MySQL):

```powershell
mysql -u root -p liga_voleibol < "C:\xampp\htdocs\vlms\database\schema.sql"
```

3) Configura la conexión a la base de datos:

Edita `includes/db_connect.php` y actualiza credenciales/DSN. Ejemplo mínimo:

```php
$host = '127.0.0.1';
$db   = 'liga_voleibol';
$user = 'root';
$pass = ''; // si tienes contraseña, ponla aquí
$dsn  = "mysql:host=$host;dbname=$db;charset=utf8mb4";
try {
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) {
    die('DB connection failed: '.$e->getMessage());
}
```

4) Crear usuario administrador (opciones):

- PowerShell (genera hash de contraseña):

```powershell
php -r "echo password_hash('admin123', PASSWORD_DEFAULT);"
```

- O crear temporal `generar_hash.php` en la raíz y abrirlo en el navegador.

Con el hash resultante, inserta el usuario en la tabla `usuarios` (ajusta campos según tu esquema):

```sql
INSERT INTO usuarios (nombre_usuario, password_hash, rol)
VALUES ('admin', '<TU_HASH_AQUI>', 'admin');
```

5) Asegúrate de que la carpeta `uploads/` (y subcarpetas) sea escribible por el servidor (en Windows normalmente OK; en Linux usa chmod 775/755 según necesidad).

6) Accede vía navegador:

```
http://localhost/vlms/login.php
```

O usa el servidor embebido de PHP (solo para pruebas, no producción):

```powershell
php -S localhost:8000 -t "C:\xampp\htdocs\vlms"
# luego abrir http://localhost:8000/login.php
```

## Archivos clave a revisar

- `includes/db_connect.php` — configuración de la BD
- `includes/functions.php` — funciones reutilizables (validación, utilidades)
- `database/schema.sql` — esquema y tablas
- `admin/` — interfaces y acciones administrativas

Si actualizas las tablas, actualiza también `database/schema.sql` para mantener el repositorio sincronizado.

## Buenas prácticas y seguridad (rápido)

- Usar siempre prepared statements (PDO) para queries con datos de usuario.
- Forzar validación y sanitización en servidor y cliente.
- Implementar CSRF tokens en formularios importantes (login, creación, edición).
- Guardar logs mínimos de auditoría para acciones críticas (resultados, cambios de equipo).
- No dejar archivos temporales como `generar_hash.php` en producción.

## Sugerencias de mejoras (prioridad baja→alta)

1. Implementar CSRF y revisar todas las acciones POST.
2. Revisar y convertir queries que aún usen concatenación a prepared statements.
3. Añadir una página de mantenimiento o modo "solo lectura" para importaciones/backup.
4. Tests básicos (PHPUnit) para funciones en `includes/functions.php`.

## Resolución de problemas comunes

- "Access denied" → revisar credenciales en `includes/db_connect.php`.
- "Base de datos no encontrada" → importar `database/schema.sql` y verificar nombre en DSN.
- Páginas muestran código PHP → asegúrate de acceder mediante servidor (http://) y que Apache/PHP estén en ejecución.
