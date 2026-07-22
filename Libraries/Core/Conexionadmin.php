<?php

/**
 * Clase Core Conexionadmin 
 */
class Conexionadmin
{

    private $conn_admin;

    /**
     * Método Constructor de Core Conexionadmin
     */
    public function __construct()
    {

        $connectionString = "mysql:host=" . DB_HOST_ADMIN . ";port=3306;dbname=" . DB_NAME_ADMIN . ";" . DB_CHARSET . ";";
        try {
            $this->conn_admin = new PDO($connectionString, DB_USER_ADMIN, DB_PASSWORD_ADMIN);
            $this->conn_admin->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn_admin->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }
    }

    /**
     * Método para retornar la Conexión PDO (Represents a connection between PHP and a database server.)
     * 
     */
    public function connectadmin()
    {
        return $this->conn_admin;
    }
}
