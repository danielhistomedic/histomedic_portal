<?php

/**
 * Clase SignosModel
 */
class SignosModel extends Mysql
{


    // CREATE TABLE  `histoclin`.`tb_enf_signosvitales` (
    //   `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
    //   `cpulso` double DEFAULT NULL,
    //   `cfresp` double DEFAULT NULL,
    //   `cpresion` varchar(45) DEFAULT NULL,
    //   `itemperatura` double DEFAULT NULL,
    //   `ipresion1` int(10) unsigned DEFAULT '0' COMMENT 'diastolica',
    //   `ipresion2` int(10) unsigned DEFAULT '0' COMMENT 'sistolica',
    //   `iSpo2` varchar(45) DEFAULT NULL,
    //   `ccvepaciente` varchar(45) DEFAULT NULL,
    //   `ccvemedico` varchar(45) DEFAULT NULL,
    //   `ccveconsulta` varchar(45) DEFAULT NULL,
    //   `fchreg` datetime DEFAULT NULL,
    //   `cdscareaafectada` varchar(45) DEFAULT NULL,
    //   `fchRegistroSignos` date DEFAULT NULL,
    //   `fchHoraRegSignos` time DEFAULT NULL,
    //   `fchRegSignos` datetime DEFAULT NULL,
    //   `Id_Recepcion` int(10) unsigned DEFAULT '0',
    //   `itemperaturaInc` double DEFAULT NULL,
    //   `cCopilan` varchar(45) DEFAULT NULL,
    //   `cColor` varchar(45) DEFAULT NULL,
    //   `cPVCSignos` varchar(45) DEFAULT NULL,
    //   `ipresionMedia` double DEFAULT NULL,
    //   `clues` varchar(45) DEFAULT 'LFMCONTROL',
    //   `itemperaturaAxilar` double DEFAULT NULL,
    //   `itemperaturaRectal` double DEFAULT NULL,
    //   `itemperaturaPiel` double DEFAULT NULL,
    //   `iPAInvasiva` varchar(45) DEFAULT NULL,
    //   `iIndiceCardiaco` varchar(45) DEFAULT NULL,
    //   `iPCP` varchar(45) DEFAULT NULL,
    //   `iDO2` varchar(45) DEFAULT NULL,
    //   `iVO2` varchar(45) DEFAULT NULL,
    //   `iDAPO2` varchar(45) DEFAULT NULL,
    //   `iIEO2` varchar(45) DEFAULT NULL,
    //   `cTipoTemperatura` varchar(45) DEFAULT NULL,
    //   `cpresionBrazoIzq` varchar(45) DEFAULT NULL,
    //   `ipresion1BrazoIzq` int(10) unsigned DEFAULT NULL,
    //   `ipresion2BrazoIzq` int(10) unsigned DEFAULT NULL,
    //   `ipresionMediaIzq` double DEFAULT NULL,
    //   `cEdad` varchar(45) DEFAULT NULL,
    //   `iSpo2Graf` double DEFAULT NULL,
    //   `RESP_Via` varchar(45) DEFAULT NULL,
    //   `RESP_Modo` varchar(45) DEFAULT NULL,
    //   `RESP_Vent` varchar(45) DEFAULT NULL,
    //   `RESP_fio2` varchar(45) DEFAULT NULL,
    //   `RESP_VC` varchar(45) DEFAULT NULL,
    //   `RESP_PIM` varchar(45) DEFAULT NULL,
    //   `RESP_peep` varchar(45) DEFAULT NULL,
    //   `RESP_ti` varchar(45) DEFAULT NULL,
    //   `RESP_IE` varchar(45) DEFAULT NULL,
    //   `RESP_FREC` varchar(45) DEFAULT NULL,
    //   `RESP_Modelo` varchar(45) DEFAULT NULL,
    //   `RESP_Flujo` varchar(45) DEFAULT NULL,
    //   `GAS_AVC` varchar(45) DEFAULT NULL,
    //   `GAS_sat` varchar(45) DEFAULT NULL,
    //   `GAS_ph` varchar(45) DEFAULT NULL,
    //   `GAS_p02` varchar(45) DEFAULT NULL,
    //   `GAS_pc02` varchar(45) DEFAULT NULL,
    //   `GAS_hc03` varchar(45) DEFAULT NULL,
    //   `GAS_eb` varchar(45) DEFAULT NULL,
    //   `GAS_oxim` varchar(45) DEFAULT NULL,
    //   `GAS_CO2EX` varchar(45) DEFAULT NULL,
    //   `GAS_TC02` varchar(45) DEFAULT NULL,
    //   `GAS_TcCO2` varchar(45) DEFAULT NULL,
    //   `GAS_kirby` varchar(45) DEFAULT NULL,
    //   `GAS_lactato` varchar(45) DEFAULT NULL,
    //   `GAS_Alvarterial` varchar(45) DEFAULT NULL,
    //   `GAS_IO` varchar(45) DEFAULT NULL,
    //   `GAS_arterioAlveolar` varchar(45) DEFAULT NULL,
    //   `NEURO_Glasgow` varchar(45) DEFAULT NULL,
    //   `NEURO_EscalaSedacion` varchar(255) DEFAULT NULL,
    //   `NEURO_NeuroPIC` varchar(45) DEFAULT NULL,
    //   `NEURO_NeuroPPC` varchar(45) DEFAULT NULL,
    //   `NEURO_NeuroPDDiametro` varchar(45) DEFAULT NULL,
    //   `NEURO_NeuroPDRespuesta` varchar(45) DEFAULT NULL,
    //   `NEURO_NeuroPIDiametro` varchar(45) DEFAULT NULL,
    //   `NEURO_NeuroPIRespuesta` varchar(45) DEFAULT NULL,
    //   `iTerapia` int(10) unsigned DEFAULT '0',
    //   `RESP_Amplitud` varchar(45) DEFAULT NULL,
    //   `fchregistroactualiza` datetime DEFAULT NULL,
    //   `Id_tb_cirugiascontrol` int(10) unsigned DEFAULT '0',
    //   `ICH` double DEFAULT NULL,
    //   `cGlicemiaCapilar` varchar(45) DEFAULT NULL,


