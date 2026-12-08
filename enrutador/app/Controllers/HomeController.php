<?php

namespace app\Controllers;

use app\Models\Equipo;

class HomeController extends Controller
{

    public function index()
    {
        $equipos = (new Equipo())->forType("MEZCLADOR");
        return $this->view("home");
    }

    public function mezcladores() {
        return (new Equipo())->forType("MEZCLADOR");
    }    

    
    
}

