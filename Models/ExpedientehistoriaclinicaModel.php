<?php

/**
 * Clase ExpedientehistoriaclinicaModel
 */
class ExpedientehistoriaclinicaModel extends Mysql
{

    private $id;
    private $filtro;
    private $ccvepaciente;
    private $limit;

    const TABLA = "tb_antecedente";

    /**
     * Método Constructor de ExpedientehistoriaclinicaModel.
     * Inicializa Mysql::__construct
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Obtiene la lista de registros para llenar DataTable o Selects
     *
     * @param modelo $ExpedientehistoriaclinicaModel
     * 
     * @return array $arrResponse
     * * Retorna array de tipo:
     *   fetchAll(PDO::FETCH_ASSOC): returns an array containing all of the remaining rows in the result set. 
     * 
     */
    public function selectRecords(ExpedientehistoriaclinicaModel $model): array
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
            $sql .= "tb_tratamiento.cTratamiento, ";
            $sql .= "tb_padecimiento.cpadecimiento, ";
            $sql .= "tb_exploracionfisicageneral.cabeza, ";
            $sql .= "tb_exploracionfisicageneral.cuello, ";
            $sql .= "tb_exploracionfisicageneral.torax, ";
            $sql .= "tb_exploracionfisicageneral.abdomen, ";
            $sql .= "tb_exploracionfisicageneral.extremidades, ";
            $sql .= "tb_exploracionfisicageneral.genitales, ";
            $sql .= "tb_exploracionfisicageneral.cexploracionfisica, ";
            $sql .= "tb_enf_somatometria.iestatura, ";
            $sql .= "tb_enf_somatometria.ipeso, ";
            $sql .= "tb_enf_somatometria.iimc, ";
            $sql .= "tb_enf_somatometria.iPerimCefalico, ";
            $sql .= "tb_enf_somatometria.icintura, ";
            $sql .= "tb_enf_somatometria.iPerimetroAbdominal, ";
            $sql .= "tb_enf_somatometria.isuperficie, ";
            $sql .= "tb_enf_signosvitales.cpulso, ";
            $sql .= "tb_enf_signosvitales.cfresp, ";
            $sql .= "tb_enf_signosvitales.itemperatura, ";
            $sql .= "tb_enf_signosvitales.ipresion2, ";
            $sql .= "tb_enf_signosvitales.ipresion1, ";
            $sql .= "tb_enf_signosvitales.ipresionMedia, ";
            $sql .= "tb_enf_signosvitales.cColor, ";
            $sql .= "tb_enf_signosvitales.cCopilan, ";
            $sql .= "tb_apysistem.cdigestivo, ";
            $sql .= "tb_apysistem.crespiratorio, ";
            $sql .= "tb_apysistem.ccardiovascular, ";
            $sql .= "tb_apysistem.cnervioso, ";
            $sql .= "tb_apysistem.cganglio, ";
            $sql .= "tb_apysistem.cmusesqart, ";
            $sql .= "tb_apysistem.curinagenital, ";
            $sql .= "tb_apysistem.cendocrino, ";
            $sql .= "tb_apysistem.cpielfan, ";
            $sql .= "dx.cdscDiagCIE10, ";
            $sql .= "t.fchregistro as fecha_registro_usuario, ";
            $sql .= "CONCAT_WS(' ', usr.cEmpleo, usr.cNombre, usr.cPriApellido, usr.cSegApellido) as usuario_registro ";
            $sql .= "FROM " .  self::TABLA . " t ";
            $sql .= "INNER JOIN cat_medico usr on (usr.ccvemedico = t.ccvemedico) ";
            $sql .= "LEFT JOIN cie10diagnostico dx on (dx.icveDiagCIE10 = t.icvediagnostico) ";
            $sql .= "LEFT JOIN tb_apysistem  on (tb_apysistem.id = t.IdInterrogatorio) ";
            $sql .= "LEFT JOIN tb_enf_signosvitales on (tb_enf_signosvitales.id = t.IdSignos) ";
            $sql .= "LEFT JOIN tb_enf_somatometria on (tb_enf_somatometria.id = t.IdSomatometria) ";
            $sql .= "LEFT JOIN tb_exploracionfisicageneral on (tb_exploracionfisicageneral.id = t.IdExploracionFisica) ";
            $sql .= "LEFT JOIN tb_padecimiento on (tb_padecimiento.id = t.IdPadecimiento) ";
            $sql .= "LEFT JOIN tb_tratamiento on (tb_tratamiento.Id = t.IdTratamiento) ";

