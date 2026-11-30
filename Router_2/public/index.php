<?php 
    echo "Hola desde MVC - punto de entrada";

    $config = require __DIR__ . "/../config/config.php";
    require __DIR__ . '/../app/models/Database.php';

    $db = Database::getInstance($config['db']);
    echo "<br> Conexión a la base de datos OK";

?>