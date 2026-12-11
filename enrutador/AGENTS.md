# AGENTS.md

Proyecto de aprendizaje de MVC/enrutador en PHP sobre WAMP. `enrutador/` es la app principal. `Router_2/`, `Router_3/` y `Router_PHP/` (hermanos en `E:\wamp64\www\MVC`) son ejemplos sueltos de estudio y no forman parte de la app. No hay Composer, CI, README ni framework de tests.

## Entorno y arranque
- WAMP en Windows. Raíz de trabajo `E:\wamp64\www\MVC`; la app vive en `enrutador/`.
- Docroot previsto: `enrutador/public/` (p. ej. `http://localhost/MVC/enrutador/public/`). Front controller `public/index.php` requiere `../autoload.php` y `../routes/web.php`; `public/.htaccess` reescribe a `index.php` toda petición que no sea archivo/carpeta real.
- IMPORTANTE: el código usa rutas absolutas (`/api/mezcladores`, `/pacs/:id`, `/resources/...`) y `lib\Route::dispatch()` compara contra `$_SERVER["REQUEST_URI"]` sin quitar subcarpeta ni query string. En la práctica asume que la app se sirve en la raíz del sitio; en subcarpeta fallan rutas y assets.
- `resources/` (vistas, JS, CSS, img) está fuera de `public/`, pero las vistas lo referencian como `/resources/...`.
- Sin Composer: autoload manual. No hay lint, typecheck ni tests automatizados.

## Estructura
```
enrutador/
  public/            docroot: index.php, .htaccess, css/style.css (sin uso)
  routes/web.php     rutas + Route::dispatch()
  autoload.php       autoload manual + require de config/Conexion.php
  test.php           prueba de conexión por CLI
  config/Conexion.php
  lib/route.php
  app/Controllers/{Controller,HomeController}.php
  app/Models/{Equipo,Produccion}.php
  resources/views/{home,pacs}.php
  resources/js/{home,pacs}.js
  resources/css/{mezclador,formularios}.css
  resources/img/mezclador.svg
  database/produccion_pacs.sql   dump (desactualizado)
```

## Autoload y conexión
- `autoload.php`: `spl_autoload_register` mapea namespace completo a ruta con `str_replace('\\','/')` sobre `__DIR__` (`app\Controllers\HomeController` → `app/Controllers/HomeController.php`). Sensible a mayúsculas (en Windows funciona; en Linux exige coincidencia exacta).
- `autoload.php` hace además `require_once __DIR__ . '/config/Conexion.php'`, por eso `config\Conexion` siempre está disponible.
- `config\Conexion`: mysqli con credenciales fijas `localhost / root / "" / mvc_db`, charset `utf8mb4`. El constructor ya conecta y `conectar()` cachea la conexión (idempotente). Usa `mysqli_report(MYSQLI_REPORT_ERROR|MYSQLI_REPORT_STRICT)` y lanza `RuntimeException` si falla.

## Routing (`lib/route.php`)
- `Route::get($uri,$cb)` y `Route::post($uri,$cb)`; `Route::dispatch()` debe ejecutarse al final de `routes/web.php`.
- Los segmentos `:param` se transforman a `([a-zA-Z0-9_-]+)`.
- `dispatch()` parte de `REQUEST_URI` con `trim(...,"/")`, sin separar query string ni base path.
- El callback puede ser closure o `[Clase::class, "metodo"]` (instancia la clase sin dependencias).
- Respuesta array u objeto → `Content-Type: application/json` + `json_encode`; si no, `echo`. Sin ruta → `404 not found`.
- Rutas actuales: `GET /`, `GET /contact`, `GET /about`, `GET /productos/:slug`, `GET /api/mezcladores`, `POST /pacs/:id`, `GET /pacs/:id`.

## Controladores y vistas
- `Controller::view($route,$data)`: `extract($data)`, cambia `.` por `/` e `include "../resources/views/{$route}.php"`. Ruta relativa al directorio de trabajo → solo funciona ejecutando desde `public/`. Devuelve el HTML como string (el router lo imprime) o `"No existe"`.
- `HomeController`:
  - `index()` carga mezcladores pero no los pasa a la vista; `home` se rellena por JS.
  - `mezcladores()` devuelve `Equipo::forType("MEZCLADOR")` (JSON vía router).
  - `pacs($id)` renderiza `pacs` con `["id"=>$id]`.
  - `guardarPacs($id)` lee `kg_hcl`, `kg_hidrato`, `kg_inicio_mezclador` de `$_POST`, llama a `Produccion::crearMateriasPrimas()` y redirige a `/`.
- Vistas: HTML completo con assets por ruta absoluta `/resources/...`.
- `home.js`: `fetch("/api/mezcladores")` y `fetch("/resources/img/mezclador.svg")`; crea tarjetas `<a class="tarjeta" href="/pacs/{Equipo_id}">`.
- `pacs.js`: en `DOMContentLoaded` captura los 3 inputs y `#btnIniciarFabricacion`; de momento solo `console.log`/`debugger` (sin envío). El botón está fuera del `<form>`.

