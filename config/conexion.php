
<?php

// Clase encargada de realizar la conexión con la base de datos
class Conectar
{
    protected $dbh;

    // ==========================================
    // CONEXIÓN A LA BASE DE DATOS
    // ==========================================
    protected function Conexion()
    {
        try {

            $this->dbh = new PDO(
                "mysql:host=localhost;dbname=ventas;charset=utf8mb4",
                "root",
                ""
            );

            // Configurar PDO para mostrar errores
            $this->dbh->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            // Configurar resultados como arreglos asociativos
            $this->dbh->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );

            return $this->dbh;

        } catch (PDOException $e) {

            error_log("Error de conexión: " . $e->getMessage());

            die("No se pudo conectar con la base de datos.");

        }
    }

    // ==========================================
    // CONFIGURAR NOMBRES DE CARACTERES
    // ==========================================
    public function set_names()
    {
        return $this->dbh->query("SET NAMES utf8mb4");
    }
}

?>
