<?php

namespace app\Models;

use config\Conexion;
use mysqli;

class Produccion
{
    private mysqli $db;

    public function __construct()
    {
        $this->db = (new Conexion())->conectar();
    }

    public function crearMateriasPrimas(string $mezcladorId, int $pesoInicialMezclador, int $kgHcl, int $kgHidrato): int
    {
        $Lote = "PACS" . $mezcladorId . "-" . date("YmdHis") . "-" . substr(uniqid(), -4);
        $sql =  "INSERT INTO produccion_pacs (Mezclador_id, Lote, peso_inicial_mezclador, kg_hcl, kg_hidrato) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ssiii", $mezcladorId, $Lote, $pesoInicialMezclador, $kgHcl, $kgHidrato);
        $stmt->execute();
        $id = $stmt->insert_id;
        $stmt->close();

        return $id;
    }    

    public function marcarEquipoOcupado(string $mezcladorId): void
    {
        $sql = "UPDATE equipos SET Estado = 'OCUPADO' WHERE Equipo_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $mezcladorId);
        $stmt->execute();
        $stmt->close();
    }

    public function produccionActiva(string $mezcladorId): ?array
    {
        $sql = "SELECT id, Lote, peso_inicial_mezclador, kg_hcl, kg_hidrato
            FROM produccion_pacs
            WHERE Mezclador_id = ?
              AND Estado IN ('MATERIAS_PRIMAS','MEZCLADO')
            ORDER BY id DESC
            LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $mezcladorId);
        $stmt->execute();
        $fila = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $fila ?: null;
    }

    private function actualizarMateriasPrimas(
        int $produccionId,
        int $pesoInicialMezclador,
        int $kgHcl,
        int $kgHidrato
    ): void {
        $sql = "UPDATE produccion_pacs
            SET peso_inicial_mezclador = ?, kg_hcl = ?, kg_hidrato = ?
            WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("iiii", $pesoInicialMezclador, $kgHcl, $kgHidrato, $produccionId);
        $stmt->execute();
        $stmt->close();
    }

    public function guardarMateriasPrimas(
        string $mezcladorId,
        int $pesoInicialMezclador,
        int $kgHcl,
        int $kgHidrato
    ): array {
        $this->db->begin_transaction();
        try {
            $activa = $this->produccionActiva($mezcladorId);

            if ($activa !== null) {
                $this->actualizarMateriasPrimas((int) $activa["id"], $pesoInicialMezclador, $kgHcl, $kgHidrato);
                $id = (int) $activa["id"];
                $accion = "actualizada";
            } else {
                $id = $this->crearMateriasPrimas($mezcladorId, $pesoInicialMezclador, $kgHcl, $kgHidrato);
                $this->marcarEquipoOcupado($mezcladorId);
                $accion = "creada";
            }

            $this->db->commit();
            return ["id" => $id, "accion" => $accion];
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