## Modelos y BD
- `app\Models\Equipo` (namespace `app\Models`), mysqli por composición:
  - `all(): array`, `find(string $id): ?array` (prepared; `null` si no existe), `forType(string $tipo): array`.
  - `all`/`find` seleccionan solo `Equipo_id, NombreEquipo, Tipo`; `forType` añade `Estado`. Hay un `SELECT` completo comentado con columnas antiguas.
  - Tabla `equipos` real: PK `Equipo_id` varchar(20); `Tipo` enum('MEZCLADOR','REACTOR','DEPOSITO'); `NombreEquipo` varchar(20); `Capacidad` mediumint unsigned NULL; `Estado` enum('VACIO','OPERATIVO','AVERIDADO','OCUPADO') DEFAULT 'OPERATIVO'; `Capacidad_unidad` enum('kg','lts') NULL; `Producto` enum('P18','Sulfato Alumina','Férrico','HB10','SulfaCID').
- `app\Models\Produccion::crearMateriasPrimas(string $mezcladorId, int $pesoInicialMezclador, int $kgHcl, int $kgHidrato): int`:
  - Genera `Lote` = `PACS{mezcladorId}-{YmdHis}-{4 últimos de uniqid()}`.
  - `INSERT INTO produccion_pacs (Mezclador_id, peso_inicial_mezclador, Lote, kg_hcl, kg_hidrato)`; devuelve `insert_id`.
  - Los pesos son enteros (no decimales).
- Tabla `produccion_pacs` real (MySQL 8): `id` int unsigned PK; `Lote` varchar(50) NULL UNIQUE; `Mezclador_id` varchar(20) NOT NULL FK→equipos; `Fecha` date DEFAULT (curdate()); `Operador` varchar(100) NULL; `kg_hcl`, `kg_hidrato` int unsigned NOT NULL; `peso_inicial_mezclador` int unsigned NULL; `peso_final_mezclador` int (con signo) NULL; `Reactor_id` varchar(20) NULL FK→equipos; `peso_inicial_reactor`, `peso_final_reactor` int unsigned NULL; `Estado` enum('MATERIAS_PRIMAS','MEZCLADO','TRANSFERIDO') DEFAULT 'MATERIAS_PRIMAS'; `Observaciones` text NULL; `Creado_en` timestamp.
- `database/produccion_pacs.sql` está desfasado: guarda pesos como `decimal(12,2)` y no incluye `peso_inicial_mezclador`.

## Verificación
- Conexión: `cd enrutador && php test.php` (MySQL activo y BD `mvc_db`).
- Modelo por CLI: `php -r "require 'autoload.php'; print_r((new app\Models\Equipo)->all());"`.
- Sintaxis: `php -l <archivo>`. No hay tests automatizados; verificación manual vía navegador/CLI.

## Estilo y Git
- Castellano en comentarios, mensajes de commit, docs y variables de dominio.
- No añadir comentarios nuevos salvo que se pidan.
- Hay cambios sin commitear y archivos sin trackear (motor en curso): `app/Controllers/HomeController.php`, `app/Models/Produccion.php`, `resources/css/mezclador.css`, `resources/css/formularios.css`, `resources/js/home.js`, `resources/js/pacs.js`, `resources/views/pacs.php`, `routes/web.php`, `database/`.

## Problemas conocidos / deuda técnica
- `Produccion::crearMateriasPrimas`: `bind_param("ssii", ...)` declara 4 tipos para 5 variables → `ArgumentCountError` (debería ser `"ssiii"`). Además el orden de enlace (`Mezclador_id, Lote, peso_inicial_mezclador, ...`) no coincide con el orden de columnas del `INSERT` (`Mezclador_id, peso_inicial_mezclador, Lote, ...`), por lo que los valores caen en columnas cruzadas.
- `HomeController::guardarPacs`: llama `crearMateriasPrimas($id, $kgHcl, $kgHidrato, $kgInicioMezclador)` con orden distinto al de la firma (debería ser `$id, $kgInicioMezclador, $kgHcl, $kgHidrato`). Solo valida `kg_hcl` y `kg_hidrato`; no valida `kg_inicio_mezclador`. En error hace `exit` silencioso y en éxito `header("Location: /")` sin `exit`.
- `pacs.js` es un esbozo: no intercepta `submit`, no valida, no envía (`fetch`) ni gestiona la respuesta; el botón está fuera del `<form>`. En `pacs.php` falta un espacio entre `id="btnIniciarFabricacion"` y `class=`.
- `lib\Route::dispatch`: no separa el query string (`/pacs/M214?x=1` no casa) ni gestiona métodos sin rutas (`self::$routes[$method]` puede ser null); no hay 405.
- Assets en `resources/` fuera de `public/` pero referenciados como `/resources/...`; `public/css/style.css` (`body{color:red}`) no se usa.
- `database/produccion_pacs.sql` desfasado (decimales y falta `peso_inicial_mezclador`); `peso_final_mezclador` quedó `int` con signo.
- `HomeController::index` calcula `$equipos` y lo descarta (código muerto).
