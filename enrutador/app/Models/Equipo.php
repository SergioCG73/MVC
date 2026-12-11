<?php

namespace app\Models;

use config\Conexion;
use mysqli;

class Equipo
{
    private mysqli $db;

    public function __construct()
    {
        $this->db = (new Conexion())->conectar();
    }

    public function all(): array
    {
        //$sql = "SELECT Equipo_id, NombreEquipo, Tipo, Estado, ProductoFabricado, Capacidad, Volumen, Características FROM equipos";
        $sql = "SELECT Equipo_id, NombreEquipo, Tipo FROM equipos";
        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function find(string $id): ?array
    {
        //$sql = "SELECT Equipo_id, NombreEquipo, Tipo, Estado, ProductoFabricado, Capacidad, Volumen, Características FROM equipos WHERE Equipo_id = ?";
        $sql = "SELECT Equipo_id, NombreEquipo, Tipo, Estado FROM equipos WHERE Equipo_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $fila = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $fila ?: null;
    }

    public function forType(string $tipo): array
    {
        $sql = "SELECT Equipo_id, NombreEquipo, Tipo, Estado FROM equipos WHERE Tipo = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $tipo);
        $stmt->execute();
        $filas = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $filas;
    }
}
