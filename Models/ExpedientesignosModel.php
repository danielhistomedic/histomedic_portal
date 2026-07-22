<?php

/**
 * Clase ExpedientesignosModel
 */
class ExpedientesignosModel extends Mysql
{

    private $id;
    private $filtro;
    private $ccvepaciente;
    private $limit;

    const TABLA = "tb_enf_signosvitales";

    /**
     * Método Constructor de ExpedientesignosModel.
     * Inicializa Mysql::__construct
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Obtiene la lista de registros para llenar DataTable o Selects
     *
     * @param modelo $ExpedientesignosModel
     * 
     * @return array $arrResponse
     * * Retorna array de tipo:
     *   fetchAll(PDO::FETCH_ASSOC): returns an array containing all of the remaining rows in the result set. 
     * 
     */
    public function selectRecords(ExpedientesignosModel $model): array
    {

        try {

            $arrResponse = array();

            /*-------------------------------------------
            [ Variables ]*/
            $filtro = $model->getFiltro();
            $limit = $model->getLimit();

            /*-------------------------------------------
            [ Instruccion sql Previa ]*/
            $sql = "SELECT ";
            $sql .= "COUNT(t.id) as total_registros ";
            $sql .= "FROM " .  self::TABLA . " t ";
            if ($filtro != '') {
                $sql .= $filtro;
            }
            $sql .= "ORDER BY t.fchRegSignos DESC ";
            $arr_values = [];
            $arrTemp = $this->selectModel($sql, $arr_values);
            $limit_ini = ($arrTemp['total_registros'] - $limit);
            if ($limit_ini < 0) {
                $limit_ini = 0;
            }

            /*-------------------------------------------
            [ Instruccion sql ]*/

            $sql = "SELECT ";
            $sql .= "t.*, ";
            $sql .= "IF(ipresion1 = 0, null, ipresion1) as ipresion1_, ";
            $sql .= "IF(ipresion2 = 0, null, ipresion2) as ipresion2_, ";

            $sql .= "IF(ipresion1BrazoIzq = 0, null, ipresion1BrazoIzq) as ipresion1BrazoIzq_, ";
            $sql .= "IF(ipresion2BrazoIzq = 0, null, ipresion2BrazoIzq) as ipresion2BrazoIzq_, ";

            $sql .= "IF(ICH = 0, null, ICH) as ICH_, ";

            $sql .= "t.fchreg as fecha_registro_usuario, ";
            $sql .= "CONCAT_WS(' ', usr.cEmpleo, usr.cNombre, usr.cPriApellido, usr.cSegApellido) as usuario_registro ";
            $sql .= "FROM " .  self::TABLA . " t ";
            $sql .= "INNER JOIN cat_medico usr on (usr.ccvemedico = t.ccvemedico) ";

            if ($filtro != '') {
                $sql .= $filtro;
            }
            $sql .= "ORDER BY t.fchRegSignos  ";

            if ($limit != '') {
                $sql .= "LIMIT " . $limit_ini . ", " . $limit;
            }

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
     * Obtiene datos de un Registro determinado.
     * 
     * @param modelo $ExpedientesignosModel
     * 
     * @return array $arrResponse
     * * Array de tipo asociativo con los nombres 
     *   de las columnas indicadas en la instrucción sql.
     * * Retorna array de tipo:
     *   fetch(PDO::FETCH_ASSOC): returns an array indexed by column name as returned in your result set
     * 
     */
    public function selectRecord(ExpedientesignosModel $model): array
    {

        try {

            $arrResponse = array();

            /*-------------------------------------------
            [ Variables ]*/
            $id = $model->getId();

            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = "SELECT ";
            $sql .= "t.*, ";
            $sql .= "IF(ipresion1 = 0, null, ipresion1) as ipresion1_, ";
            $sql .= "IF(ipresion2 = 0, null, ipresion2) as ipresion2_, ";

            $sql .= "IF(ipresion1BrazoIzq = 0, null, ipresion1BrazoIzq) as ipresion1BrazoIzq_, ";
            $sql .= "IF(ipresion2BrazoIzq = 0, null, ipresion2BrazoIzq) as ipresion2BrazoIzq_, ";

            $sql .= "IF(ICH = 0, null, ICH) as ICH_, ";

            $sql .= "t.fchreg as fecha_registro_usuario, ";
            $sql .= "CONCAT_WS(' ', usr.cEmpleo, usr.cNombre, usr.cPriApellido, usr.cSegApellido) as usuario_registro ";
            $sql .= "FROM " .  self::TABLA . " t ";
            $sql .= "INNER JOIN cat_medico usr on (usr.ccvemedico = t.ccvemedico) ";
            $sql .= "WHERE ";
            $sql .= "t.id = :id ";

            /*-------------------------------------------
            [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [
                'id' => $id
            ];

            /*-------------------------------------------
            [ Ejecuta el Metodo selectModel de MySQL ]*/
            $arrResponse = $this->selectModel($sql, $arr_values);
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna array asociativo con los datos del registro o empty en caso de error ]*/
        return $arrResponse;
    }


    //*==================================================================
    // [ GETTERS & SETTERS ]*/

    /**
     * Get the value of id
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set the value of id
     */
    public function setId($id): self
    {
        $this->id = $id;

        return $this;
    }

    /**
     * Get the value of filtro
     */
    public function getFiltro()
    {
        return $this->filtro;
    }

    /**
     * Set the value of filtro
     */
    public function setFiltro($filtro): self
    {
        $this->filtro = $filtro;

        return $this;
    }

    /**
     * Get the value of ccvepaciente
     */
    public function getCcvepaciente()
    {
        return $this->ccvepaciente;
    }

    /**
     * Set the value of ccvepaciente
     */
    public function setCcvepaciente($ccvepaciente): self
    {
        $this->ccvepaciente = $ccvepaciente;

        return $this;
    }

    /**
     * Get the value of limit
     */
    public function getLimit()
    {
        return $this->limit;
    }

    /**
     * Set the value of limit
     */
    public function setLimit($limit): self
    {
        $this->limit = $limit;

        return $this;
    }
}
