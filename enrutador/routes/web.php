<?php 

use lib\Route;
use app\Controllers\HomeController;

Route::get("/", [HomeController::class, "index"]);

/*Route::get("/contact", function() {
    echo "Hola desde la página CONTACTOS";
});*/

/*Route::get("/about", function() {
    echo "Hola desde la página ABOUT";
});*/

/*Route::get("/productos/:slug", function($slug) {
    echo "El producto es: " .  $slug;
});*/

Route::get("/api/mezcladores", [HomeController::class, "mezcladores"]); //Define una ruta http GET que responde a peticiones dirigidas a /api/mezcladores y les envía el método mezcladores

Route::post("/pacs/:id", [HomeController::class, "guardarPacs"]);

Route::get("/pacs/:id",  [HomeController::class, "pacs"]);

Route::get("/api/pacs/:id", [HomeController::class, "pacsActiva"]);



Route::dispatch();
