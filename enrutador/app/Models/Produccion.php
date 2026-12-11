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

    public function crearMateriasPrimas(string $mezcladorId, int $pesoInicialMezclador, int $kgHcl, int $kgHidrato): int {
        $Lote = "PACS" . $mezcladorId . "-" . date("YmdHis") . "-" . substr(uniqid(), -4);
        $sql =  "INSERT INTO produccion_pacs (Mezclador_id, Lote, peso_inicial_mezclador, kg_hcl, kg_hidrato) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ssiii", $mezcladorId, $Lote, $pesoInicialMezclador, $kgHcl, $kgHidrato);
        $stmt->execute();
        $id = $stmt->insert_id;
        $stmt->close();

        return $id;        
    }


    }
