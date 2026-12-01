<?php 

use lib\Route;

Route::get("/", function() {
    echo "Hola desde la página HOME";
});

Route::get("/contact", function() {
    echo "Hola desde la página CONTACTOS";
});

Route::get("/about", function() {
    echo "Hola desde la página ABOUT";
});

Route::get("/productos/:slug", function() {
    echo "Hola desde la página PRODUCTOS";
});

Route::dispatch();
