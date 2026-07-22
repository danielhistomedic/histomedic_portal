<?php

/**
 * Clase CirugiasModel
 */
class CirugiasModel extends Mysql
{

    //*==================================================================
    // [ Varibales Tabla ssf_cirugiascontrol ]*/

    private $Id_ssf_cirugiascontrol;
    private $clues;
    private $ccveusuario;
    private $fchregistro;
    private $usuario_id;
    private $quirofano_id;
    private $fecha_cirugia;
    private $fecha_cirugia_hora_ini;
    private $fecha_cirugia_hora_fin;
    private $duracion_cirugia;
    private $cirugia;
    private $paciente_id;
    private $paciente;
    private $nombre;
    private $paterno;
    private $materno;
    private $fecha_nacimiento;
    private $doctor_id;
    private $sexo_id;

    private $requerimientos_especiales;
    private $indicaciones_paciente;
    private $indicaciones_enfermeria;

    //*==================================================================
    // [ Varibales Operacion Principal ]*/

    private $Id;
    private $rol_id;

    const CONSTANTES_MODEL = array(
        "tabla" => "tb_cirugiascontrol",
        "tabla_ssf" => "ssf_cirugiascontrol"
    );

    /**
     * Método Constructor de CirugiasModel.
     * Inicializa Mysql::__construct
     * 
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Obtiene Detalle de la cirugía seleccionada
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
            // $sql .= "CONCAT_WS(' ', t.cPriApellido, t.cSegApellido, t.cNombre) as nombre_completo_pmn, ";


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
            $sql .=                                 "where tb_urg_recepcion.iEgresado = 1 and tb_urg_recepcion.ccvepaciente = tb_cirugiascontrol.ccvepaciente and tb_urg_recepcion.Id_tb_cirugiascontrol = tb_cirugiascontrol.Id ";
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
     * Obtiene lista de cirugias registradas del dia de hoy
     * 
     * @return array $arrResponse
     * * array de tipo asociativo con los nombres 
     *   de las columnas indicadas en la instrucción sql.
     * 
     */
    public function selectRecordsMedico(string $ccvemedico): array
    {

        try {

            $arrResponse = array();

            $fecha_actual = date('Y-m-d');

            // $date = date_create($fecha_actual);
            // date_add($date, date_interval_create_from_date_string("365 days"));
            // $fecha_final = date_format($date, "Y-m-d");
            // $sql .= "CONCAT_WS(' ', t.cPriApellido, t.cSegApellido, t.cNombre) as nombre_completo_pmn, ";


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
            $sql .=                                 "where tb_urg_recepcion.iEgresado = 1 and tb_urg_recepcion.ccvepaciente = tb_cirugiascontrol.ccvepaciente and tb_urg_recepcion.Id_tb_cirugiascontrol = tb_cirugiascontrol.Id ";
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
            $sql .= "tb_cirugiascontrol.ccvemedicoInterviene = :ccvemedico and ";

            $sql .= "tb_citasingresos.clasificacion = 'CIRUGIA' and ";
            $sql .= "tb_citasingresos.fchCita > '" . $fecha_actual . " 00:00:00' ";

            $sql .= "ORDER BY tb_citasingresos.fchCita, cat_quirofanos.cdscquirofano ";

            /*-------------------------------------------
            [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [
                'ccvemedico' => $ccvemedico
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
     * Obtiene registro de cirugia
     * 
     * @return array $arrResponse
     * * array de tipo asociativo con los nombres 
     *   de las columnas indicadas en la instrucción sql.
     * 
     */
    public function selectRecordMedico(int $Id, string $ccvemedico): array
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
            $sql .= "tb_cirugiascontrol.ccvemedicoInterviene = :ccvemedico and ";
            $sql .= "tb_citasingresos.clasificacion = 'CIRUGIA' and ";
            $sql .= "tb_cirugiascontrol.Id = '" . $Id . "' ";

            // $sql .= "ORDER BY tb_citasingresos.fchCita, cat_quirofanos.cdscquirofano ";



            /*-------------------------------------------
            [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [
                'ccvemedico' => $ccvemedico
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

    //*==================================================================
    // [ Operacion Tabla de Rnvlace ssf_cirugiascontrol ]*/


    /**
     * Guardar datos del Nuevo Registro.
     * 
     * @param object &$modelo
     * Envío del modelo \RolesModel por referencia, para asiganr el valor lastInsertId al modelo.
     *
     * @return bool $response
     * * true - indica que fue exitoso.
     * * false - en caso de falla.
     * 
     */
    public function insertRecord(CirugiasModel &$model): bool
    {

        try {

            $response = false;

            /*-------------------------------------------
            [ Begin Transaction ]*/
            $this->getConexion()->beginTransaction();

            /*-------------------------------------------
            [ Registrar Datos ]*/
            $id = $this->recordCreate($model);
            if ($id > 0) {
                $model->setId($id);
                $this->getConexion()->commit();
                return true;
            }
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ RollBack ]*/
        $this->getConexion()->rollBack();

        /*-------------------------------------------
        [ Retorna bool ]*/
        return $response;
    }

    /**
     * Subrutina dentro de insertRecord para crear el registro
     * 
     * @param object Model $model
     * Envío del modelo por referencia con los datos requeridos para el insert
     *
     */
    private function recordCreate(CirugiasModel $modelo): int
    {

        try {


            $response = 0;


            $fecha_nacimiento = $modelo->getFechaNacimiento();
            if ($fecha_nacimiento == '') {
                $fecha_nacimiento = 'null';
            } else {
                $fecha_nacimiento = "'" . $fecha_nacimiento . "'";
            }


            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = "INSERT INTO " . self::CONSTANTES_MODEL['tabla_ssf'] . " SET ";
            $sql .= "clues = :clues, ";
            $sql .= "ccveusuario = :ccveusuario, ";
            $sql .= "quirofano_id = :quirofano_id, ";
            $sql .= "fecha_cirugia = :fecha_cirugia, ";
            $sql .= "fecha_cirugia_hora_ini = :fecha_cirugia_hora_ini, ";
            $sql .= "fecha_cirugia_hora_fin = :fecha_cirugia_hora_fin, ";
            $sql .= "duracion_cirugia = :duracion_cirugia, ";
            $sql .= "cirugia = :cirugia, ";
            $sql .= "paciente_id = :paciente_id, ";
            $sql .= "paciente = :paciente, ";
            $sql .= "nombre = :nombre, ";
            $sql .= "paterno = :paterno, ";
            $sql .= "materno = :materno, ";
            $sql .= "fecha_nacimiento = " . $fecha_nacimiento . ", ";
            $sql .= "doctor_id = :doctor_id, ";
            $sql .= "sexo_id = :sexo_id, ";
            $sql .= "sinc = 0, ";
            $sql .= "indicaciones_paciente = :indicaciones_paciente, ";
            $sql .= "indicaciones_enfermeria = :indicaciones_enfermeria, ";
            $sql .= "requerimientos_especiales = :requerimientos_especiales, ";
            $sql .= "fchregistro = current_timestamp, ";
            $sql .= "usuario_id = :usuario_id ";


            /*-------------------------------------------
            [ Datos a insertar ]*/
            $arrData = [
                'clues' => $modelo->getClues(),
                'ccveusuario' => $modelo->getCcveusuario(),
                'quirofano_id' => $modelo->getQuirofanoId(),
                'fecha_cirugia' => $modelo->getFechaCirugia(),
                'fecha_cirugia_hora_ini' => $modelo->getFechaCirugiaHoraIni(),
                'fecha_cirugia_hora_fin' => $modelo->getFechaCirugiaHoraFin(),
                'duracion_cirugia' => $modelo->getDuracionCirugia(),
                'cirugia' => $modelo->getCirugia(),
                'paciente_id' => $modelo->getPacienteId(),
                'paciente' => $modelo->getPaciente(),
                'nombre' => $modelo->getNombre(),
                'paterno' => $modelo->getPaterno(),
                'materno' => $modelo->getMaterno(),
                'doctor_id' => $modelo->getDoctorId(),
                'sexo_id' => $modelo->getSexoId(),
                'indicaciones_paciente' => $modelo->getIndicacionesPaciente(),
                'indicaciones_enfermeria' => $modelo->getIndicacionesEnfermeria(),
                'requerimientos_especiales' => $modelo->getRequerimientosEspeciales(),
                'usuario_id' => $modelo->getUsuarioId()
            ];

            /*-------------------------------------------
            [ Ejecuta el Metodo insert de MySQL ]*/
            $lastInsertId = $this->insert($sql, $arrData);
            $response = $lastInsertId;
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna Respuesta ]*/
        return $response;
    }

    /**
     * Valida para evitar registros nuevos duplicados
     * 
     * @return bool $response
     * * true indica si el registro ya existe.
     * * false en caso de que no exista.
     * 
     */
    public function validaAgendaCirugias(CirugiasModel $modelo, string &$mensaje): bool
    {

        try {

            $response = false;

            $icvequirofano =  $modelo->getQuirofanoId();
            $duracion = $modelo->getDuracionCirugia();
            $fchcirugia_progamar =  $modelo->getFechaCirugia() . " " . $modelo->getFechaCirugiaHoraIni();


            $fchcirugia_progamar_inicia = date('Y-m-d H:i:s', strtotime($fchcirugia_progamar) + 60);


            $duracion_fin = 0;
            $fchcirugia_progamar_termina = null;
            $duracion_fin = ($duracion * 60) - 1;
            $fchcirugia_progamar_termina = date('Y-m-d H:i:s', strtotime($fchcirugia_progamar) + ($duracion_fin * 60));

            // /*-------------------------------------------
            // [ Primera Validacion ]*/
            $sql = "SELECT icvequirofano, duracion, fchcirugia, icvequirofano, ";
            $sql .= "DATE_ADD(fchcirugia, INTERVAL (duracion * 60) MINUTE) as fecha_fin, id as folio ";
            $sql .= "FROM " . self::CONSTANTES_MODEL['tabla'] . " ";
            $sql .= "WHERE ";
            $sql .= "cEstatus not in('CANCELADA', 'REALIZADA', 'REPROGRAMADA') and ";
            $sql .= "clasificacion = 'CIRUGÍA' and ";
            $sql .= "icvequirofano = '" . $icvequirofano . "' and ";
            $sql .= "'" . $fchcirugia_progamar_inicia . "' between fchcirugia and DATE_ADD(fchcirugia, INTERVAL (duracion * 60) MINUTE) ";
            $arr_values = [];
            $arrResponseVal1 = $this->select($sql, $arr_values);
            if (count($arrResponseVal1) > 0) {
                $mensaje = "LO SENTIMOS. <br>";
                $mensaje .= "La hora de termino estimada de la cirugia que desea programar, colisiona con la orden de internamiento: <br>";
                $mensaje .= "Folio: " . $arrResponseVal1[0]['folio'] . "<br>";
                $mensaje .= "Duracion: " . $arrResponseVal1[0]['duracion'] . "<br>";
                $mensaje .= "Hora Inicia: " . $arrResponseVal1[0]['fchcirugia'] . "<br>";
                $mensaje .= "Hora Finaliza: " . $arrResponseVal1[0]['fecha_fin'] . "";
                return true;
            }

            // /*-------------------------------------------
            // [ Segunda Validacion ]*/
            $sql = "SELECT icvequirofano, duracion, fchcirugia, icvequirofano, ";
            $sql .= "DATE_ADD(fchcirugia, INTERVAL (duracion * 60) MINUTE) as fecha_fin, id as folio ";
            $sql .= "FROM " . self::CONSTANTES_MODEL['tabla'] . " ";
            $sql .= "WHERE ";
            $sql .= "cEstatus not in('CANCELADA', 'REALIZADA', 'REPROGRAMADA') and ";
            $sql .= "clasificacion = 'CIRUGÍA' and ";
            $sql .= "icvequirofano = '" . $icvequirofano . "' and ";
            $sql .= "'" . $fchcirugia_progamar_termina . "' between fchcirugia and DATE_ADD(fchcirugia, INTERVAL (duracion * 60) MINUTE) ";
            $arr_values = [];
            $arrResponseVal2 = $this->select($sql, $arr_values);
            if (count($arrResponseVal2) > 0) {
                $mensaje = "LO SENTIMOS. <br>";
                $mensaje .= "La hora de termino estimada de la cirugia que desea programar, colisiona con la orden de internamiento: <br>";
                $mensaje .= "Folio: " . $arrResponseVal2[0]['folio'] . "<br>";
                $mensaje .= "Duracion: " . $arrResponseVal2[0]['duracion'] . "<br>";
                $mensaje .= "Hora Inicia: " . $arrResponseVal2[0]['fchcirugia'] . "<br>";
                $mensaje .= "Hora Finaliza: " . $arrResponseVal2[0]['fecha_fin'] . "";
                return true;
            }
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna bool ]*/
        return $response;
    }



    //*==================================================================
    // [ GETTERS & SETTERS ]*/

    /**
     * Get the value of Id_ssf_cirugiascontrol
     */
    public function getIdSsfCirugiascontrol()
    {
        return $this->Id_ssf_cirugiascontrol;
    }

    /**
     * Set the value of Id_ssf_cirugiascontrol
     */
    public function setIdSsfCirugiascontrol($Id_ssf_cirugiascontrol): self
    {
        $this->Id_ssf_cirugiascontrol = $Id_ssf_cirugiascontrol;

        return $this;
    }

    /**
     * Get the value of clues
     */
    public function getClues()
    {
        return $this->clues;
    }

    /**
     * Set the value of clues
     */
    public function setClues($clues): self
    {
        $this->clues = $clues;

        return $this;
    }

    /**
     * Get the value of ccveusuario
     */
    public function getCcveusuario()
    {
        return $this->ccveusuario;
    }

    /**
     * Set the value of ccveusuario
     */
    public function setCcveusuario($ccveusuario): self
    {
        $this->ccveusuario = $ccveusuario;

        return $this;
    }

    /**
     * Get the value of fchregistro
     */
    public function getFchregistro()
    {
        return $this->fchregistro;
    }

    /**
     * Set the value of fchregistro
     */
    public function setFchregistro($fchregistro): self
    {
        $this->fchregistro = $fchregistro;

        return $this;
    }

    /**
     * Get the value of usuario_id
     */
    public function getUsuarioId()
    {
        return $this->usuario_id;
    }

    /**
     * Set the value of usuario_id
     */
    public function setUsuarioId($usuario_id): self
    {
        $this->usuario_id = $usuario_id;

        return $this;
    }

    /**
     * Get the value of quirofano_id
     */
    public function getQuirofanoId()
    {
        return $this->quirofano_id;
    }

    /**
     * Set the value of quirofano_id
     */
    public function setQuirofanoId($quirofano_id): self
    {
        $this->quirofano_id = $quirofano_id;

        return $this;
    }

    /**
     * Get the value of fecha_cirugia
     */
    public function getFechaCirugia()
    {
        return $this->fecha_cirugia;
    }

    /**
     * Set the value of fecha_cirugia
     */
    public function setFechaCirugia($fecha_cirugia): self
    {
        $this->fecha_cirugia = $fecha_cirugia;

        return $this;
    }

    /**
     * Get the value of fecha_cirugia_hora_ini
     */
    public function getFechaCirugiaHoraIni()
    {
        return $this->fecha_cirugia_hora_ini;
    }

    /**
     * Set the value of fecha_cirugia_hora_ini
     */
    public function setFechaCirugiaHoraIni($fecha_cirugia_hora_ini): self
    {
        $this->fecha_cirugia_hora_ini = $fecha_cirugia_hora_ini;

        return $this;
    }

    /**
     * Get the value of fecha_cirugia_hora_fin
     */
    public function getFechaCirugiaHoraFin()
    {
        return $this->fecha_cirugia_hora_fin;
    }

    /**
     * Set the value of fecha_cirugia_hora_fin
     */
    public function setFechaCirugiaHoraFin($fecha_cirugia_hora_fin): self
    {
        $this->fecha_cirugia_hora_fin = $fecha_cirugia_hora_fin;

        return $this;
    }

    /**
     * Get the value of duracion_cirugia
     */
    public function getDuracionCirugia()
    {
        return $this->duracion_cirugia;
    }

    /**
     * Set the value of duracion_cirugia
     */
    public function setDuracionCirugia($duracion_cirugia): self
    {
        $this->duracion_cirugia = $duracion_cirugia;

        return $this;
    }

    /**
     * Get the value of cirugia
     */
    public function getCirugia()
    {
        return $this->cirugia;
    }

    /**
     * Set the value of cirugia
     */
    public function setCirugia($cirugia): self
    {
        $this->cirugia = $cirugia;

        return $this;
    }

    /**
     * Get the value of paciente_id
     */
    public function getPacienteId()
    {
        return $this->paciente_id;
    }

    /**
     * Set the value of paciente_id
     */
    public function setPacienteId($paciente_id): self
    {
        $this->paciente_id = $paciente_id;

        return $this;
    }

    /**
     * Get the value of paciente
     */
    public function getPaciente()
    {
        return $this->paciente;
    }

    /**
     * Set the value of paciente
     */
    public function setPaciente($paciente): self
    {
        $this->paciente = $paciente;

        return $this;
    }

    /**
     * Get the value of nombre
     */
    public function getNombre()
    {
        return $this->nombre;
    }

    /**
     * Set the value of nombre
     */
    public function setNombre($nombre): self
    {
        $this->nombre = $nombre;

        return $this;
    }

    /**
     * Get the value of paterno
     */
    public function getPaterno()
    {
        return $this->paterno;
    }

    /**
     * Set the value of paterno
     */
    public function setPaterno($paterno): self
    {
        $this->paterno = $paterno;

        return $this;
    }

    /**
     * Get the value of materno
     */
    public function getMaterno()
    {
        return $this->materno;
    }

    /**
     * Set the value of materno
     */
    public function setMaterno($materno): self
    {
        $this->materno = $materno;

        return $this;
    }

    /**
     * Get the value of fecha_nacimiento
     */
    public function getFechaNacimiento()
    {
        return $this->fecha_nacimiento;
    }

    /**
     * Set the value of fecha_nacimiento
     */
    public function setFechaNacimiento($fecha_nacimiento): self
    {
        $this->fecha_nacimiento = $fecha_nacimiento;

        return $this;
    }

    /**
     * Get the value of doctor_id
     */
    public function getDoctorId()
    {
        return $this->doctor_id;
    }

    /**
     * Set the value of doctor_id
     */
    public function setDoctorId($doctor_id): self
    {
        $this->doctor_id = $doctor_id;

        return $this;
    }

    /**
     * Get the value of sexo_id
     */
    public function getSexoId()
    {
        return $this->sexo_id;
    }

    /**
     * Set the value of sexo_id
     */
    public function setSexoId($sexo_id): self
    {
        $this->sexo_id = $sexo_id;

        return $this;
    }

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

    /**
     * Get the value of requerimientos_especiales
     */
    public function getRequerimientosEspeciales()
    {
        return $this->requerimientos_especiales;
    }

    /**
     * Set the value of requerimientos_especiales
     */
    public function setRequerimientosEspeciales($requerimientos_especiales): self
    {
        $this->requerimientos_especiales = $requerimientos_especiales;

        return $this;
    }

    /**
     * Get the value of indicaciones_paciente
     */
    public function getIndicacionesPaciente()
    {
        return $this->indicaciones_paciente;
    }

    /**
     * Set the value of indicaciones_paciente
     */
    public function setIndicacionesPaciente($indicaciones_paciente): self
    {
        $this->indicaciones_paciente = $indicaciones_paciente;

        return $this;
    }

    /**
     * Get the value of indicaciones_enfermeria
     */
    public function getIndicacionesEnfermeria()
    {
        return $this->indicaciones_enfermeria;
    }

    /**
     * Set the value of indicaciones_enfermeria
     */
    public function setIndicacionesEnfermeria($indicaciones_enfermeria): self
    {
        $this->indicaciones_enfermeria = $indicaciones_enfermeria;

        return $this;
    }
}
