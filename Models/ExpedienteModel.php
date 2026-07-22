<?php

/**
 * Clase ExpedienteModel
 */
class ExpedienteModel extends Mysql
{

    private $Id;
    private $rol_id;

    const CONSTANTES_MODEL = array(
        "tabla" => "tb_cirugiascontrol"
    );

    /**
     * Método Constructor de ExpedienteModel.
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
            // ccveMedicoGuardia

            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = " SELECT ";
            $sql .= "tb_ticketsec.icveticketec, ";
            $sql .= "tb_ticketsec.fchregistro, ";
            $sql .= "tb_ticketsec.ccvepaciente, ";
            $sql .= "CONCAT_WS(' ', tb_paciente.cPriApellido, tb_paciente.cSegApellido, tb_paciente.cNombre) as NombrePaciente, ";
            $sql .= "tb_paciente.iNumExpediente, ";
            $sql .= "tb_ticketsec.cProcedimiento, ";
            $sql .= "tb_urg_recepcion.cdscareaafectada, ";
            $sql .= "tb_urg_recepcion.icvecama, ";
            $sql .= "cat_camas.cdsccama, ";
            $sql .= "CONCAT_WS(' ', cat_medico.cEmpleo, cat_medico.cNombre, cat_medico.cPriApellido, cat_medico.cSegApellido) as medico_ingresa, ";
            $sql .= "FN_TIEMPO( TIMESTAMPDIFF(SECOND, tb_urg_recepcion.fchHoraRecepcion, current_timestamp)  ) AS tiempo_ingresado, ";
            $sql .= "tb_urg_recepcion.cClasificacion, ";
            $sql .= "tb_urg_recepcion.cSubsecuencia, ";
            $sql .= "cat_convenios.cdscconvenio as deudor, ";
            $sql .= "tb_ticketsec.documentoConvenio as documento ";
            $sql .= "from tb_ticketsec ";
            $sql .= "INNER JOIN tb_paciente ON (tb_paciente.ccvepaciente = tb_ticketsec.ccvepaciente) ";
            $sql .= "INNER JOIN tb_urg_recepcion ON (tb_urg_recepcion.ccvepaciente = tb_ticketsec.ccvepaciente and tb_urg_recepcion.iEgresado = 0) ";
            $sql .= "LEFT JOIN cat_convenios ON (cat_convenios.icveconvenio = tb_ticketsec.IdConvenio) ";
            $sql .= "LEFT JOIN cat_camas ON (cat_camas.icvecama = tb_urg_recepcion.icvecama) ";
            $sql .= "LEFT JOIN cat_medico ON (cat_medico.ccvemedico = tb_urg_recepcion.ccveMedicoGuardia) ";
            $sql .= "where ";
            $sql .= "tb_ticketsec.cNumTicketec LIKE '%EC-H-%' and ";
            $sql .= "tb_ticketsec.cEstatus = 'ABIERTO' ";
            $sql .= "GROUP BY tb_ticketsec.ccvepaciente ";
            $sql .= "order by tb_ticketsec.fchregistro desc ";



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
    public function selectCuentasActivas(string $ccvepaciente): array
    {

        try {

            $arrResponse = array();

            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = " SELECT ";
            $sql .= "tb_ticketsec.cNumTicketec ";
            $sql .= "from tb_ticketsec ";
            $sql .= "where ";
            $sql .= "tb_ticketsec.ccvepaciente = :ccvepaciente and ";
            $sql .= "tb_ticketsec.cNumTicketec LIKE '%EC-H-%' and ";
            $sql .= "tb_ticketsec.cEstatus = 'ABIERTO' ";
            $sql .= "order by tb_ticketsec.fchregistro desc ";

            /*-------------------------------------------
            [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [
                'ccvepaciente' => $ccvepaciente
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
     * Obtiene lista de cirugias registradas del dia de hoy
     * 
     * @return array $arrResponse
     * * array de tipo asociativo con los nombres 
     *   de las columnas indicadas en la instrucción sql.
     * 
     */
    public function selectDetalleCuenta(string $num_cuenta): array
    {

        try {

            $arrResponse = array();

            $fecha_actual = date('Y-m-d');

            // $date = date_create($fecha_actual);
            // date_add($date, date_interval_create_from_date_string("365 days"));
            // $fecha_final = date_format($date, "Y-m-d");
            // ccveMedicoGuardia

            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = "SELECT ";
            $sql .= "tb_ticketsec_detalle.icveticketecdetalle as Id, ";
            $sql .= "tb_ticketsec_detalle.fchregistro, ";
            $sql .= "tb_ticketsec_detalle.ccvematerial as 'Clave', ";
            $sql .= "tb_ticketsec_detalle.iCantidad as Cantidad, ";
            $sql .= "tb_ticketsec_detalle.cDescripcion as Descripcion, ";
            $sql .= "tb_ticketsec_detalle.ccveunidad as Unidad, ";
            $sql .= "ROUND((IF(cExentoIVa = 'I', (tb_ticketsec_detalle.iPrecioVenta*1.16), tb_ticketsec_detalle.iPrecioVenta))/tb_ticketsec_detalle.iCantidad, 2) as PU, ";
            $sql .= "ROUND((IF(cExentoIVa = 'I', (tb_ticketsec_detalle.iPrecioVenta*1.16), tb_ticketsec_detalle.iPrecioVenta)), 2) as Importe, ";
            $sql .= "cat_claves.cdscclave as Linea_Producto, ";
            $sql .= "CONCAT(tb_ticketsec_detalle.cNumTicketProcede, ' / ', tb_ticketsec_detalle.cDoctoAbono, ' / ', tb_ticketsec_detalle.cFolioCostoporPedido) as 'Documento', ";
            $sql .= "tb_ticketsec_detalle.cdscareaafectada as Servicio, ";
            $sql .= "CONCAT(cat_medico_registro.cnombre, ' ', cat_medico_registro.cpriapellido, ' ', cat_medico_registro.csegapellido, ', ', cat_medico_registro.cempleo) as 'Registro' ";
            $sql .= "FROM  tb_ticketsec_detalle ";
            $sql .= "LEFT JOIN cat_medico AS cat_medico_registro ON (cat_medico_registro.ccvemedico = tb_ticketsec_detalle.ccveusuario) ";
            $sql .= "INNER JOIN cat_claves ON (cat_claves.icveclave = tb_ticketsec_detalle.icveclave) ";
            $sql .= "WHERE ";
            $sql .= "tb_ticketsec_detalle.cNumTicketEC = '" . $num_cuenta . "' ";
            $sql .= "order by tb_ticketsec_detalle.fchregistro desc";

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
     * Obtiene saldo total de la cuenta del paciente
     * 
     * @return array $arrResponse
     * * array de tipo asociativo con los nombres 
     *   de las columnas indicadas en la instrucción sql.
     * 
     */
    public function selectSaldo(string $num_cuenta): array
    {

        try {

            $arrResponse = array();

            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = " SELECT ";
            $sql .= "tb_ticketsec.itotal as saldo ";
            $sql .= "from tb_ticketsec ";
            $sql .= "where ";
            $sql .= "tb_ticketsec.cNumTicketec = :num_cuenta ";

            /*-------------------------------------------
            [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [
                'num_cuenta' => $num_cuenta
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
     * Obtiene tiempo total ingresado de un valor dado
     * 
     * @return string $tiempo_total_ingresado
     * 
     */
    public function select_FechaHoraIngresoHospitalario(string $ClavePaciente, int $IdRecepcion): string
    {

        try {


            if ($IdRecepcion == 8337) {
                $t = 8;
            }

            $fecha_ini_value = '';
            $tiempo_total_ingresado = '';

            $tbegre  = array();
            $sql = " Select id, fchEgresa ";
            $sql .= "from tb_notamedica_egreso where  ";
            $sql .= "ccvepaciente = '" . $ClavePaciente . "' and  ";
            $sql .= "id_recepcion = '" . $IdRecepcion . "' ";
            $sql .= "order by fchregistro desc ";
            $arr_values = [];
            $tbegre = $this->selectModel($sql, $arr_values);

            if (count($tbegre) > 0 && !empty($tbegre['fchEgresa'])) {
                $fecha_ini_value = date('Y-m-d H:i:s', strtotime($tbegre['fchEgresa']));
            }

            $tb_ingreso  = array();
            $sql = "Select tb_urg_recepcion.id, tb_urg_recepcion.fchregistro, tb_urg_recepcion.fchhorarecepcion, tb_urg_recepcion.fchHoraEgreso, tb_urg_recepcion.iHora_Egr ";
            $sql .= "from tb_urg_recepcion  ";
            $sql .= "INNER JOIN cat_servicios ON (cat_servicios.cdscservicio = tb_urg_recepcion.cdscareaafectada)  ";
            $sql .= "where  ";
            $sql .= "(cat_servicios.cdscareaafectada = 'HOSPITALIZACION' OR cat_servicios.cdscareaafectada = 'URGENCIAS') AND   ";
            $sql .= "tb_urg_recepcion.ccvepaciente = '" . $ClavePaciente . "' ";
            $sql .= "order by tb_urg_recepcion.fchhorarecepcion desc ";
            $arr_values = [];
            $tb_ingreso = $this->select($sql, $arr_values);

            if (count($tb_ingreso) > 0) {
                $fecha_ini_value = date('Y-m-d H:i:s', strtotime($tb_ingreso[0]['fchhorarecepcion']));
            } else {
                $fecha_ini_value = date('Y-m-d H:i:s');
            }

            for ($i = 0; $i < count($tb_ingreso) - 1; $i++) {
                if (empty($tb_ingreso[$i + 1]['fchHoraEgreso']) || empty($tb_ingreso[$i + 1]['fchhorarecepcion'])) {
                    break;
                }
                $fechaegr_str = date('Y-m-d H:i:s', strtotime($tb_ingreso[$i + 1]['fchHoraEgreso']));
                $fecha_inicio = new DateTime($fechaegr_str);
                $fecha_fin = new DateTime($tb_ingreso[$i]['fchhorarecepcion']);
                $diferencia = $fecha_inicio->diff($fecha_fin);
                $horas = ($diferencia->days * 24) + $diferencia->h;
                if ($horas > 6) {
                    break;
                } else {
                    $fecha_ini_value = date('Y-m-d H:i:s', strtotime($tb_ingreso[$i + 1]['fchhorarecepcion']));
                }
            }

            $sql = " Select FN_TIEMPO( TIMESTAMPDIFF(SECOND, '" . $fecha_ini_value . "', current_timestamp)  ) AS tiempo_total_ingresado ";
            $arr_values = [];
            $arrResponse = $this->selectModel($sql, $arr_values);
            $tiempo_total_ingresado =  $arrResponse['tiempo_total_ingresado'] ?? '';
            return $tiempo_total_ingresado;

            //
        } catch (\Throwable $th) {
            return $tiempo_total_ingresado;
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna fecha actua si todo falla ]*/
        return $tiempo_total_ingresado;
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
