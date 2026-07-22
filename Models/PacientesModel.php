<?php

use PhpOffice\PhpSpreadsheet\Calculation\TextData\Replace;

/**
 * Clase PacientesModel
 */
class PacientesModel extends Mysql
{

    private $id;
    private $empresa_id;
    private $sucursal_id;
    private $nombre_completo;
    private $nombre;
    private $paterno;
    private $materno;
    private $num_expediente;
    private $fecha_nacimiento;
    private $sexo_id;
    private $telefono;
    private $email;
    private $foto;

    private $activo;

    private $created_at;
    private $usuario_id_created;
    private $updated_at;
    private $usuario_id_updated;

    private $filtro;

    // Nuevos
    private $ccvepaciente;
    private $icvepaciente;

    const TABLA = "tb_paciente";

    /**
     * Método Constructor de PacientesModel.
     * Inicializa Mysql::__construct
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Obtiene la lista de registros para llenar DataTable o Selects
     *
     * @param bool $ordenarAlfabeticamente
     * True, ordena los registros alfabeticamente sobre el campo principal de la tabla.
     * caso contrario ordena por fecha de registro descendente.
     * 
     * @return array $arrResponse
     * * Retorna array de tipo:
     *   fetchAll(PDO::FETCH_ASSOC): returns an array containing all of the remaining rows in the result set. 
     * 
     */
    public function selectRecords(PacientesModel $modelo, bool $ordenarAlfabeticamente = false): array
    {

        try {

            $arrResponse = array();
            $filtro = '';

            /*-------------------------------------------
            [ Instruccion sql ]*/

            $sql = "SELECT ";
            $sql .= "t.*, ";
            $sql .= "t.boolsexo as sexo, ";
            $sql .= "CONCAT_WS(' ', t.cPriApellido, t.cSegApellido, t.cNombre) as nombre_completo_pmn, ";


            $sql .= "FN_EDAD(t.fchnac, current_date) as edad ";
            $sql .= "FROM " .  self::TABLA . " t ";

            $arr_values = [];
            if ($modelo->getFiltro() != '') {
                $filtro = '%' . str_replace(' ', '%', $modelo->getFiltro()) . '%';
                $sql .= "WHERE t.nombre_completo LIKE :filtro ";
                $arr_values['filtro'] = $filtro;
            }

            if ($ordenarAlfabeticamente) {
                $sql .= "ORDER BY t.cPriApellido, t.cSegApellido, t.cNombre ";
            } else {
                $sql .= "ORDER BY t.fchregistro DESC ";
            }
            $sql .= "LIMIT 20";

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
     * @param bool $ordenarAlfabeticamente
     * True, ordena los registros alfabeticamente sobre el campo principal de la tabla.
     * caso contrario ordena por fecha de registro descendente.
     * 
     * @return array $arrResponse
     * * Retorna array de tipo:
     *   fetchAll(PDO::FETCH_ASSOC): returns an array containing all of the remaining rows in the result set. 
     * 
     */
    public function selectRecordsMedico(PacientesModel $modelo, string $ccvemedico, bool $ordenarAlfabeticamente = false): array
    {

        try {

            $arrResponse = array();
            $filtro = '';

            /*-------------------------------------------
            [ Instruccion sql ]*/

            $sql = "SELECT ";
            $sql .= "t.*, ";
            $sql .= "t.boolsexo as sexo, ";
            $sql .= "CONCAT_WS(' ', t.cPriApellido, t.cSegApellido, t.cNombre) as nombre_completo_pmn, ";


            $sql .= "FN_EDAD(t.fchnac, current_date) as edad ";
            $sql .= "FROM " .  self::TABLA . " t ";

            $sql .= "LEFT JOIN tb_exploraciongenral nt ON nt.ccvepaciente = t.ccvepaciente ";

            $arr_values = [];
            if ($modelo->getFiltro() != '') {
                $filtro = '%' . str_replace(' ', '%', $modelo->getFiltro()) . '%';
                $sql .= "WHERE t.nombre_completo LIKE :filtro AND ";
                $sql .= "nt.ccvemedico = :ccvemedico ";
                $arr_values = [
                    'filtro' => $filtro,
                    'ccvemedico' => $ccvemedico
                ];
            }

            $sql .= "GROUP BY nt.ccvepaciente ";

            if ($ordenarAlfabeticamente) {
                $sql .= "ORDER BY t.cPriApellido, t.cSegApellido, t.cNombre ";
            } else {
                $sql .= "ORDER BY t.fchregistro DESC ";
            }
            $sql .= "LIMIT 20";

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
    public function selectRecord(PacientesModel $modelo): array
    {

        try {

            $arrResponse = array();

            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = "SELECT ";
            $sql .= "t.ccvepaciente, ";
            $sql .= "t.iNumExpediente, ";
            $sql .= "t.nombre_completo, ";
            $sql .= "CONCAT_WS(' ', t.cPriApellido, t.cSegApellido, t.cNombre) as nombre_completo_pmn, ";
            $sql .= "t.fchnac, ";
            $sql .= "t.boolsexo as sexo, ";
            $sql .= "FN_EDAD(t.fchnac, current_date) as edad ";
            $sql .= "FROM " .  self::TABLA . " t ";
            $sql .= "WHERE ";
            $sql .= "t.icvepaciente = :icvepaciente ";

            /*-------------------------------------------
            [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [
                'icvepaciente' => $modelo->getId()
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
     * Valida para evitar registros nuevos duplicados
     * 
     * @return bool $response
     * * true indica si el registro ya existe.
     * * false en caso de que no exista.
     * 
     */
    public function validInsertExist(PacientesModel $modelo): bool
    {

        try {

            $response = false;

            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = "SELECT ";
            $sql .= "t.nombre ";
            $sql .= "FROM " .  self::TABLA . " t ";
            $sql .= "WHERE ";
            $sql .= "t.empresa_id = :empresa_id and ";
            $sql .= "t.nombre = :nombre and ";
            $sql .= "t.paterno = :paterno and ";
            $sql .= "t.materno = :materno and ";
            $sql .= "t.fecha_nacimiento = :fecha_nacimiento ";

            /*-------------------------------------------
            [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [
                'empresa_id' => $modelo->getEmpresaId(),
                'nombre' => $modelo->getNombre(),
                'paterno' => $modelo->getPaterno(),
                'materno' => $modelo->getMaterno(),
                'fecha_nacimiento' => $modelo->getFechaNacimiento()
            ];

            /*-------------------------------------------
            [ Ejecuta el Metodo selectModel de MySQL ]*/
            $arrResponse = $this->selectModel($sql, $arr_values);
            $response = !empty($arrResponse) ? true : false;
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna array asociativo con los datos del registro o empty en caso de error ]*/
        return $response;
    }

    /**
     * Validación para evitar registros existentes se puedan duplicar
     * 
     * @return bool $response
     * * true indica si el registro ya existe.
     * * false en caso de que no exista.
     * 
     */
    public function validUpdateExistRecord(PacientesModel $modelo): bool
    {

        try {

            $response = false;

            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = "SELECT t.nombre FROM " . self::TABLA . " t ";
            $sql .= "WHERE ";
            $sql .= "t.id != :id and ";
            $sql .= "t.empresa_id = :empresa_id and ";
            $sql .= "t.nombre = :nombre and ";
            $sql .= "t.paterno = :paterno and ";
            $sql .= "t.materno = :materno and ";
            $sql .= "t.fecha_nacimiento = :fecha_nacimiento ";

            /*-------------------------------------------
            [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [
                'id' => $modelo->getId(),
                'empresa_id' => $modelo->getEmpresaId(),
                'nombre' => $modelo->getNombre(),
                'paterno' => $modelo->getPaterno(),
                'materno' => $modelo->getMaterno(),
                'fecha_nacimiento' => $modelo->getFechaNacimiento()
            ];

            /*-------------------------------------------
            [ Ejecuta el Metodo selectModel de MySQL ]*/
            $arrResponse = $this->selectModel($sql, $arr_values);
            $response = !empty($arrResponse) ? true : false;
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna bool ]*/
        return $response;
    }

    /**
     * Guardar datos del Nuevo Registro.
     * 
     * @param object &$modelo
     * Envío del modelo \Model por referencia, para asiganr el valor lastInsertId al modelo.
     *
     * @return bool $response
     * * true - indica que fue exitoso.
     * * false - en caso de falla.
     * 
     */
    public function insertRecord(PacientesModel &$modelo): bool
    {

        try {

            $response = false;

            /*-------------------------------------------
            [ Begin Transaction ]*/
            $this->getConexion()->beginTransaction();

            /*-------------------------------------------
            [ Registrar Datos ]*/
            $id = $this->recordCreate($modelo);
            if ($id > 0) {
                $modelo->setId($id);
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
    private function recordCreate(PacientesModel &$modelo): int
    {

        try {

            $response = 0;

            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = "INSERT INTO " . self::TABLA . " SET ";
            $sql .= "empresa_id = :empresa_id, ";
            $sql .= "sucursal_id = :sucursal_id, ";
            $sql .= "nombre_completo = :nombre_completo, ";
            $sql .= "nombre = :nombre, ";
            $sql .= "paterno = :paterno, ";
            $sql .= "materno = :materno, ";
            $sql .= "num_expediente = :num_expediente, ";
            $sql .= "fecha_nacimiento = :fecha_nacimiento, ";
            $sql .= "sexo_id = :sexo_id, ";
            $sql .= "telefono = :telefono, ";
            $sql .= "email = :email, ";
            $sql .= "activo = :activo, ";
            $sql .= "created_at = current_timestamp, ";
            $sql .= "updated_at = current_timestamp, ";
            $sql .= "usuario_id_created = :usuario_id_register, ";
            $sql .= "usuario_id_updated = :usuario_id_register ";

            /*-------------------------------------------
            [ Datos a insertar ]*/
            $arrData = [
                'empresa_id' => $modelo->getEmpresaId(),
                'sucursal_id' => $modelo->getSucursalId(),
                'nombre_completo' => $modelo->getNombreCompleto(),
                'nombre' => $modelo->getNombre(),
                'paterno' => $modelo->getPaterno(),
                'materno' => $modelo->getMaterno(),
                'num_expediente' => $modelo->getNumExpediente(),
                'fecha_nacimiento' => $modelo->getFechaNacimiento(),
                'sexo_id' => $modelo->getSexoId(),
                'telefono' => $modelo->getTelefono(),
                'email' => $modelo->getEmail(),
                'activo' => $modelo->getActivo(),
                'usuario_id_register' => $modelo->getUsuarioIdCreated()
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
    public function updateRecord(PacientesModel &$modelo): bool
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
    private function recordUpdate(PacientesModel $modelo): bool
    {

        try {

            $response = false;

            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = "UPDATE " . self::TABLA . " SET ";
            $sql .= "empresa_id = :empresa_id, ";
            $sql .= "sucursal_id = :sucursal_id, ";
            $sql .= "nombre_completo = :nombre_completo, ";
            $sql .= "nombre = :nombre, ";
            $sql .= "paterno = :paterno, ";
            $sql .= "materno = :materno, ";
            $sql .= "num_expediente = :num_expediente, ";
            $sql .= "fecha_nacimiento = :fecha_nacimiento, ";
            $sql .= "sexo_id = :sexo_id, ";
            $sql .= "telefono = :telefono, ";
            $sql .= "email = :email, ";
            $sql .= "activo = :activo, ";
            $sql .= "updated_at = current_timestamp, ";
            $sql .= "usuario_id_updated = :usuario_id_register ";
            $sql .= "WHERE ";
            $sql .= "id = :id ";

            /*-------------------------------------------
            [ Datos a actualizar y parámetros condicionales para realizar el update ]*/
            $arrData = [
                'id' => $modelo->getId(),
                'empresa_id' => $modelo->getEmpresaId(),
                'sucursal_id' => $modelo->getSucursalId(),
                'activo' => $modelo->getActivo(),
                'nombre_completo' => $modelo->getNombreCompleto(),
                'nombre' => $modelo->getNombre(),
                'paterno' => $modelo->getPaterno(),
                'materno' => $modelo->getMaterno(),
                'num_expediente' => $modelo->getNumExpediente(),
                'fecha_nacimiento' => $modelo->getFechaNacimiento(),
                'sexo_id' => $modelo->getSexoId(),
                'telefono' => $modelo->getTelefono(),
                'email' => $modelo->getEmail(),
                'usuario_id_register' => $modelo->getUsuarioIdUpdated()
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

    /**
     * Actualiza el estatus activo/eliminado de un Registro determinado.
     * 
     * @param object $modelo
     * Envío del modelo por valor, que contine la información a actualizar y 
     * los parámetros condicionales para realizar el update.
     *
     * 
     * @return bool $response
     * * true - indica que fue exitoso.
     * * false - en caso de falla.
     * 
     */
    public function updateEstatusRecord(PacientesModel $model): bool
    {

        try {

            $response = false;

            /*-------------------------------------------
            [ Begin Transaction ]*/
            $this->getConexion()->beginTransaction();

            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = "UPDATE " . self::TABLA . " SET ";
            $sql .= "activo = :activo, ";
            $sql .= "updated_at = current_timestamp, ";
            $sql .= "usuario_id_updated = :usuario_id_register ";
            $sql .= "WHERE  ";
            $sql .= "empresa_id = :empresa_id and ";
            $sql .= "id = :id ";

            /*-------------------------------------------
            [ Parámetros condicionales para realizar el update ]*/
            $arrData = [
                'id' => $model->getId(),
                'activo' => $model->getActivo(),
                'empresa_id' => $model->getEmpresaId(),
                'usuario_id_register' => $model->getUsuarioIdUpdated()
            ];

            /*-------------------------------------------
            [ Ejecuta el Metodo delete de MySQL ]*/
            $respuesta = $this->delete($sql, $arrData);
            if ($respuesta == true) {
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

    //*==================================================================
    // [ Funciones Adicionales ]*/

    /**
     * Asigna el numero de expediente consecutivo.
     * 
     * @return int $response
     * Devuelve el num de expediente que se debe asignar al registra actual
     * 
     */
    public function asignarNumExpediente(PacientesModel $modelo): int
    {

        try {

            $response = 0;

            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = "SELECT ";
            $sql .= "max(num_expediente) as num_expediente ";
            $sql .= "FROM " .  self::TABLA . " t ";
            $sql .= "WHERE ";
            $sql .= "t.empresa_id = :empresa_id ";

            /*-------------------------------------------
            [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [
                'empresa_id' => $modelo->getEmpresaId()
            ];

            /*-------------------------------------------
            [ Ejecuta el Metodo selectModel de MySQL ]*/
            $arrResponse = $this->selectModel($sql, $arr_values);
            $response = intval($arrResponse['num_expediente']);
            if ($response == 0) {
                $response = 1;
            } else {
                $response += 1;
            }
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna valor ]*/
        return $response;
    }

    /**
     * Obtiene la lista de registros para llenar DataTable o Selects
     *
     * @param bool $ordenarAlfabeticamente
     * True, ordena los registros alfabeticamente sobre el campo principal de la tabla.
     * caso contrario ordena por fecha de registro descendente.
     * 
     * @return array $arrResponse
     * * Retorna array de tipo:
     *   fetchAll(PDO::FETCH_ASSOC): returns an array containing all of the remaining rows in the result set. 
     * 
     */
    public function selectRecordsFiltro(PacientesModel $modelo, bool $ordenarAlfabeticamente = false): array
    {

        try {

            $arrResponse = array();

            /*-------------------------------------------
            [ Instruccion sql ]*/

            $sql = "SELECT ";
            $sql .= "t.*, ";
            $sql .= "t.boolsexo as sexo, ";
            $sql .= "FN_EDAD(t.fchnac, current_date) as edad ";
            $sql .= "FROM " .  self::TABLA . " t ";

            if ($ordenarAlfabeticamente) {
                $sql .= "ORDER BY t.cnombre, t.cpriapellido, t.csegapellido ";
            } else {
                $sql .= "ORDER BY t.fchregistro DESC ";
            }
            $sql .= "LIMIT 20";

            /*-------------------------------------------
            [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [
                'empresa_id' => $modelo->getEmpresaId()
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


    //*==================================================================
    // [ Expediente Clinico ]*/

    /**
     * Obtiene la lista de registros para llenar DataTable o Selects
     *
     * @return array $arrResponse
     * * Retorna array de tipo:
     *   fetchAll(PDO::FETCH_ASSOC): returns an array containing all of the remaining rows in the result set. 
     * 
     */
    public function selectPacientesIngresados(): array
    {

        try {

            $arrResponse = array();

            /*-------------------------------------------
            [ Instruccion sql ]*/

            $sql = "Select t.Id, t.ccvepaciente, t.ccveMedicoGuardia as ccvemedico_ingresa, t.cdscareaafectada, c.cdsccama, ";
            $sql .= "p.iNumExpediente, ";
            $sql .= "CONCAT_WS(' ', m.cEmpleo, m.cNombre, m.cPriApellido, m.cSegApellido) as Medico, ";
            $sql .= "CONCAT_WS(' ', p.cPriApellido, p.cSegApellido, p.cNombre) as Paciente, ";
            $sql .= "FN_TIEMPO( TIMESTAMPDIFF(SECOND, t.fchHoraRecepcion, current_timestamp)  ) AS tiempo_ingresado ";
            $sql .= "from tb_urg_recepcion t ";
            $sql .= "INNER JOIN tb_paciente p on (p.ccvepaciente = t.ccvepaciente) ";
            $sql .= "INNER JOIN cat_camas c on (c.icvecama = t.icvecama) ";
            $sql .= "LEFT JOIN cat_medico m on (m.ccvemedico = t.ccveMedicoGuardia) ";
            $sql .= "LEFT JOIN cat_servicios s on (s.cdscservicio = t.cdscareaafectada) ";
            $sql .= "where t.iEgresado = 0 and ";
            $sql .= "s.cdscareaafectada in('HOSPITALIZACION', 'URGENCIAS') ";
            $sql .= "order by t.cdscareaafectada, c.cdsccama ";

            // $sql = "Select t.Id, t.ccvepaciente, t.ccveMedicoGuardia as ccvemedico_ingresa, t.cdscareaafectada, c.cdsccama, ";
            // $sql .= "p.iNumExpediente, ";
            // $sql .= "CONCAT_WS(' ', m.cEmpleo, m.cNombre, m.cPriApellido, m.cSegApellido) as Medico, ";
            // $sql .= "CONCAT_WS(' ', p.cPriApellido, p.cSegApellido, p.cNombre) as Paciente, ";
            // $sql .= "FN_TIEMPO( TIMESTAMPDIFF(SECOND, t.fchHoraRecepcion, current_timestamp)  ) AS tiempo_ingresado ";
            // $sql .= "from tb_urg_recepcion t ";
            // $sql .= "INNER JOIN tb_paciente p on (p.ccvepaciente = t.ccvepaciente) ";
            // $sql .= "INNER JOIN cat_camas c on (c.icvecama = t.icvecama) ";
            // $sql .= "LEFT JOIN cat_medico m on (m.ccvemedico = t.ccveMedicoGuardia) ";
            // $sql .= "LEFT JOIN cat_servicios s on (s.cdscservicio = t.cdscareaafectada) ";
            // $sql .= "where t.iEgresado = 0 and ";
            // $sql .= " (s.cdscareaafectada = 'HOSPITALIZACION' or s.cdscareaafectada = 'URGENCIAS') and ";
            // $sql .= " (s.cdscservicio <> 'RECUPERACION' and s.cdscservicio <> 'QUIROFANO') ";
            // $sql .= "order by t.cdscareaafectada, c.cdsccama ";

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
     * @return array $arrResponse
     * * Retorna array de tipo:
     *   fetchAll(PDO::FETCH_ASSOC): returns an array containing all of the remaining rows in the result set. 
     * 
     */
    public function selectPacientesIngresadosMedico(string $ccvemedico): array
    {

        try {

            $arrResponse = array();

            /*-------------------------------------------
            [ Instruccion sql ]*/

            $sql = "Select t.Id, t.ccvepaciente, t.ccveMedicoGuardia as ccvemedico_ingresa, t.cdscareaafectada, c.cdsccama, ";
            $sql .= "p.iNumExpediente, ";
            $sql .= "CONCAT_WS(' ', m.cEmpleo, m.cNombre, m.cPriApellido, m.cSegApellido) as Medico, ";
            $sql .= "CONCAT_WS(' ', p.cPriApellido, p.cSegApellido, p.cNombre) as Paciente, ";
            $sql .= "FN_TIEMPO( TIMESTAMPDIFF(SECOND, t.fchHoraRecepcion, current_timestamp)  ) AS tiempo_ingresado ";
            $sql .= "from tb_urg_recepcion t ";
            $sql .= "INNER JOIN tb_paciente p on (p.ccvepaciente = t.ccvepaciente) ";
            $sql .= "INNER JOIN cat_camas c on (c.icvecama = t.icvecama) ";
            $sql .= "LEFT JOIN cat_medico m on (m.ccvemedico = t.ccveMedicoGuardia) ";
            $sql .= "LEFT JOIN cat_servicios s on (s.cdscservicio = t.cdscareaafectada) ";
            $sql .= "where t.iEgresado = 0 and ";
            $sql .= "t.ccveMedicoGuardia = :ccvemedico and ";
            $sql .= "s.cdscareaafectada in('HOSPITALIZACION', 'URGENCIAS') ";
            $sql .= "order by t.cdscareaafectada, c.cdsccama ";

            // $sql = "Select t.Id, t.ccvepaciente, t.ccveMedicoGuardia as ccvemedico_ingresa, t.cdscareaafectada, c.cdsccama, ";
            // $sql .= "p.iNumExpediente, ";
            // $sql .= "CONCAT_WS(' ', m.cEmpleo, m.cNombre, m.cPriApellido, m.cSegApellido) as Medico, ";
            // $sql .= "CONCAT_WS(' ', p.cPriApellido, p.cSegApellido, p.cNombre) as Paciente, ";
            // $sql .= "FN_TIEMPO( TIMESTAMPDIFF(SECOND, t.fchHoraRecepcion, current_timestamp)  ) AS tiempo_ingresado ";
            // $sql .= "from tb_urg_recepcion t ";
            // $sql .= "INNER JOIN tb_paciente p on (p.ccvepaciente = t.ccvepaciente) ";
            // $sql .= "INNER JOIN cat_camas c on (c.icvecama = t.icvecama) ";
            // $sql .= "LEFT JOIN cat_medico m on (m.ccvemedico = t.ccveMedicoGuardia) ";
            // $sql .= "LEFT JOIN cat_servicios s on (s.cdscservicio = t.cdscareaafectada) ";
            // $sql .= "where t.iEgresado = 0 and ";
            // $sql .= " (s.cdscareaafectada = 'HOSPITALIZACION' or s.cdscareaafectada = 'URGENCIAS') and ";
            // $sql .= " (s.cdscservicio <> 'RECUPERACION' and s.cdscservicio <> 'QUIROFANO') ";
            // $sql .= "order by t.cdscareaafectada, c.cdsccama ";

            /*-------------------------------------------
            [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = ['ccvemedico' => $ccvemedico];

            /*-------------------------------------------
            [ Ejecuta el Metodo select de MySQL ]*/
            $arrResponse = $this->select($sql, $arr_values);

            if (empty($arrResponse)) {

                $sql = "Select t.Id, t.ccvepaciente, t.ccveMedicoGuardia as ccvemedico_ingresa, t.cdscareaafectada, c.cdsccama, ";
                $sql .= "p.iNumExpediente, ";
                $sql .= "CONCAT_WS(' ', m.cEmpleo, m.cNombre, m.cPriApellido, m.cSegApellido) as Medico, ";
                $sql .= "CONCAT_WS(' ', p.cPriApellido, p.cSegApellido, p.cNombre) as Paciente, ";
                $sql .= "FN_TIEMPO( TIMESTAMPDIFF(SECOND, t.fchHoraRecepcion, current_timestamp)  ) AS tiempo_ingresado ";
                $sql .= "from tb_urg_recepcion t ";
                $sql .= "INNER JOIN tb_paciente p on (p.ccvepaciente = t.ccvepaciente) ";
                $sql .= "INNER JOIN cat_camas c on (c.icvecama = t.icvecama) ";
                $sql .= "LEFT JOIN tb_exploraciongenral ne on (ne.ccvepaciente = t.ccvepaciente) ";
                $sql .= "LEFT JOIN cat_medico m on (m.ccvemedico = ne.ccvemedico) ";
                $sql .= "LEFT JOIN cat_servicios s on (s.cdscservicio = t.cdscareaafectada) ";
                $sql .= "where t.iEgresado = 0 and ";
                $sql .= "ne.ccvemedico = :ccvemedico and ";
                $sql .= "s.cdscareaafectada in('HOSPITALIZACION', 'URGENCIAS') ";
                $sql .= "group by ne.ccvepaciente ";
                $sql .= "order by t.cdscareaafectada, c.cdsccama ";

                /*-------------------------------------------
                [ Ejecuta el Metodo select de MySQL ]*/
                $arrResponse = $this->select($sql, $arr_values);
            }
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
     * @return array $arrResponse
     * * Retorna array de tipo:
     *   fetchAll(PDO::FETCH_ASSOC): returns an array containing all of the remaining rows in the result set. 
     * 
     */
    public function selectPacienteIngresado(int $recepcion_id): array
    {

        try {

            $arrResponse = array();

            /*-------------------------------------------
            [ Instruccion sql ]*/

            $sql = "Select t.Id, t.ccvepaciente, p.boolsexo as sexo, t.ccveMedicoGuardia as ccvemedico_ingresa, t.cdscareaafectada, c.cdsccama, t.fchHoraRecepcion, ";
            $sql .= "p.iNumExpediente, ";
            $sql .= "CONCAT_WS(' ', m.cEmpleo, m.cNombre, m.cPriApellido, m.cSegApellido) as Medico, ";
            $sql .= "CONCAT_WS(' ', p.cPriApellido, p.cSegApellido, p.cNombre) as Paciente, ";
            $sql .= "p.fchnac as fecha_nacimiento, ";
            $sql .= "FN_EDAD(p.fchnac, CURRENT_TIMESTAMP ) AS edad_actual, ";
            $sql .= "FN_TIEMPO( TIMESTAMPDIFF(SECOND, t.fchHoraRecepcion, current_timestamp)  ) AS tiempo_ingresado ";
            $sql .= "from tb_urg_recepcion t ";
            $sql .= "INNER JOIN tb_paciente p on (p.ccvepaciente = t.ccvepaciente) ";
            $sql .= "INNER JOIN cat_camas c on (c.icvecama = t.icvecama) ";
            $sql .= "LEFT JOIN cat_medico m on (m.ccvemedico = t.ccveMedicoGuardia) ";
            $sql .= "where t.iEgresado = 0 and ";
            $sql .= "t.id = :recepcion_id ";
            $sql .= "order by t.cdscareaafectada, c.cdsccama ";

            /*-------------------------------------------
            [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [
                'recepcion_id' => $recepcion_id
            ];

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
     * Obtiene la lista de registros para llenar DataTable o Selects
     *
     * @return array $arrResponse
     * * Retorna array de tipo:
     *   fetchAll(PDO::FETCH_ASSOC): returns an array containing all of the remaining rows in the result set. 
     * 
     */
    public function selectPacienteBusqueda(string $ccvepaciente): array
    {

        try {

            $arrResponse = array();

            /*-------------------------------------------
            [ Instruccion sql ]*/

            $sql = "Select t.ccvepaciente, t.boolsexo as sexo, ";
            $sql .= "t.iNumExpediente, ";
            $sql .= "CONCAT_WS(' ', t.cPriApellido, t.cSegApellido, t.cNombre) as Paciente, ";
            $sql .= "t.fchnac as fecha_nacimiento, ";
            $sql .= "FN_EDAD(t.fchnac, CURRENT_TIMESTAMP ) AS edad_actual ";
            $sql .= "from tb_paciente t ";
            $sql .= "where ";
            $sql .= "t.ccvepaciente = :ccvepaciente ";

            /*-------------------------------------------
            [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [
                'ccvepaciente' => $ccvepaciente
            ];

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
     * Valida para verificar si el paciente esta ingresado
     * 
     * @return bool $response
     * * true indica que el paciente esta ingresado en algin servicio
     * * false indica que el paciente NO esta ingresado en ningun servicio
     * 
     */
    public function validaPacienteIngresado(PacientesModel $modelo): bool
    {

        try {

            $response = false;

            //  tb = HisConectores.tb_Recordset_MySQL("Select id from tb_urg_recepcion where " & _
            //                                   "ccvepaciente = '" & CvePaciente & "' " & _
            //                                   "and iegresado = 0")

            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = "SELECT ";
            $sql .= "t.id ";
            $sql .= "FROM tb_urg_recepcion t ";
            $sql .= "WHERE ";
            $sql .= "t.ccvepaciente = :ccvepaciente and ";
            $sql .= "t.iegresado = 0 ";

            /*-------------------------------------------
            [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [
                'ccvepaciente' => $modelo->getCcvepaciente()
            ];

            /*-------------------------------------------
            [ Ejecuta el Metodo selectModel de MySQL ]*/
            $arrResponse = $this->selectModel($sql, $arr_values);
            $response = !empty($arrResponse) ? true : false;
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna array asociativo con los datos del registro o empty en caso de error ]*/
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
     * Get the value of empresa_id
     */
    public function getEmpresaId()
    {
        return $this->empresa_id;
    }

    /**
     * Set the value of empresa_id
     */
    public function setEmpresaId($empresa_id): self
    {
        $this->empresa_id = $empresa_id;

        return $this;
    }

    /**
     * Get the value of sucursal_id
     */
    public function getSucursalId()
    {
        return $this->sucursal_id;
    }

    /**
     * Set the value of sucursal_id
     */
    public function setSucursalId($sucursal_id): self
    {
        $this->sucursal_id = $sucursal_id;

        return $this;
    }

    /**
     * Get the value of nombre_completo
     */
    public function getNombreCompleto()
    {
        return $this->nombre_completo;
    }

    /**
     * Set the value of nombre_completo
     */
    public function setNombreCompleto($nombre_completo): self
    {
        $this->nombre_completo = $nombre_completo;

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
     * Get the value of num_expediente
     */
    public function getNumExpediente()
    {
        return $this->num_expediente;
    }

    /**
     * Set the value of num_expediente
     */
    public function setNumExpediente($num_expediente): self
    {
        $this->num_expediente = $num_expediente;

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
     * Get the value of telefono
     */
    public function getTelefono()
    {
        return $this->telefono;
    }

    /**
     * Set the value of telefono
     */
    public function setTelefono($telefono): self
    {
        $this->telefono = $telefono;

        return $this;
    }

    /**
     * Get the value of email
     */
    public function getEmail()
    {
        return $this->email;
    }

    /**
     * Set the value of email
     */
    public function setEmail($email): self
    {
        $this->email = $email;

        return $this;
    }

    /**
     * Get the value of foto
     */
    public function getFoto()
    {
        return $this->foto;
    }

    /**
     * Set the value of foto
     */
    public function setFoto($foto): self
    {
        $this->foto = $foto;

        return $this;
    }

    /**
     * Get the value of activo
     */
    public function getActivo()
    {
        return $this->activo;
    }

    /**
     * Set the value of activo
     */
    public function setActivo($activo): self
    {
        $this->activo = $activo;

        return $this;
    }

    /**
     * Get the value of created_at
     */
    public function getCreatedAt()
    {
        return $this->created_at;
    }

    /**
     * Set the value of created_at
     */
    public function setCreatedAt($created_at): self
    {
        $this->created_at = $created_at;

        return $this;
    }

    /**
     * Get the value of usuario_id_created
     */
    public function getUsuarioIdCreated()
    {
        return $this->usuario_id_created;
    }

    /**
     * Set the value of usuario_id_created
     */
    public function setUsuarioIdCreated($usuario_id_created): self
    {
        $this->usuario_id_created = $usuario_id_created;

        return $this;
    }

    /**
     * Get the value of updated_at
     */
    public function getUpdatedAt()
    {
        return $this->updated_at;
    }

    /**
     * Set the value of updated_at
     */
    public function setUpdatedAt($updated_at): self
    {
        $this->updated_at = $updated_at;

        return $this;
    }

    /**
     * Get the value of usuario_id_updated
     */
    public function getUsuarioIdUpdated()
    {
        return $this->usuario_id_updated;
    }

    /**
     * Set the value of usuario_id_updated
     */
    public function setUsuarioIdUpdated($usuario_id_updated): self
    {
        $this->usuario_id_updated = $usuario_id_updated;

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
     * Get the value of icvepaciente
     */
    public function getIcvepaciente()
    {
        return $this->icvepaciente;
    }

    /**
     * Set the value of icvepaciente
     */
    public function setIcvepaciente($icvepaciente): self
    {
        $this->icvepaciente = $icvepaciente;

        return $this;
    }
}
