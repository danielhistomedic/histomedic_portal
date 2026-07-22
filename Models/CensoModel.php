<?php

/**
 * Clase CensoModel
 */
class CensoModel extends Mysql
{

    private $Id;
    private $rol_id;

    const CONSTANTES_MODEL = array(
        "tabla" => "tb_cirugiascontrol"
    );

    /**
     * Método Constructor de CensoModel.
     * Inicializa Mysql::__construct
     * 
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Obtiene lista de cirugias registradas del dia de hoy
     * 
     * @return array $arrResponse
     * * array de tipo asociativo con los nombres 
     *   de las columnas indicadas en la instrucción sql.
     * 
     */
    public function selectRecords(): array
    {

        try {

            $arrResponse = array();

            $fecha_actual = date('Y-m-d');

            // $date = date_create($fecha_actual);
            // date_add($date, date_interval_create_from_date_string("365 days"));
            // $fecha_final = date_format($date, "Y-m-d");

            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = " SELECT ";
            $sql .= "tb_citasingresos.fchCita, ";
            $sql .= "tb_cirugiascontrol.ccvepaciente, ";
            $sql .= "tb_cirugiascontrol.fchCirugia, ";
            $sql .= "tb_cirugiascontrol.cEstatus, ";
            $sql .= "tb_citasingresos.ccvemedico, ";
            $sql .= "tb_cirugiascontrol.cdscservicioIngresa, ";
            $sql .= "tb_cirugiascontrol.cdscareaafectada, ";
            $sql .= "tb_cirugiascontrol.Id, ";
            $sql .= "tb_citasingresos.iEstatus, ";
            $sql .= "tb_cirugiascontrol.cTipoIntervencion, ";
            $sql .= "tb_cirugiascontrol.cRequerimientosAdicionales, ";
            $sql .= "cat_quirofanos.cdscquirofano, ";
            $sql .= "tb_cirugiascontrol.icvequirofano, ";

            $sql .= "CONCAT_WS(' ', tb_paciente.cPriApellido, tb_paciente.cSegApellido, tb_paciente.cNombre) as Paciente, ";
            $sql .= "tb_paciente.iNumExpediente as Expediente, ";

            $sql .= "CONCAT(cat_medico.cempleo, ' ', cat_medico.cnombre, ' ', cat_medico.cpriapellido, ' ', cat_medico.csegapellido) as Medico_Programado, ";
            $sql .= "CONCAT(cat_medico_reprograma.cempleo, ' ', cat_medico_reprograma.cnombre, ' ', cat_medico_reprograma.cpriapellido, ' ', cat_medico_reprograma.csegapellido) as Medico_Reprograma, ";
            $sql .= "tb_cirugiascontrol.ccveusuarioreprograma, ";
            $sql .= "tb_cirugiascontrol.fchregistroreprograma, ";
            $sql .= "tb_cx_motivocancelacion.Descripcion, ";
            $sql .= "tb_cirugiascontrol.fchReprogramada, ";
            $sql .= "tb_cirugiascontrol.iReqCumplidos, ";
            $sql .= "CONCAT(cat_medico_TS.cempleo, ' ', cat_medico_TS.cnombre, ' ', cat_medico_TS.cpriapellido, ' ', cat_medico_TS.csegapellido) as Trabajadora_Social, ";
            $sql .= "tb_cirugiascontrol.fchfirmaTS,  (Select tb_urg_recepcion.Id from tb_urg_recepcion ";
            $sql .=                                 "where tb_urg_recepcion.ccvepaciente = tb_cirugiascontrol.ccvepaciente and tb_urg_recepcion.Id_tb_cirugiascontrol = tb_cirugiascontrol.Id ";
            $sql .=                                 " limit 1) as IdRecepcion,  ";
            $sql .= "tb_cirugiascontrol.ccvemedicoInterviene, ";
            $sql .= "tb_cirugiascontrol.fchregistro, ";
            $sql .= "tb_cirugiascontrol.duracion, ";
            $sql .= "CONCAT(cat_medico_rgistro.cempleo, ' ', cat_medico_rgistro.cnombre, ' ', cat_medico_rgistro.cpriapellido, ' ', cat_medico_rgistro.csegapellido) as Medico_Registro_Orden ";
            $sql .= "FROM tb_cirugiascontrol ";
            $sql .= "LEFT JOIN tb_paciente ON (tb_paciente.ccvepaciente = tb_cirugiascontrol.ccvepaciente) ";
            $sql .= "LEFT JOIN cat_quirofanos ON (cat_quirofanos.icvequirofano = tb_cirugiascontrol.icvequirofano) ";

            $sql .= "LEFT JOIN tb_citasingresos ON (tb_citasingresos.Id_tb_cirugiascontrol = tb_cirugiascontrol.Id) ";
            $sql .= "LEFT JOIN cat_medico ON (cat_medico.ccvemedico = tb_cirugiascontrol.ccvemedicoInterviene) ";
            $sql .= "LEFT JOIN cat_medico as cat_medico_reprograma ON (cat_medico_reprograma.ccvemedico = tb_cirugiascontrol.ccveusuarioreprograma) ";
            $sql .= "LEFT JOIN cat_medico as cat_medico_TS ON (cat_medico_TS.ccvemedico = tb_cirugiascontrol.ccveusuarioTSFirma) ";
            $sql .= "LEFT JOIN tb_cx_motivocancelacion ON (tb_cx_motivocancelacion.ClaveMotivo = tb_cirugiascontrol.Id_MotivoCancelacion) ";
            $sql .= "LEFT JOIN cat_medico as cat_medico_rgistro ON (cat_medico_rgistro.ccvemedico = tb_cirugiascontrol.ccvemedico) ";

            $sql .= "WHERE ";
            $sql .= "tb_citasingresos.clasificacion = 'CIRUGIA' and ";
            $sql .= "tb_citasingresos.fchCita > '" . $fecha_actual . " 00:00:00' ";

            $sql .= "ORDER BY tb_citasingresos.fchCita, cat_quirofanos.cdscquirofano ";



            /*-------------------------------------------
            [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [];

            /*-------------------------------------------
            [ Ejecuta el Metodo selectModel de MySQL ]*/
            $arrResponse = $this->select($sql, $arr_values);
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna array asociativo con los datos del registro o empty en caso de error ]*/
        return $arrResponse;
    }


