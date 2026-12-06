<?php

namespace app\Models;

use mysqli;
use mysqli_sql_exception;
use RuntimeException;

class Conexion
{
    protected string $db_host = "localhost";
    protected string $db_user = "root";
    protected string $db_pass = "";
    protected string $db_name = "mvc_db";

    protected ?mysqli $connection = null;

    public function __construct()
    {
        $this->conectar();
    }

    public function conectar(): mysqli
    {
        if ($this->connection instanceof mysqli) {
            return $this->connection;
        }

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            $this->connection = new mysqli(
                $this->db_host,
                $this->db_user,
                $this->db_pass,
                $this->db_name
            );
            $this->connection->set_charset("utf8mb4");
        } catch (mysqli_sql_exception $e) {
            error_log("Error de conexión a MySQL: " . $e->getMessage());
            throw new RuntimeException("Error de conexión a la base de datos.", 0, $e);
        }

        return $this->connection;
    }
}