<?php

/**
 * Clase CuentasModel
 */
class CuentasModel extends Mysql
{

    private $Id;
    private $rol_id;

    const CONSTANTES_MODEL = array(
        "tabla" => "tb_ticketsec"
    );

    /**
     * Método Constructor de CuentasModel.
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
            $sql .= "order by tb_ticketsec.fchregistro desc";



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
     * Obtiene lista de cirugias registradas del dia de hoy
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
