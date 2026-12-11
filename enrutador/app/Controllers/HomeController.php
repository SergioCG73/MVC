<?php

namespace app\Controllers;

use app\Models\Equipo;
use app\Models\Produccion;

class HomeController extends Controller
{

    public function index()
    {
        $equipos = (new Equipo())->forType("MEZCLADOR");
        return $this->view("home");
    }

    public function mezcladores()
    {
        return (new Equipo())->forType("MEZCLADOR");
    }

    public function pacs($id)
    {
        //echo json_encode(["TEXTO" => "HomeController.php"]); exit;
        return $this->view("pacs", ["id" => $id]);
    }

    public function guardarPacs($id)
    {
        $kgHcl = filter_input(INPUT_POST, "kg_hcl", FILTER_VALIDATE_INT);
        $kgHidrato = filter_input(INPUT_POST, "kg_hidrato", FILTER_VALIDATE_INT);
        $kgInicioMezclador = filter_input(INPUT_POST, "kg_inicio_mezclador", FILTER_VALIDATE_INT);

        if (
            $kgHcl === false || $kgHcl === null || $kgHcl < 0 ||
            $kgHidrato === false || $kgHidrato === null || $kgHidrato < 0
        ) {            
            exit;
        }

        (new Produccion())->crearMateriasPrimas($id, $kgHcl, $kgHidrato, $kgInicioMezclador);
        header("Location: /");
    }
}
