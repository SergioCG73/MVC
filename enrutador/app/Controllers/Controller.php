<?php

namespace app\Controllers;

class Controller
{
    public function view($route, $data = [])
    {

        //Desestructura el array
        extract($data);

        $route = str_replace(".", "/", $route);

        if (file_exists("../resources/views/{$route}.php")) {

            ob_start();
            include "../resources/views/{$route}.php";
            $content = ob_get_clean();
            return $content;
        } else {
            return "No existe";
        }
    }
}
