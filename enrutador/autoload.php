<?php

/*spl_autoload_register(function ($clase) {
    $ruta = '../' . str_replace('\\', '/', $clase) . '.php';

    if (file_exists($ruta)) {
        require_once $ruta;
    } else {
        die("No se pudo cargar la clase $clase");
    }
});*/


spl_autoload_register(function (string $clase): void {
    $ruta = __DIR__ . '/' . str_replace('\\', '/', $clase) . '.php';

    if (is_file($ruta)) {
        require_once $ruta;
    }
});