    /**
     * Obtiene registro de cirugia
     * 
     * @return array $arrResponse
     * * array de tipo asociativo con los nombres 
     *   de las columnas indicadas en la instrucción sql.
     * 
     */
    public function selectRecord(int $Id): array
    {

        try {

            $arrResponse = array();

            $fecha_actual = date('Y-m-d');

            $date = date_create($fecha_actual);
            date_add($date, date_interval_create_from_date_string("50 days"));
            $fecha_final = date_format($date, "Y-m-d");

            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = " SELECT ";
            $sql .= "tb_citasingresos.*, ";
            $sql .= "tb_citasingresos.id, ";
            $sql .= "tb_citasingresos.fchCita, ";
            $sql .= "tb_cirugiascontrol.ccvepaciente, ";
            $sql .= "tb_citasingresos.cEstatus, ";
            $sql .= "tb_citasingresos.ccvemedico, ";
            $sql .= "tb_cirugiascontrol.cdscservicioIngresa, ";
            $sql .= "tb_cirugiascontrol.cdscareaafectada, ";
            $sql .= "tb_cirugiascontrol.Id, ";
            $sql .= "tb_citasingresos.iEstatus, ";
            $sql .= "tb_cirugiascontrol.cTipoIntervencion, ";
            $sql .= "tb_cirugiascontrol.cRequerimientosAdicionales, ";
            $sql .= "cat_quirofanos.cdscquirofano, ";

            $sql .= "CONCAT_WS(' ', tb_paciente.cPriApellido, tb_paciente.cSegApellido, tb_paciente.cNombre) as Paciente, ";
            $sql .= "tb_paciente.iNumExpediente as Expediente, ";

            $sql .= "CONCAT(cat_medico.cempleo, ' ', cat_medico.cnombre, ' ', cat_medico.cpriapellido, ' ', cat_medico.csegapellido) as Medico_Programado, ";
            $sql .= "CONCAT(cat_medico_reprograma.cempleo, ' ', cat_medico_reprograma.cnombre, ' ', cat_medico_reprograma.cpriapellido, ' ', cat_medico_reprograma.csegapellido) as Medico_Reprograma, ";
            $sql .= "tb_cirugiascontrol.ccveusuarioreprograma, ";
            $sql .= "tb_cirugiascontrol.fchregistroreprograma, ";
            $sql .= "tb_cx_motivocancelacion.Descripcion, ";
            $sql .= "tb_cirugiascontrol.fchReprogramada, ";
            $sql .= "tb_cirugiascontrol.iReqCumplidos, ";
            $sql .= "CONCAT(cat_medico_TS.cempleo, ' ', cat_medico_TS.cnombre, ' ', cat_medico_TS.cpriapellido, ' ', cat_medico_TS.csegapellido) as Trabajadora_Social, ";
            $sql .= "tb_cirugiascontrol.fchfirmaTS,  (Select tb_urg_recepcion.Id from tb_urg_recepcion ";
            $sql .=                                 "where tb_urg_recepcion.ccvepaciente = tb_cirugiascontrol.ccvepaciente and tb_urg_recepcion.Id_tb_cirugiascontrol = tb_cirugiascontrol.Id ";
            $sql .=                                 " limit 1) as IdRecepcion,  ";
            $sql .= "tb_cirugiascontrol.ccvemedicoInterviene, ";
            $sql .= "tb_cirugiascontrol.fchregistro, ";
            $sql .= "tb_cirugiascontrol.duracion, ";
            $sql .= "CONCAT(cat_medico_rgistro.cempleo, ' ', cat_medico_rgistro.cnombre, ' ', cat_medico_rgistro.cpriapellido, ' ', cat_medico_rgistro.csegapellido) as Medico_Registro_Orden ";
            $sql .= "FROM tb_cirugiascontrol ";
            $sql .= "LEFT JOIN tb_paciente ON (tb_paciente.ccvepaciente = tb_cirugiascontrol.ccvepaciente) ";
            $sql .= "LEFT JOIN cat_quirofanos ON (cat_quirofanos.icvequirofano = tb_cirugiascontrol.icvequirofano) ";

            $sql .= "LEFT JOIN tb_citasingresos ON (tb_citasingresos.Id_tb_cirugiascontrol = tb_cirugiascontrol.Id) ";
            $sql .= "LEFT JOIN cat_medico ON (cat_medico.ccvemedico = tb_cirugiascontrol.ccvemedicoInterviene) ";
            $sql .= "LEFT JOIN cat_medico as cat_medico_reprograma ON (cat_medico_reprograma.ccvemedico = tb_cirugiascontrol.ccveusuarioreprograma) ";
            $sql .= "LEFT JOIN cat_medico as cat_medico_TS ON (cat_medico_TS.ccvemedico = tb_cirugiascontrol.ccveusuarioTSFirma) ";
            $sql .= "LEFT JOIN tb_cx_motivocancelacion ON (tb_cx_motivocancelacion.ClaveMotivo = tb_cirugiascontrol.Id_MotivoCancelacion) ";
            $sql .= "LEFT JOIN cat_medico as cat_medico_rgistro ON (cat_medico_rgistro.ccvemedico = tb_cirugiascontrol.ccvemedico) ";

            $sql .= "WHERE ";
            $sql .= "tb_citasingresos.clasificacion = 'CIRUGIA' and ";
            $sql .= "tb_cirugiascontrol.Id = '" . $Id . "' ";

            // $sql .= "ORDER BY tb_citasingresos.fchCita, cat_quirofanos.cdscquirofano ";



            /*-------------------------------------------
            [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [];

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
     * Obtiene lista de cirugias registradas del dia de hoy
     * 
     * @return array $arrResponse
     * * array de tipo asociativo con los nombres 
     *   de las columnas indicadas en la instrucción sql.
     * 
     */
    public function selectRecordsPantalla($pantalla): array
    {

        try {

            $arrResponse = array();

            $fecha_actual = date('Y-m-d');

            $date = date_create($fecha_actual);
            date_add($date, date_interval_create_from_date_string("20 days"));
            $fecha_final = date_format($date, "Y-m-d");

            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = " SELECT ";
            $sql .= "tb_citasingresos.id, ";
            $sql .= "tb_citasingresos.fchCita, ";
            $sql .= "tb_cirugiascontrol.ccvepaciente, ";
            $sql .= "tb_citasingresos.cEstatus, ";
            $sql .= "tb_citasingresos.ccvemedico, ";
            $sql .= "tb_cirugiascontrol.cdscservicioIngresa, ";
            $sql .= "tb_cirugiascontrol.cdscareaafectada, ";
            $sql .= "tb_cirugiascontrol.Id, ";
            $sql .= "tb_citasingresos.iEstatus, ";
            $sql .= "tb_cirugiascontrol.cTipoIntervencion, ";
            $sql .= "cat_quirofanos.cdscquirofano, ";

            $sql .= "CONCAT_WS(' ', tb_paciente.cPriApellido, tb_paciente.cSegApellido, tb_paciente.cNombre) as Paciente, ";
            $sql .= "tb_paciente.iNumExpediente as Expediente, ";

            $sql .= "CONCAT(cat_medico.cempleo, ' ', cat_medico.cnombre, ' ', cat_medico.cpriapellido, ' ', cat_medico.csegapellido) as Medico_Programado, ";
            $sql .= "CONCAT(cat_medico_reprograma.cempleo, ' ', cat_medico_reprograma.cnombre, ' ', cat_medico_reprograma.cpriapellido, ' ', cat_medico_reprograma.csegapellido) as Medico_Reprograma, ";
            $sql .= "tb_cirugiascontrol.ccveusuarioreprograma, ";
            $sql .= "tb_cirugiascontrol.fchregistroreprograma, ";
            $sql .= "tb_cx_motivocancelacion.Descripcion, ";
            $sql .= "tb_cirugiascontrol.fchReprogramada, ";
            $sql .= "tb_cirugiascontrol.iReqCumplidos, ";
            $sql .= "CONCAT(cat_medico_TS.cempleo, ' ', cat_medico_TS.cnombre, ' ', cat_medico_TS.cpriapellido, ' ', cat_medico_TS.csegapellido) as Trabajadora_Social, ";
            $sql .= "tb_cirugiascontrol.fchfirmaTS,  (Select tb_urg_recepcion.Id from tb_urg_recepcion ";
            $sql .=                                 "where tb_urg_recepcion.ccvepaciente = tb_cirugiascontrol.ccvepaciente and tb_urg_recepcion.Id_tb_cirugiascontrol = tb_cirugiascontrol.Id ";
            $sql .=                                 " limit 1) as IdRecepcion,  ";
            $sql .= "tb_cirugiascontrol.ccvemedicoInterviene, ";
            $sql .= "tb_cirugiascontrol.fchregistro, ";
            $sql .= "tb_cirugiascontrol.duracion, ";
            $sql .= "CONCAT(cat_medico_rgistro.cempleo, ' ', cat_medico_rgistro.cnombre, ' ', cat_medico_rgistro.cpriapellido, ' ', cat_medico_rgistro.csegapellido) as Medico_Registro_Orden ";
            $sql .= "FROM tb_cirugiascontrol ";
            $sql .= "LEFT JOIN tb_paciente ON (tb_paciente.ccvepaciente = tb_cirugiascontrol.ccvepaciente) ";
            $sql .= "LEFT JOIN cat_quirofanos ON (cat_quirofanos.icvequirofano = tb_cirugiascontrol.icvequirofano) ";

            $sql .= "LEFT JOIN tb_citasingresos ON (tb_citasingresos.Id_tb_cirugiascontrol = tb_cirugiascontrol.Id) ";
            $sql .= "LEFT JOIN cat_medico ON (cat_medico.ccvemedico = tb_cirugiascontrol.ccvemedicoInterviene) ";
            $sql .= "LEFT JOIN cat_medico as cat_medico_reprograma ON (cat_medico_reprograma.ccvemedico = tb_cirugiascontrol.ccveusuarioreprograma) ";
            $sql .= "LEFT JOIN cat_medico as cat_medico_TS ON (cat_medico_TS.ccvemedico = tb_cirugiascontrol.ccveusuarioTSFirma) ";
            $sql .= "LEFT JOIN tb_cx_motivocancelacion ON (tb_cx_motivocancelacion.ClaveMotivo = tb_cirugiascontrol.Id_MotivoCancelacion) ";
            $sql .= "LEFT JOIN cat_medico as cat_medico_rgistro ON (cat_medico_rgistro.ccvemedico = tb_cirugiascontrol.ccvemedico) ";

            $sql .= "WHERE ";
            $sql .= "tb_citasingresos.clasificacion = 'CIRUGIA' and ";
            $sql .= "cat_quirofanos.pantalla = :pantalla and ";
            $sql .= "tb_citasingresos.fchCita BETWEEN '" . $fecha_actual . " 00:00:00' and '" . $fecha_final . " 23:59:59' ";

            $sql .= "ORDER BY tb_citasingresos.fchCita, cat_quirofanos.cdscquirofano ";


            /*-------------------------------------------
            [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [
                'pantalla' => $pantalla
            ];

            /*-------------------------------------------
            [ Ejecuta el Metodo selectModel de MySQL ]*/
            $arrResponse = $this->select($sql, $arr_values);
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna array asociativo con los datos del registro o empty en caso de error ]*/
        return $arrResponse;
    }

    /**
     * Obtiene lista de citas regiusdtradas de un paciente.
     * 
     * @return string $response
     * * array de tipo asociativo con los nombres 
     *   de las columnas indicadas en la instrucción sql.
     * 
     */
    public function selectQuirofanoPantalla($pantalla): string
    {

        try {

            $response = '';

            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = "SELECT t.* FROM cat_quirofanos t ";
            $sql .= "where ";
            $sql .= "t.pantalla = :pantalla ";

            /*-------------------------------------------
            [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [
                'pantalla' => $pantalla
            ];

            /*-------------------------------------------
            [ Ejecuta el Metodo selectModel de MySQL ]*/
            $arrResponse = $this->select($sql, $arr_values);


            for ($i = 0; $i < count($arrResponse); $i++) {
                $response = $response . ', ' . $arrResponse[$i]['cdscquirofano'];
            }
            $response = trim($response, ' ');
            $response = trim($response, ',');
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna array asociativo con los datos del registro o empty en caso de error ]*/
        return $response;
    }


    /**
     * Obtiene lista de ingresos activos
     * 
     * @return array $arrResponse
     * * array de tipo asociativo con los nombres 
     *   de las columnas indicadas en la instrucción sql.
     * 
     */
    public function selectRecordsIngresos(): array
    {

        try {

            $arrResponse = array();

            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = " Select t.ccveMedicoGuardia, t.icvecama, t.fchHoraRecepcion, t.ccvepaciente, t.id as IdRecepcion, ";
            $sql .= "CONCAT_WS(' ', pc.cPriApellido, pc.cSegApellido, pc.cNombre) as paciente, ";
            $sql .= "CONCAT_WS(' ', mi.cEmpleo, mi.cNombre, mi.cPriApellido, mi.cSegApellido) as medico_ingresa, ";
            $sql .= "FN_TIEMPO( TIMESTAMPDIFF(SECOND, t.fchHoraRecepcion, current_timestamp)  ) AS tiempo_ingresado ";
            $sql .= "FROM ";
            $sql .= "tb_urg_recepcion t ";
            $sql .= "LEFT JOIN cat_medico mi on (mi.ccvemedico = t.ccveMedicoGuardia) ";
            $sql .= "INNER JOIN tb_paciente pc on (pc.ccvepaciente = t.ccvepaciente) ";
            $sql .= "LEFT JOIN cat_servicios s on (s.cdscservicio = t.cdscareaafectada) ";
            $sql .= "WHERE t.iEgresado = 0 and ";
            $sql .= "(s.cdscareaafectada = 'HOSPITALIZACION' or s.cdscareaafectada = 'URGENCIAS') and ";
            $sql .= "(s.cdscservicio <> 'RECUPERACION' and s.cdscservicio <> 'QUIROFANO') ";


            /*-------------------------------------------
            [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [];

            /*-------------------------------------------
            [ Ejecuta el Metodo selectModel de MySQL ]*/
            $arrResponse = $this->select($sql, $arr_values);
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
     * Get the value of Id
     */
    public function getId()
    {
        return $this->Id;
    }

    /**
     * Set the value of Id
     */
    public function setId($Id): self
    {
        $this->Id = $Id;

        return $this;
    }

    /**
     * Get the value of rol_id
     */
    public function getRolId()
    {
        return $this->rol_id;
    }

    /**
     * Set the value of rol_id
     */
    public function setRolId($rol_id): self
    {
        $this->rol_id = $rol_id;

        return $this;
    }
}