    private $id;
    private $cpulso;
    private $cfresp;
    private $ipresion1;
    private $ipresion2;
    private $iSpo2;
    private $ccvepaciente;
    private $ccvemedico;
    private $fchreg;
    private $cdscareaafectada;
    private $Id_Recepcion;
    private $itemperatura;
    private $itemperaturaInc;
    private $cCopilan;
    private $cColor;
    private $cPVCSignos;
    private $clues;
    private $ipresion1BrazoIzq;
    private $ipresion2BrazoIzq;
    private $ICH;
    private $cGlicemiaCapilar;
    private $ipresionMediaIzq;
    private $fchRegSignos;

    const TABLA = "sync_tb_enf_signosvitales";
    const PREFIJO_TABLA = "";

    /**
     * Método Constructor de SignosModel.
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
     * @param string $ccvepaciente
     * Clave de paciente
     * 
     * @return array $arrResponse
     * * Retorna array de tipo:
     *   fetchAll(PDO::FETCH_ASSOC): returns an array containing all of the remaining rows in the result set. 
     * 
     */
    public function selectRecords(SignosModel $modelo): array
    {

        $arrResponse = array();

        try {



            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = "SELECT ";
            $sql .= "t.*, CONCAT_WS(' ', us.cNombre, us.cPriApellido, us.cSegApellido) as usuario ";
            $sql .= "FROM " . self::PREFIJO_TABLA . self::TABLA . " t ";
            $sql .= "INNER JOIN  " . self::PREFIJO_TABLA . "cat_medico us ON (us.ccvemedico = t.ccvemedico) ";
            $sql .= "WHERE ";
            $sql .= "t.clues = :clues and ";
            $sql .= "t.ccvepaciente = :ccvepaciente ";
            $sql .= "ORDER BY t.fchreg DESC";

            /*-------------------------------------------
            [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [
                'clues' => $modelo->getClues(),
                'ccvepaciente' => $modelo->getCcvepaciente()
            ];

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
     * @return array $arrResponse
     * * Array de tipo asociativo con los nombres 
     *   de las columnas indicadas en la instrucción sql.
     * * Retorna array de tipo:
     *   fetch(PDO::FETCH_ASSOC): returns an array indexed by column name as returned in your result set
     * 
     */
    public function selectRecord(SignosModel $modelo): array
    {

        try {

            $arrResponse = array();

            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = "SELECT ";
            $sql .= "t.*, ";
            $sql .= "CONCAT_WS(' ', us.cNombre, us.cPriApellido, us.cSegApellido) as usuario ";
            $sql .= "FROM " . self::PREFIJO_TABLA . self::TABLA . " t ";
            $sql .= "INNER JOIN " . self::PREFIJO_TABLA . "cat_medico usr ON (usr.id = t.ccvemedico) ";
            $sql .= "WHERE ";
            $sql .= "t.clues = :clues and ";
            $sql .= "t.id = :record_id ";

            /*-------------------------------------------
            [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [
                'clues' => $modelo->getClues(),
                'record_id' => $modelo->getId()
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
     * Guardar datos del Nuevo Registro.
     * 
     * @param object &$modelo
     * Envío del modelo \SignosModel por referencia, para asiganr el valor lastInsertId al modelo.
     *
     * @return bool $response
     * * true - indica que fue exitoso.
     * * false - en caso de falla.
     * 
     */
    public function insertRecord(SignosModel &$model): bool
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
    private function recordCreate(SignosModel $modelo): int
    {

        try {

            $response = 0;

            $fecha_signos = $modelo->getFchRegSignos();
            $ipresionMedia = '';

            /*-------------------------------------------
            [ Instruccion sql ]*/

            $sql = "INSERT INTO " . self::PREFIJO_TABLA . self::TABLA . " SET ";
            $sql .= "clues = :clues, ";
            $sql .= "cfresp = :cfresp, ";
            $sql .= "cpulso = :cpulso, ";
            $sql .= "ICH = :ich, ";
            $sql .= "itemperatura = :itemperatura, ";
            $sql .= "itemperaturaInc = :itemperaturaInc, ";
            $sql .= "ipresion1 = :ipresion1, ";
            $sql .= "ipresion2 = :ipresion2, ";
            $sql .= "cpresion = :cpresion, ";
            $sql .= "ipresionMedia = :ipresionMedia, ";
            $sql .= "ipresion1BrazoIzq = :ipresion1BrazoIzq, ";
            $sql .= "ipresion2BrazoIzq = :ipresion2BrazoIzq, ";
            $sql .= "cpresionBrazoIzq = :cpresionBrazoIzq, ";
            $sql .= "ipresionMediaIzq = :ipresionMediaIzq, ";
            $sql .= "iSpo2 = :iSpo2, ";
            $sql .= "cCopilan = :cCopilan, ";
            $sql .= "cColor = :cColor, ";
            $sql .= "cPVCSignos = :cPVCSignos, ";
            $sql .= "fchRegistroSignos = :fchRegistroSignos, ";
            $sql .= "fchHoraRegSignos = :fchHoraRegSignos, ";
            $sql .= "fchRegSignos = :fchRegSignos, ";
            $sql .= "fchreg = current_timestamp, ";
            $sql .= "ccvepaciente = :ccvepaciente, ";
            $sql .= "Id_Recepcion = :id_recepcion, ";
            $sql .= "cdscareaafectada = :cdscareaafectada, ";
            $sql .= "ccvemedico = :ccvemedico";

            /*-------------------------------------------
            [ Datos a insertar ]*/
            $arrData = [
                'clues' => $modelo->getClues(),
                'cfresp' => $modelo->getCfresp(),
                'cpulso' => $modelo->getCpulso(),
                'ich' => $modelo->getICH(),
                'itemperatura' => $modelo->getItemperatura(),
                'itemperaturaInc' => $modelo->getItemperaturaInc(),
                'ipresion1' => $modelo->getIpresion1(),
                'ipresion2' => $modelo->getIpresion2(),
                'cpresion' => $modelo->getIpresion2() . "/" . $modelo->getIpresion1(),
                'ipresionMedia' => $ipresionMedia,
                'ipresion1BrazoIzq' => $modelo->getIpresion1BrazoIzq(),
                'ipresion2BrazoIzq' => $modelo->getIpresion2BrazoIzq(),
                'cpresionBrazoIzq' => $modelo->getIpresion2BrazoIzq() . "/" . $modelo->getIpresion1BrazoIzq(),
                'ipresionMediaIzq' => $modelo->getIpresionMediaIzq(),
                'iSpo2' => $modelo->getISpo2(),
                'cCopilan' => $modelo->getCCopilan(),
                'cColor' => $modelo->getCColor(),
                'cPVCSignos' => $modelo->getCPVCSignos(),
                'fchRegistroSignos' => $modelo->getFchRegSignos(),
                'fchHoraRegSignos' => $fecha_signos,
                'fchRegSignos' => $fecha_signos,
                'ccvepaciente' => $modelo->getCcvepaciente(),
                'id_recepcion' => $modelo->getIdRecepcion(),
                'cdscareaafectada' => $modelo->getCdscareaafectada(),
                'ccvemedico' => $modelo->getCcvemedico()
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
     * Actualiza datos da un Registro determinado.
     * 
     * @param object $model
     * Envío del modelo por valor, que contine la información a actualizar y 
     * los parámetros condicionales para realizar el update.
     * 
     * @return bool $response
     * * true - indica que fue exitoso.
     * * false - en caso de falla.
     * 
     */
    public function updateRecord(SignosModel $modelo): bool
    {

        try {

            $response = false;

            /*-------------------------------------------
            [ Begin Transaction ]*/
            $this->getConexion()->beginTransaction();

            /*-------------------------------------------
            [ Actualizar Datos ]*/
            $result = $this->recordUpdate($modelo);
            if ($result) {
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
     * Subrutina dentro de updateRecord para actualizar el registro
     * 
     * @param object $model
     * Envío del modelo por referencia con los datos requeridos para el insert
     */
    private function recordUpdate(SignosModel &$modelo): bool
    {

        try {

            $response = false;

            $fecha_signos = $modelo->getFchRegSignos();
            $ipresionMedia = '';

            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = "UPDATE " . self::PREFIJO_TABLA . self::TABLA . " SET ";
            $sql .= "clues = :clues, ";
            $sql .= "cfresp = :cfresp, ";
            $sql .= "cpulso = :cpulso, ";
            $sql .= "ICH = :ich, ";
            $sql .= "itemperatura = :itemperatura, ";
            $sql .= "itemperaturaInc = :itemperaturaInc, ";
            $sql .= "ipresion1 = :ipresion1, ";
            $sql .= "ipresion2 = :ipresion2, ";
            $sql .= "cpresion = :cpresion, ";
            $sql .= "ipresionMedia = :ipresionMedia, ";
            $sql .= "ipresion1BrazoIzq = :ipresion1BrazoIzq, ";
            $sql .= "ipresion2BrazoIzq = :ipresion2BrazoIzq, ";
            $sql .= "cpresionBrazoIzq = :cpresionBrazoIzq, ";
            $sql .= "ipresionMediaIzq = :ipresionMediaIzq, ";
            $sql .= "iSpo2 = :iSpo2, ";
            $sql .= "cCopilan = :cCopilan, ";
            $sql .= "cColor = :cColor, ";
            $sql .= "cPVCSignos = :cPVCSignos, ";
            $sql .= "fchRegistroSignos = :fchRegistroSignos, ";
            $sql .= "fchHoraRegSignos = :fchHoraRegSignos, ";
            $sql .= "fchRegSignos = :fchRegSignos, ";
            $sql .= "fchreg = current_timestamp, ";
            $sql .= "ccvepaciente = :ccvepaciente, ";
            $sql .= "Id_Recepcion = :id_recepcion, ";
            $sql .= "cdscareaafectada = :cdscareaafectada, ";
            $sql .= "ccvemedico = :ccvemedico ";
            $sql .= "WHERE ";
            $sql .= "id = :record_id ";


            /*-------------------------------------------
            [ Datos a actualizar y parámetros condicionales para realizar el update ]*/
            $arrData = [
                'clues' => $modelo->getClues(),
                'cfresp' => $modelo->getCfresp(),
                'cpulso' => $modelo->getCpulso(),
                'ich' => $modelo->getICH(),
                'itemperatura' => $modelo->getItemperatura(),
                'itemperaturaInc' => $modelo->getItemperaturaInc(),
                'ipresion1' => $modelo->getIpresion1(),
                'ipresion2' => $modelo->getIpresion2(),
                'cpresion' => $modelo->getIpresion2() . "/" . $modelo->getIpresion1(),
                'ipresionMedia' => $ipresionMedia,
                'ipresion1BrazoIzq' => $modelo->getIpresion1BrazoIzq(),
                'ipresion2BrazoIzq' => $modelo->getIpresion2BrazoIzq(),
                'cpresionBrazoIzq' => $modelo->getIpresion2BrazoIzq() . "/" . $modelo->getIpresion1BrazoIzq(),
                'ipresionMediaIzq' => $modelo->getIpresionMediaIzq(),
                'iSpo2' => $modelo->getISpo2(),
                'cCopilan' => $modelo->getCCopilan(),
                'cColor' => $modelo->getCColor(),
                'cPVCSignos' => $modelo->getCPVCSignos(),
                'fchRegistroSignos' => $modelo->getFchRegSignos(),
                'fchHoraRegSignos' => $fecha_signos,
                'fchRegSignos' => $fecha_signos,
                'ccvepaciente' => $modelo->getCcvepaciente(),
                'id_recepcion' => $modelo->getIdRecepcion(),
                'cdscareaafectada' => $modelo->getCdscareaafectada(),
                'ccvemedico' => $modelo->getCcvemedico(),
                'record_id' => $modelo->getId()
            ];

            /*-------------------------------------------
            [ Ejecuta el Metodo insert de MySQL ]*/
            $response = $this->update($sql, $arrData);
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna Respuesta ]*/
        return $response;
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
     * Get the value of cpulso
     */
    public function getCpulso()
    {
        return $this->cpulso;
    }

    /**
     * Set the value of cpulso
     */
    public function setCpulso($cpulso): self
    {
        $this->cpulso = $cpulso;

        return $this;
    }

    /**
     * Get the value of cfresp
     */
    public function getCfresp()
    {
        return $this->cfresp;
    }

    /**
     * Set the value of cfresp
     */
    public function setCfresp($cfresp): self
    {
        $this->cfresp = $cfresp;

        return $this;
    }

    /**
     * Get the value of ipresion1
     */
    public function getIpresion1()
    {
        return $this->ipresion1;
    }

    /**
     * Set the value of ipresion1
     */
    public function setIpresion1($ipresion1): self
    {
        $this->ipresion1 = $ipresion1;

        return $this;
    }

    /**
     * Get the value of ipresion2
     */
    public function getIpresion2()
    {
        return $this->ipresion2;
    }

    /**
     * Set the value of ipresion2
     */
    public function setIpresion2($ipresion2): self
    {
        $this->ipresion2 = $ipresion2;

        return $this;
    }

    /**
     * Get the value of iSpo2
     */
    public function getISpo2()
    {
        return $this->iSpo2;
    }

    /**
     * Set the value of iSpo2
     */
    public function setISpo2($iSpo2): self
    {
        $this->iSpo2 = $iSpo2;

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
     * Get the value of ccvemedico
     */
    public function getCcvemedico()
    {
        return $this->ccvemedico;
    }

    /**
     * Set the value of ccvemedico
     */
    public function setCcvemedico($ccvemedico): self
    {
        $this->ccvemedico = $ccvemedico;

        return $this;
    }

    /**
     * Get the value of fchreg
     */
    public function getFchreg()
    {
        return $this->fchreg;
    }

    /**
     * Set the value of fchreg
     */
    public function setFchreg($fchreg): self
    {
        $this->fchreg = $fchreg;

        return $this;
    }

    /**
     * Get the value of cdscareaafectada
     */
    public function getCdscareaafectada()
    {
        return $this->cdscareaafectada;
    }

    /**
     * Set the value of cdscareaafectada
     */
    public function setCdscareaafectada($cdscareaafectada): self
    {
        $this->cdscareaafectada = $cdscareaafectada;

        return $this;
    }

    /**
     * Get the value of Id_Recepcion
     */
    public function getIdRecepcion()
    {
        return $this->Id_Recepcion;
    }

    /**
     * Set the value of Id_Recepcion
     */
    public function setIdRecepcion($Id_Recepcion): self
    {
        $this->Id_Recepcion = $Id_Recepcion;

        return $this;
    }

    /**
     * Get the value of itemperaturaInc
     */
    public function getItemperaturaInc()
    {
        return $this->itemperaturaInc;
    }

    /**
     * Set the value of itemperaturaInc
     */
    public function setItemperaturaInc($itemperaturaInc): self
    {
        $this->itemperaturaInc = $itemperaturaInc;

        return $this;
    }

    /**
     * Get the value of cCopilan
     */
    public function getCCopilan()
    {
        return $this->cCopilan;
    }

    /**
     * Set the value of cCopilan
     */
    public function setCCopilan($cCopilan): self
    {
        $this->cCopilan = $cCopilan;

        return $this;
    }

    /**
     * Get the value of cColor
     */
    public function getCColor()
    {
        return $this->cColor;
    }

    /**
     * Set the value of cColor
     */
    public function setCColor($cColor): self
    {
        $this->cColor = $cColor;

        return $this;
    }

    /**
     * Get the value of cPVCSignos
     */
    public function getCPVCSignos()
    {
        return $this->cPVCSignos;
    }

    /**
     * Set the value of cPVCSignos
     */
    public function setCPVCSignos($cPVCSignos): self
    {
        $this->cPVCSignos = $cPVCSignos;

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
     * Get the value of ipresion1BrazoIzq
     */
    public function getIpresion1BrazoIzq()
    {
        return $this->ipresion1BrazoIzq;
    }

    /**
     * Set the value of ipresion1BrazoIzq
     */
    public function setIpresion1BrazoIzq($ipresion1BrazoIzq): self
    {
        $this->ipresion1BrazoIzq = $ipresion1BrazoIzq;

        return $this;
    }

    /**
     * Get the value of ipresion2BrazoIzq
     */
    public function getIpresion2BrazoIzq()
    {
        return $this->ipresion2BrazoIzq;
    }

    /**
     * Set the value of ipresion2BrazoIzq
     */
    public function setIpresion2BrazoIzq($ipresion2BrazoIzq): self
    {
        $this->ipresion2BrazoIzq = $ipresion2BrazoIzq;

        return $this;
    }

    /**
     * Get the value of ICH
     */
    public function getICH()
    {
        return $this->ICH;
    }

    /**
     * Set the value of ICH
     */
    public function setICH($ICH): self
    {
        $this->ICH = $ICH;

        return $this;
    }

    /**
     * Get the value of cGlicemiaCapilar
     */
    public function getCGlicemiaCapilar()
    {
        return $this->cGlicemiaCapilar;
    }

    /**
     * Set the value of cGlicemiaCapilar
     */
    public function setCGlicemiaCapilar($cGlicemiaCapilar): self
    {
        $this->cGlicemiaCapilar = $cGlicemiaCapilar;

        return $this;
    }

    /**
     * Get the value of itemperatura
     */
    public function getItemperatura()
    {
        return $this->itemperatura;
    }

    /**
     * Set the value of itemperatura
     */
    public function setItemperatura($itemperatura): self
    {
        $this->itemperatura = $itemperatura;

        return $this;
    }

    /**
     * Get the value of ipresionMediaIzq
     */
    public function getIpresionMediaIzq()
    {
        return $this->ipresionMediaIzq;
    }

    /**
     * Set the value of ipresionMediaIzq
     */
    public function setIpresionMediaIzq($ipresionMediaIzq): self
    {
        $this->ipresionMediaIzq = $ipresionMediaIzq;

        return $this;
    }

    /**
     * Get the value of fchRegSignos
     */
    public function getFchRegSignos()
    {
        return $this->fchRegSignos;
    }

    /**
     * Set the value of fchRegSignos
     */
    public function setFchRegSignos($fchRegSignos): self
    {
        $this->fchRegSignos = $fchRegSignos;

        return $this;
    }
}
