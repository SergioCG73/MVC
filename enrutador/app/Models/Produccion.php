<?php 

namespace app\Models;

use config\Conexion;
use mysqli;

class Produccion {
    private mysqli $db;

    public function __construct()
    {
        $this->db = (new Conexion())->conectar();
    }

    

    }
