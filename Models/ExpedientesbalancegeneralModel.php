<?php

/**
 * Clase ExpedientesbalancegeneralModel
 */
class ExpedientesbalancegeneralModel extends Mysql
{

    private $id;
    private $filtro;
    private $ccvepaciente;
    private $limit;
    private $recepcion_id;

    const TABLA = "tb_enf_balanceliquidos";

    /**
     * Método Constructor de ExpedientesbalancegeneralModel.
     * Inicializa Mysql::__construct
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Obtiene la lista de registros para llenar DataTable o Selects
     *
     * @param modelo $ExpedientesbalancegeneralModel
     * 
     * @return array $arrResponse
     * * Retorna array de tipo:
     *   fetchAll(PDO::FETCH_ASSOC): returns an array containing all of the remaining rows in the result set. 
     * 
     */
    public function selectRecords(ExpedientesbalancegeneralModel $model): array
    {

        try {

            $arrResponse = array();

            /*-------------------------------------------
            [ Variables ]*/
            $filtro = $model->getFiltro();
            $limit = $model->getLimit();

            /*-------------------------------------------
            [ Instruccion sql ]*/

            $sql = "SELECT ";
            $sql .= "t.*, ";
            $sql .= "CONCAT_WS(' ', usr.cEmpleo, usr.cNombre, usr.cPriApellido, usr.cSegApellido) as usuario_registro ";
            $sql .= "FROM " .  self::TABLA . " t ";
            $sql .= "INNER JOIN cat_medico usr on (usr.ccvemedico = t.ccvemedico) ";

            if ($filtro != '') {
                $sql .= $filtro;
            }
            $sql .= "ORDER BY t.fchHoraRegBalance DESC ";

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
     * @param modelo $ExpedientesbalancegeneralModel
     * 
     * @return array $arrResponse
     * * Array de tipo asociativo con los nombres 
     *   de las columnas indicadas en la instrucción sql.
     * * Retorna array de tipo:
     *   fetch(PDO::FETCH_ASSOC): returns an array indexed by column name as returned in your result set
     * 
     */
    public function selectRecord(ExpedientesbalancegeneralModel $model): array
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


    /**
     * Obtiene total de Ingresos y Egresos
     *
     * @param modelo $ExpedientesbalancegeneralModel
     * 
     * @return array $arrResponse
     * * Retorna array de tipo:
     *   fetch(PDO::FETCH_ASSOC): returns an array containing all of the remaining rows in the result set. 
     * 
     */
    public function selectTotalIngresosEgresos(ExpedientesbalancegeneralModel $model): array
    {

        try {

            $arrResponse = array();

            /*-------------------------------------------
            [ Variables ]*/
            $filtro = $model->getFiltro();
            $limit = $model->getLimit();

            /*-------------------------------------------
            [ Instruccion sql ]*/

            $sql = "SELECT ";
            $sql .= "(sum(t.iOral_Ing) + sum(t.iSolucionIV_Ing) + sum(t.iSangre_Ing) + sum(t.iPlasma_Ing) + sum(t.iSonda_Ing) + sum(t.iReposicion_Ing) + sum(t.iNTP_Ing) + sum(t.iAminas_Ing) + sum(t.iQuimio_Ing) + sum(t.iOtros_Ing)) as TotalIngresos, ";
            $sql .= "(sum(t.iOrina_Egr) + sum(t.iEvacuacion_Egr) + sum(t.iVomito_Egr) + sum(t.iHemorragia_Egr) + sum(t.iSuccion_Egr) + sum(t.iCanalizacion_Egr) + sum(t.iRespSudor_Egr) + sum(t.iSondaOrogastrica_Egr) + sum(t.iPenRosse_Egr) + sum(t.iOtros_Egr)) as TotalEgresos ";
            $sql .= "FROM " .  self::TABLA . " t ";

            if ($filtro != '') {
                $sql .= $filtro;
            }
            // $sql .= "ORDER BY t.fchHoraRegBalance DESC ";

            if ($limit != '') {
                $sql .= "LIMIT " . $limit;
            }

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
     * Obtiene total de Ingresos y Egresos
     *
     * @param modelo $ExpedientesbalancegeneralModel
     * 
     * @return array $arrResponse
     * * Retorna array de tipo:
     *   fetch(PDO::FETCH_ASSOC): returns an array containing all of the remaining rows in the result set. 
     * 
     */
    public function selectResumenIngresosEgresos(ExpedientesbalancegeneralModel $model): array
    {

        try {

            $arrResponse = array();

            /*-------------------------------------------
            [ Variables ]*/
            $filtro = $model->getFiltro();
            $limit = $model->getLimit();

            /*-------------------------------------------
            [ Instruccion sql ]*/

            $sql = "SELECT ";
            $sql .= "sum(t.iOral_Ing) as iOral_Ing, sum(t.iSolucionIV_Ing) as iSolucionIV_Ing, sum(t.iSangre_Ing) as iSangre_Ing, sum(t.iPlasma_Ing) as iPlasma_Ing, sum(t.iSonda_Ing) as iSonda_Ing, sum(t.iReposicion_Ing) as iReposicion_Ing, sum(t.iNTP_Ing) as iNTP_Ing, sum(t.iAminas_Ing) as iAminas_Ing, sum(t.iQuimio_Ing) as iQuimio_Ing, sum(t.iOtros_Ing) as iOtros_Ing, ";
            $sql .= "sum(t.iOrina_Egr) as iOrina_Egr, sum(t.iEvacuacion_Egr) as iEvacuacion_Egr, sum(t.iVomito_Egr) as iVomito_Egr, sum(t.iHemorragia_Egr) as iHemorragia_Egr, sum(t.iSuccion_Egr) as iSuccion_Egr, sum(t.iCanalizacion_Egr) as iCanalizacion_Egr, sum(t.iRespSudor_Egr) as iRespSudor_Egr, sum(t.iSondaOrogastrica_Egr) as iSondaOrogastrica_Egr, sum(t.iPenRosse_Egr) as iPenRosse_Egr, sum(t.iOtros_Egr) as iOtros_Egr ";
            $sql .= "FROM " .  self::TABLA . " t ";

            if ($filtro != '') {
                $sql .= $filtro;
            }
            // $sql .= "ORDER BY t.fchHoraRegBalance DESC ";

            if ($limit != '') {
                $sql .= "LIMIT " . $limit;
            }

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

    /**
     * Get the value of recepcion_id
     */
    public function getRecepcionId()
    {
        return $this->recepcion_id;
    }

    /**
     * Set the value of recepcion_id
     */
    public function setRecepcionId($recepcion_id): self
    {
        $this->recepcion_id = $recepcion_id;

        return $this;
    }
}
