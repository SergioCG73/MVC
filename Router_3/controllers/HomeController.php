<?php

class HomeController {
    public function default() {
        echo "Bienvenido al HomeController";
    }

    public function saludo($nombre = "Invitado") {
        echo "Hola $nombre";
    }
}