# AGENTS.md

Proyecto de aprendizaje de enrutadores MVC en PHP sobre WAMP. `enrutador/` es la app principal; `Router_2/`, `Router_3/` y `Router_PHP/` son ejemplos sueltos de estudio, no código usado por la app principal. No hay README, Composer, CI ni framework de tests.

## Entorno y arranque
- WAMP en Windows; raíz web `E:\wamp64\www\MVC`. Cada app se sirve desde su carpeta `public/` (docroot), p. ej. `http://localhost/MVC/enrutador/public/`.
- Front controller: `enrutador/public/index.php` requiere `../autoload.php` y `../routes/web.php`; el `.htaccess` de `public/` reescribe todo a `index.php`.
- `public/` es el docroot; `resources/` (vistas y JS) queda fuera. Rutas absolutas tipo `/resources/js/home.js` no se sirven: los assets deben ir en `public/` (p. ej. `public/js/`).
- No hay Composer: el autoload es manual.

## Convenciones que difieren del estándar
- `autoload.php`: `spl_autoload_register` mapea el namespace a ruta con `str_replace('\\','/')` sobre `__DIR__` (`app\Controllers\HomeController` → `app/Controllers/HomeController.php`). Sensible a mayúsculas en Linux; en Windows funciona. La conexión vive en `config/Conexion.php` con `namespace config`, así que el autoloader la resuelve como `config\Conexion`; además `autoload.php` la requiere aparte con `config/conexion.php` (minúscula), lo cual es redundante y solo válido en Windows (en Linux fallaría).
- `Controller::view()` busca las vistas con ruta relativa `../resources/views/...`: depende del directorio de trabajo, solo funciona si se ejecuta desde `public/`.
- `lib\Route`: `get`/`post` estáticos y `dispatch()` al final de `routes/web.php`; los parámetros `:slug` se convierten en `[a-zA-Z0-9_-]+`; respuestas array/objeto se devuelven como JSON.

## Modelos
- `app/Models/Equipo.php`: `class Equipo` (namespace `app\Models`) que obtiene el `mysqli` por composición con `config\Conexion` en el constructor.
- `all(): array` → `fetch_all(MYSQLI_ASSOC)`; `find(string $id): ?array` → `prepared statement` por `Equipo_id`, devuelve `null` si no existe.
- Ambas consultas seleccionan solo `Equipo_id, NombreEquipo, Tipo`; el `SELECT` completo (`Estado`, `ProductoFabricado`, `Capacidad`, `Volumen`, `Características`) está comentado.
- Tabla `equipos`: PK `Equipo_id` (varchar), `Capacidad` admite `NULL`, `Características` es `text`.

## Base de datos y verificación
- `config/Conexion.php`: mysqli, credenciales fijas `localhost / root / "" / mvc_db`, charset `utf8mb4`, `mysqli_report` estricto y `RuntimeException` ante fallo.
- Comprobación de conexión: `cd enrutador && php test.php` (requiere MySQL activo y la BD `mvc_db`).
- Comprobación del modelo: `php -r "require 'autoload.php'; print_r((new app\Models\Equipo)->all());"`. No hay lint, typecheck ni tests automatizados.

## Estilo y Git
- Comentarios, mensajes de commit e historial en español; mantener el castellano.
- Estado inicial: conexión movida a `enrutador/config/` y borrada de `app/Models/`; `autoload.php`, `test.php` y `resources/views/home.php` modificados; sin trackear `.gitignore`, `AGENTS.md`, `app/Models/Equipo.php` (modelo nuevo), `config/` y `resources/js/`.