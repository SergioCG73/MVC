<?php

 require_once __DIR__ . '/config/Conexion.php';

spl_autoload_register(function (string $clase): void {
    $ruta = __DIR__ . '/' . str_replace('\\', '/', $clase) . '.php';

    if (is_file($ruta)) {
        require_once $ruta;
    }
});