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
        $equipo = (new Equipo())->find($id);

        if (!$equipo) {
            http_response_code(404);
            return $this->view("pacs", ["id" => $id, "mezclador" => null]);
        }

        return $this->view("pacs", ["id" => $id, "mezclador" => $equipo]);
    }

    public function guardarPacs($id)
    {
        $kgHcl = filter_input(INPUT_POST, "kg_hcl", FILTER_VALIDATE_INT);
        $kgHidrato = filter_input(INPUT_POST, "kg_hidrato", FILTER_VALIDATE_INT);
        $kgInicioMezclador = filter_input(INPUT_POST, "kg_inicio_mezclador", FILTER_VALIDATE_INT);

        if (
            $kgHcl === false || $kgHcl === null || $kgHcl < 0 ||
            $kgInicioMezclador === false || $kgInicioMezclador === null || $kgInicioMezclador < 0 ||
            $kgHidrato === false || $kgHidrato === null || $kgHidrato < 0
        ) {
            http_response_code(422);
            return [
                "ok" => false,
                "error" => "Datos no válidos."
            ];
        }

        try {
            $resultado = (new Produccion())->guardarMateriasPrimas(
                $id,
                $kgInicioMezclador,
                $kgHcl,
                $kgHidrato
            );
        } catch (\Throwable $e) {
            http_response_code(500);
            return ["ok" => false, "error" => "No se pudo guardar la producción."];
        }

        return ["ok" => true, "id" => $resultado["id"], "accion" => $resultado["accion"]];
    }

    public function pacsActiva($id)
    {
        return ["produccion" => (new Produccion())->produccionActiva($id)];
    }
}
