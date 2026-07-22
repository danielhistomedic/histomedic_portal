<?php

/**
 * Clase CatalogosModel
 */
class CatalogosModel extends Mysql
{


    private $tabla;
    private $campo_activo;
    private $campo_order;
    private $campo_id;
    private $query;

    /**
     * Método Constructor de CatalogosModel.
     * Inicializa Mysql::__construct
     * 
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Obtiene la lista de registros para llenar DataTable o Selects
     *
     * @param object $modelo

     * 
     * @return array $arrResponse
     * * Retorna array de tipo:
     *   fetchAll(PDO::FETCH_ASSOC): returns an array containing all of the remaining rows in the result set. 
     * 
     */
    public function selectRecordsCatalogo(CatalogosModel $model): array
    {

        try {

            $arrResponse = array();

            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = "SELECT ";
            $sql .= "t.* ";
            $sql .= "FROM " . $model->getTabla()  . " t ";
            $sql .= "WHERE ";
            $sql .= "t." . $model->getCampoActivo()  . " = 1 ";
            $sql .= "ORDER BY t." . $model->getCampoOrder()  . "";

            /*-------------------------------------------
            [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [];

            /*-------------------------------------------
            [ Ejecuta el Metodo select de MySQL ]*/
            $arrResponse = $this->select($sql, $arr_values);
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna array con la lista de registros o empty en caso de error ]*/
        return $arrResponse;
    }

    /**
     * Obtiene utlima fecha de actualización de datos.
     *
     * @param object $modelo

     * 
     * @return array $arrResponse
     * * Retorna array de tipo:
     *   fetchAll(PDO::FETCH_ASSOC): returns an array containing all of the remaining rows in the result set. 
     * 
     */
    public function selectUltimaFechaHoraActualizacionDatos(): array
    {

        try {

            $arrResponse = array();

            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = "select fchActual from fchactual";

            /*-------------------------------------------
            [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [];

            /*-------------------------------------------
            [ Ejecuta el Metodo select de MySQL ]*/
            $arrResponse = $this->selectModel($sql, $arr_values);
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna array con la lista de registros o empty en caso de error ]*/
        return $arrResponse;
    }


    /**
     * Obtiene la lista de registros para llenar DataTable o Selects
     *
     * @param object $modelo

     * 
     * @return array $arrResponse
     * * Retorna array de tipo:
     *   fetchAll(PDO::FETCH_ASSOC): returns an array containing all of the remaining rows in the result set. 
     * 
     */
    public function selectRecordsQuery(CatalogosModel $model): array
    {

        try {

            $arrResponse = array();

            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = $model->getQuery();

            /*-------------------------------------------
            [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [];

            /*-------------------------------------------
            [ Ejecuta el Metodo select de MySQL ]*/
            $arrResponse = $this->select($sql, $arr_values);
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna array con la lista de registros o empty en caso de error ]*/
        return $arrResponse;
    }

    //*==================================================================
    // [ GETTERS & SETTERS ]*/




    /**
     * Get the value of tabla
     */
    public function getTabla()
    {
        return $this->tabla;
    }

    /**
     * Set the value of tabla
     */
    public function setTabla($tabla): self
    {
        $this->tabla = $tabla;

        return $this;
    }

    /**
     * Get the value of campo_activo
     */
    public function getCampoActivo()
    {
        return $this->campo_activo;
    }

    /**
     * Set the value of campo_activo
     */
    public function setCampoActivo($campo_activo): self
    {
        $this->campo_activo = $campo_activo;

        return $this;
    }

    /**
     * Get the value of campo_order
     */
    public function getCampoOrder()
    {
        return $this->campo_order;
    }

    /**
     * Set the value of campo_order
     */
    public function setCampoOrder($campo_order): self
    {
        $this->campo_order = $campo_order;

        return $this;
    }

    /**
     * Get the value of campo_id
     */
    public function getCampoId()
    {
        return $this->campo_id;
    }

    /**
     * Set the value of campo_id
     */
    public function setCampoId($campo_id): self
    {
        $this->campo_id = $campo_id;

        return $this;
    }

    /**
     * Get the value of query
     */
    public function getQuery()
    {
        return $this->query;
    }

    /**
     * Set the value of query
     */
    public function setQuery($query): self
    {
        $this->query = $query;

        return $this;
    }
}