            if ($filtro != '') {
                $sql .= $filtro;
            }
            $sql .= "ORDER BY t.fchregistro DESC  ";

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
     * Obtiene la lista de registros para llenar DataTable o Selects
     *
     * @param modelo $ExpedientehistoriaclinicaModel
     * @param string $ccvemedico
     * 
     * @return array $arrResponse
     * * Retorna array de tipo:
     *   fetchAll(PDO::FETCH_ASSOC): returns an array containing all of the remaining rows in the result set. 
     * 
     */
    public function selectRecordsMedico(ExpedientehistoriaclinicaModel $model): array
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
            $sql .= "tb_tratamiento.cTratamiento, ";
            $sql .= "tb_padecimiento.cpadecimiento, ";
            $sql .= "tb_exploraciongenral.cabeza, ";
            $sql .= "tb_exploraciongenral.cuello, ";
            $sql .= "tb_exploraciongenral.torax, ";
            $sql .= "tb_exploraciongenral.abdomen, ";
            $sql .= "tb_exploraciongenral.extremidades, ";
            $sql .= "tb_exploraciongenral.genitales, ";
            $sql .= "tb_exploraciongenral.cexploracionfisica, ";
            $sql .= "tb_enf_somatometria.iestatura, ";
            $sql .= "tb_enf_somatometria.ipeso, ";
            $sql .= "tb_enf_somatometria.iimc, ";
            $sql .= "tb_enf_somatometria.iPerimCefalico, ";
            $sql .= "tb_enf_somatometria.icintura, ";
            $sql .= "tb_enf_somatometria.iPerimetroAbdominal, ";
            $sql .= "tb_enf_somatometria.isuperficie, ";
            $sql .= "tb_enf_signosvitales.cpulso, ";
            $sql .= "tb_enf_signosvitales.cfresp, ";
            $sql .= "tb_enf_signosvitales.itemperatura, ";
            $sql .= "tb_enf_signosvitales.ipresion2, ";
            $sql .= "tb_enf_signosvitales.ipresion1, ";
            $sql .= "tb_enf_signosvitales.ipresionMedia, ";
            $sql .= "tb_enf_signosvitales.cColor, ";
            $sql .= "tb_enf_signosvitales.cCopilan, ";
            $sql .= "tb_apysistem.cdigestivo, ";
            $sql .= "tb_apysistem.crespiratorio, ";
            $sql .= "tb_apysistem.ccardiovascular, ";
            $sql .= "tb_apysistem.cnervioso, ";
            $sql .= "tb_apysistem.cganglio, ";
            $sql .= "tb_apysistem.cmusesqart, ";
            $sql .= "tb_apysistem.curinagenital, ";
            $sql .= "tb_apysistem.cendocrino, ";
            $sql .= "tb_apysistem.cpielfan, ";
            $sql .= "dx.cdscDiagCIE10, ";
            $sql .= "t.fchregistro as fecha_registro_usuario, ";
            $sql .= "CONCAT_WS(' ', usr.cEmpleo, usr.cNombre, usr.cPriApellido, usr.cSegApellido) as usuario_registro ";
            $sql .= "FROM " .  self::TABLA . " t ";
            $sql .= "INNER JOIN cat_medico usr on (usr.ccvemedico = t.ccvemedico) ";
            $sql .= "LEFT JOIN cie10diagnostico dx on (dx.icveDiagCIE10 = t.icvediagnostico) ";
            $sql .= "LEFT JOIN tb_apysistem  on (tb_apysistem.id = t.IdInterrogatorio) ";
            $sql .= "LEFT JOIN tb_enf_signosvitales on (tb_enf_signosvitales.id = t.IdSignos) ";
            $sql .= "LEFT JOIN tb_enf_somatometria on (tb_enf_somatometria.id = t.IdSomatometria) ";
            $sql .= "LEFT JOIN tb_exploraciongenral on (tb_exploraciongenral.id = t.IdExploracionFisica) ";
            $sql .= "LEFT JOIN tb_padecimiento on (tb_padecimiento.id = t.IdPadecimiento) ";
            $sql .= "LEFT JOIN tb_tratamiento on (tb_tratamiento.Id = t.IdTratamiento) ";

