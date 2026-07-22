<?php

/**
 * Clase ExpedientepacsModel
 */
class ExpedientepacsModel extends Mysql
{

    private $id;
    private $filtro;
    private $ccvepaciente;
    private $limit;

    const TABLA = "tb_estudiosapoyo";

    /**
     * Método Constructor de ExpedientepacsModel.
     * Inicializa Mysql::__construct
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Obtiene la lista de registros para llenar DataTable o Selects
     *
     * @param modelo $ExpedientepacsModel
     * 
     * @return array $arrResponse
     * * Retorna array de tipo:
     *   fetchAll(PDO::FETCH_ASSOC): returns an array containing all of the remaining rows in the result set. 
     * 
     */
    public function selectRecords(ExpedientepacsModel $model): array
    {

        try {

            $arrResponse = array();

            /*-------------------------------------------
            [ Variables ]*/
            $filtro = $model->getFiltro();
            $limit = $model->getLimit();

            /*-------------------------------------------
            [ Instruccion sql ]*/

            //             select
            // tb_estudiosapoyodetalle.cdscEstudio, tb_estudiosapoyores_url.url

            //  from tb_estudiosapoyo

            // INNER JOIN tb_estudiosapoyodetalle ON (tb_estudiosapoyodetalle.id_estudiosapoyo = tb_estudiosapoyo.id)
            // INNER JOIN tb_estudiosapoyores_url ON (tb_estudiosapoyores_url.id_estudiosapoyodetalle = tb_estudiosapoyodetalle.Id)
            // WHERE
            // tb_estudiosapoyo.ccvepaciente = 'MALCE350723' and
            // tb_estudiosapoyo.iCancelada = 1 and
            // tb_estudiosapoyodetalle.cEstatus = 'FINALIZADO'
            // GROUP BY tb_estudiosapoyo.id
            // ORDER BY tb_estudiosapoyo.fchOrden desc;


            $sql = "SELECT ";
            $sql .= "tb_estudiosapoyores_url.id, tb_estudiosapoyores_url.fchregistro, tb_estudiosapoyodetalle.cdscEstudio, tb_estudiosapoyores_url.url, ";
            $sql .= "t.fchregistro as fecha_registro_usuario, ";
            $sql .= "CONCAT_WS(' ', usr.cEmpleo, usr.cNombre, usr.cPriApellido, usr.cSegApellido) as usuario_registro ";
            $sql .= "FROM " .  self::TABLA . " t ";
            $sql .= "INNER JOIN tb_estudiosapoyodetalle ON (tb_estudiosapoyodetalle.id_estudiosapoyo = t.id) ";
            $sql .= "INNER JOIN tb_estudiosapoyores_url ON (tb_estudiosapoyores_url.id_estudiosapoyodetalle = tb_estudiosapoyodetalle.Id) ";
            $sql .= "INNER JOIN cat_medico usr on (usr.ccvemedico = tb_estudiosapoyores_url.ccveuser) ";

            if ($filtro != '') {
                $sql .= $filtro;
            }
            $sql .= "GROUP BY t.id  ";
            $sql .= "ORDER BY tb_estudiosapoyores_url.id desc  ";

            if ($limit != '') {
                $sql .= "LIMIT " . $limit;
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
     * @param modelo $ExpedientepacsModel
     * 
     * @return array $arrResponse
     * * Array de tipo asociativo con los nombres 
     *   de las columnas indicadas en la instrucción sql.
     * * Retorna array de tipo:
     *   fetch(PDO::FETCH_ASSOC): returns an array indexed by column name as returned in your result set
     * 
     */
    public function selectRecord(ExpedientepacsModel $model): array
    {

        try {

            $arrResponse = array();

            /*-------------------------------------------
            [ Variables ]*/
            $id = $model->getId();

            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = "SELECT ";
            $sql .= "tb_estudiosapoyores_url.id, tb_estudiosapoyores_url.fchregistro, tb_estudiosapoyodetalle.cdscEstudio, tb_estudiosapoyores_url.url, ";
            $sql .= "t.fchregistro as fecha_registro_usuario, ";
            $sql .= "CONCAT_WS(' ', usr.cEmpleo, usr.cNombre, usr.cPriApellido, usr.cSegApellido) as usuario_registro ";
            $sql .= "FROM " .  self::TABLA . " t ";
            $sql .= "INNER JOIN cat_medico usr on (usr.ccvemedico = tb_estudiosapoyores_url.ccveuser) ";
            $sql .= "INNER JOIN tb_estudiosapoyodetalle ON (tb_estudiosapoyodetalle.id_estudiosapoyo = t.id) ";
            $sql .= "INNER JOIN tb_estudiosapoyores_url ON (tb_estudiosapoyores_url.id_estudiosapoyodetalle = tb_estudiosapoyodetalle.Id) ";
            $sql .= "WHERE ";
            $sql .= "tb_estudiosapoyores_url.id = :id ";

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
