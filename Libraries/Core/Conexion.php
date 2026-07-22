<?php

/**
 * Clase Core Conexion 
 */
class Conexion
{

    private static $instances = [];
    private $conn;
    private $session;

    /**
     * Método Constructor de Core Conexion
     */
    public function __construct()
    {

        /*-------------------------------------------
        // [ Validación de Sesion ]*/
        $this->session = new Session;

        $host =  $this->session->get('DB_HOST');
        $name =  $this->session->get('DB_NAME');
        $port =  $this->session->get('DB_PORT');
        $user =  $this->session->get('DB_USER');
        $password =  $this->session->get('DB_PASSWORD');

        // Clave de conexión única para identificar el inquilino de base de datos
        $connectionKey = "{$host}:{$port}:{$name}:{$user}";

        if (isset(self::$instances[$connectionKey])) {
            $this->conn = self::$instances[$connectionKey];
            return;
        }

        $connectionString = "mysql:host=" . $host . ";port=" . $port . ";dbname=" . $name . ";" . DB_CHARSET . ";";
        try {
            $this->conn = new PDO($connectionString, $user, $password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
            // $this->conn->setAttribute(PDO::MYSQL_ATTR_USE_BUFFERED_QUERY,  1);
            // $this->conn->setAttribute(   PDO_MYSQL_ATTR_USE_BUFFERED_QUERY, 1);
            
            // Almacenar en caché estático de conexiones
            self::$instances[$connectionKey] = $this->conn;
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
            // $session = new Session();
            // $session->close();
        }
    }

    /**
     * Método para retornar la Conexión PDO (Represents a connection between PHP and a database server.)
     * 
     */
    public function connect()
    {
        return $this->conn;
    }
}