            if ($filtro != '') {
                $sql .= $filtro;
            }
            $sql .= "ORDER BY t.fchregistro DESC  ";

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
     * @param modelo $ExpedientehistoriaclinicaModel
     * 
     * @return array $arrResponse
     * * Array de tipo asociativo con los nombres 
     *   de las columnas indicadas en la instrucción sql.
     * * Retorna array de tipo:
     *   fetch(PDO::FETCH_ASSOC): returns an array indexed by column name as returned in your result set
     * 
     */
    public function selectRecord(ExpedientehistoriaclinicaModel $model): array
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
            $sql .= "tb_tratamiento.cTratamiento, ";
            $sql .= "tb_padecimiento.cpadecimiento, ";
            $sql .= "tb_exploraciongenral.cabeza, ";
            $sql .= "tb_exploraciongenral.cuello, ";
            $sql .= "tb_exploraciongenral.torax, ";
            $sql .= "tb_exploraciongenral.abdomen, ";
            $sql .= "tb_exploraciongenral.extremidades, ";
            $sql .= "tb_exploraciongenral.genitales, ";
            $sql .= "tb_exploraciongenral.cexploracionfisica, ";
            $sql .= "tb_enf_somatometria.iestatura, ";
            $sql .= "tb_enf_somatometria.ipeso, ";
            $sql .= "tb_enf_somatometria.iimc, ";
            $sql .= "tb_enf_somatometria.iPerimCefalico, ";
            $sql .= "tb_enf_somatometria.icintura, ";
            $sql .= "tb_enf_somatometria.iPerimetroAbdominal, ";
            $sql .= "tb_enf_somatometria.isuperficie, ";
            $sql .= "tb_enf_signosvitales.cpulso, ";
            $sql .= "tb_enf_signosvitales.cfresp, ";
            $sql .= "tb_enf_signosvitales.itemperatura, ";
            $sql .= "tb_enf_signosvitales.ipresion2, ";
            $sql .= "tb_enf_signosvitales.ipresion1, ";
            $sql .= "tb_enf_signosvitales.ipresionMedia, ";
            $sql .= "tb_enf_signosvitales.cColor, ";
            $sql .= "tb_enf_signosvitales.cCopilan, ";
            $sql .= "tb_apysistem.cdigestivo, ";
            $sql .= "tb_apysistem.crespiratorio, ";
            $sql .= "tb_apysistem.ccardiovascular, ";
            $sql .= "tb_apysistem.cnervioso, ";
            $sql .= "tb_apysistem.cganglio, ";
            $sql .= "tb_apysistem.cmusesqart, ";
            $sql .= "tb_apysistem.curinagenital, ";
            $sql .= "tb_apysistem.cendocrino, ";
            $sql .= "tb_apysistem.cpielfan, ";
            $sql .= "dx.cdscDiagCIE10, ";
            $sql .= "t.fchregistro as fecha_registro_usuario, ";
            $sql .= "CONCAT_WS(' ', usr.cEmpleo, usr.cNombre, usr.cPriApellido, usr.cSegApellido) as usuario_registro ";
            $sql .= "FROM " .  self::TABLA . " t ";
            $sql .= "INNER JOIN cat_medico usr on (usr.ccvemedico = t.ccvemedico) ";
            $sql .= "LEFT JOIN cie10diagnostico dx on (dx.icveDiagCIE10 = t.icvediagnostico) ";
            $sql .= "LEFT JOIN tb_apysistem  on (tb_apysistem.id = t.IdInterrogatorio) ";
            $sql .= "LEFT JOIN tb_enf_signosvitales on (tb_enf_signosvitales.id = t.IdSignos) ";
            $sql .= "LEFT JOIN tb_enf_somatometria on (tb_enf_somatometria.id = t.IdSomatometria) ";
            $sql .= "LEFT JOIN tb_exploraciongenral on (tb_exploraciongenral.id = t.IdExploracionFisica) ";
            $sql .= "LEFT JOIN tb_padecimiento on (tb_padecimiento.id = t.IdPadecimiento) ";
            $sql .= "LEFT JOIN tb_tratamiento on (tb_tratamiento.Id = t.IdTratamiento) ";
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
