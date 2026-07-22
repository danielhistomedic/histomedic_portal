<?php

/**
 * Clase ExpedientesmedicamentosModel
 */
class ExpedientesmedicamentosModel extends Mysql
{

    private $id;
    private $filtro;
    private $ccvepaciente;
    private $limit;

    const TABLA = "tb_enf_admonmed";

    /**
     * Método Constructor de ExpedientesmedicamentosModel.
     * Inicializa Mysql::__construct
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Obtiene la lista de registros para llenar DataTable o Selects
     *
     * @param modelo $ExpedientesmedicamentosModel
     * 
     * @return array $arrResponse
     * * Retorna array de tipo:
     *   fetchAll(PDO::FETCH_ASSOC): returns an array containing all of the remaining rows in the result set. 
     * 
     */
    public function selectRecords(ExpedientesmedicamentosModel $model): array
    {

        try {

            $arrResponse = array();

            /*-------------------------------------------
            [ Variables ]*/
            $filtro = $model->getFiltro();
            $limit = $model->getLimit();

            /*-------------------------------------------
            [ Instruccion sql ]*/

            //    { "data": "cDosisAplicada" },
            // { "data": "fchHoraReg" },
            // { "data": "usuario_registro" },
            // { "data": "tratamiento" },
            // { "data": "reaccionadversa" },
            // { "data": "ra_medicamento" },
            // { "data": "ra_descripcion" }
            // ………………………………………………
            // …………………………………
            // t.fchHoraReg, t.reaccionadversa, t.ra_medicamento, t.ra_descripcion,

            // SELECT DATE_FORMAT('2022-03-12 18:30:45', '%H:%i:%s');
            //  SELECT DATE_FORMAT('2023-10-27', '%Y-%m-%d');}

            $sql = "SELECT ";
            $sql .= "tb_enf_admonmed.id AS Id, ";
            $sql .= "DATE_FORMAT(tb_enf_admonmed.fchHoraMinistra, '%Y-%m-%d') as 'fecha_administra', ";
            $sql .= "DATE_FORMAT(tb_enf_admonmed.fchHoraMinistra, '%H:%i') as 'hora_administra', ";
            $sql .= "tb_enf_admonmed.cMinistraMedicamento as 'medicamento', ";
            $sql .= "tb_enf_admonmed.cMinistraDosis as 'dosis', ";
            $sql .= "tb_enf_admonmed.cMinistraVia as 'via', ";
            $sql .= "tb_enf_admonmed.cMinistraHorario as 'horario', ";
            $sql .= "tb_enf_admonmed.cMinistraObservaciones as 'observaciones', ";
            $sql .= "CONCAT(cat_medico.cNombre, ' ', cat_medico.cPriApellido, ' ', cat_medico.cSegApellido, ' ', cat_medico.cEmpleo) as 'registro', ";
            $sql .= "tb_enf_admonmed.fchHoraReg as 'fecha_registro', ";
            $sql .= "tb_enf_admonmed.Id_TratamientoMed as 'folio_tratamiento', ";
            $sql .= "tb_enf_admonmed.fchactualiza as 'fecha_actualiza', ";
            $sql .= "tb_tratamiento.cTratamiento as 'indicaciones', ";
            $sql .= "CONCAT(cat_medico_actualiza.cNombre, ' ', cat_medico_actualiza.cPriApellido, ' ', cat_medico_actualiza.cSegApellido, ' ', cat_medico_actualiza.cEmpleo) as 'actualizo', ";
            $sql .= "tb_tratamiento.fchregistro as 'fecha_registra_indicaciones', ";
            $sql .= "CONCAT(med_indica.cNombre, ' ', med_indica.cPriApellido, ' ', med_indica.cSegApellido, ' ', med_indica.cEmpleo) as 'medico_indica' ";
            $sql .= "FROM tb_enf_admonmed ";
            $sql .= "LEFT JOIN cat_medico ON (cat_medico.ccvemedico = tb_enf_admonmed.ccvemedico) ";
            $sql .= "LEFT JOIN cat_medico as cat_medico_actualiza ON (cat_medico_actualiza.ccvemedico = tb_enf_admonmed.ccvemedico) ";
            $sql .= "LEFT JOIN tb_tratamiento ON (tb_tratamiento.id = tb_enf_admonmed.Id_TratamientoMed) ";
            $sql .= "LEFT JOIN cat_medico as med_indica ON (med_indica.ccvemedico = tb_tratamiento.ccvemedico) ";

            //   "tb = HisConectores.tb_Recordset_MySQL("Select cdscDiagCIE10 from cie10diagnostico where " & _
            //   "icveDiagCIE10 = '" & icveDiagCIE10 & "'")
            if ($filtro != '') {
                $sql .= $filtro;
            }

            $sql .= "order by tb_enf_admonmed.fchHoraMinistra desc ";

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
     * @param modelo $ExpedientesmedicamentosModel
     * 
     * @return array $arrResponse
     * * Array de tipo asociativo con los nombres 
     *   de las columnas indicadas en la instrucción sql.
     * * Retorna array de tipo:
     *   fetch(PDO::FETCH_ASSOC): returns an array indexed by column name as returned in your result set
     * 
     */
    public function selectRecord(ExpedientesmedicamentosModel $model): array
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
            $sql .= "tr.cTratamiento as tratamiento, tr.icvediagnostico, tr.cTipoDx, dx.cdscDiagCIE10, ";
            $sql .= "t.fchregistro as fecha_registro_usuario, ";
            $sql .= "CONCAT_WS(' ', usr.cEmpleo, usr.cNombre, usr.cPriApellido, usr.cSegApellido) as usuario_registro ";
            $sql .= "FROM " .  self::TABLA . " t ";
            $sql .= "INNER JOIN cat_medico usr on (usr.ccvemedico = t.ccvemedico) ";
            $sql .= "LEFT JOIN tb_tratamiento tr on (tr.Id = t.Id_TratamientoMed) ";
            $sql .= "LEFT JOIN cie10diagnostico dx on (dx.icveDiagCIE10 = tr.icvediagnostico) ";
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
