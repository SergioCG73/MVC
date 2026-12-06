<?php
//Ejecutar desde la terminal desde la raiz del proyecto con php test.php

require __DIR__ . '/autoload.php';

use app\Models\Conexion;

try {
    $conexion = new Conexion();
    $db = $conexion->conectar();

    $resultado = $db->query("SELECT 1 AS ok");
    $fila = $resultado->fetch_assoc();

    echo "Conexión correcta. Resultado: " . $fila['ok'] . PHP_EOL;
} catch (Throwable $e) {
    echo "Falló la prueba: " . $e->getMessage() . PHP_EOL;
}