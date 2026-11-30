<?php 

use lib\Route;

Route::get("/", function() {
    echo "Hola desde la página principal";
});

Route::get("/contact", function() {
    echo "Hola desde la página contactos";
});

Route::get("/about", function() {
    echo "Hola desde la página about";
});

Route::dispatch();
