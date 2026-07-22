<?php

/**
 * Clase ClientesModel
 */
class ClientesModel extends Mysql
{

    // DROP TABLE IF EXISTS `mirtheda_admin`.`ssf_clientes`;
    // CREATE TABLE  `mirtheda_admin`.`ssf_clientes` (
    //   `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
    //   `clues` varchar(45) COLLATE utf8_unicode_ci DEFAULT NULL,
    //   `estatus_licencia` varchar(45) COLLATE utf8_unicode_ci DEFAULT NULL,
    //   `tipo_liencia` varchar(45) COLLATE utf8_unicode_ci DEFAULT NULL,
    //   `clave_licencia` varchar(45) COLLATE utf8_unicode_ci DEFAULT NULL,
    //   `datos_fiscales` varchar(1000) COLLATE utf8_unicode_ci DEFAULT NULL,
    //   `datos_contacto` varchar(45) COLLATE utf8_unicode_ci DEFAULT NULL,
    //   `url_imagen_WA` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
    //   `created_at` datetime DEFAULT NULL,
    //   `usuario_id_created` int(10) unsigned DEFAULT NULL,
    //   `updated_at` datetime DEFAULT NULL,
    //   `usuario_id_updated` int(10) unsigned DEFAULT NULL,
    //   `permite_uso_WA` varchar(45) COLLATE utf8_unicode_ci DEFAULT NULL,
    //   PRIMARY KEY (`id`),
    //   KEY `clues` (`clues`),
    //   KEY `estatus_licencia` (`estatus_licencia`)
    // ) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

    private $id;
    private $empresa_id;
    private $sucursal_id;

    private $clues;
    private $estatus_licencia;
    private $tipo_licencia;
    private $clave_licencia;
    private $datos_fiscales;

    private $datos_contacto;
    private $url_imagen_WA;
    private $permite_uso_WA;

    private $created_at;
    private $usuario_id_created;
    private $updated_at;
    private $usuario_id_updated;
    private $activo;
    private $nombre_cliente;

    private $files;

    const TABLA = "clientes";
    const PREFIJO_TABLA = "ssf_";

    /**
     * Método Constructor de ClientesModel.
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
     * @param object $modelo
     * Envío del modelo por valor.
     * 
     * @return array $arrResponse
     * * Retorna array de tipo:
     *   fetchAll(PDO::FETCH_ASSOC): returns an array containing all of the remaining rows in the result set. 
     * 
     */
    public function selectRecords(ClientesModel $model): array
    {

        try {


            $arrResponse = array();

            /*-------------------------------------------
            [ Instruccion sql ]*/

            $sql = "SELECT ";
            $sql .= "t.*,  ";
            $sql .= "CONCAT_WS(' ', usr_datgen_register.nombre, usr_datgen_register.paterno, usr_datgen_register.materno) as usuario_register ";
            $sql .= "FROM " . self::PREFIJO_TABLA . SELF::TABLA . " t ";
            $sql .= "INNER JOIN usuarios_datos_generales usr_datgen_register ON (usr_datgen_register.usuario_id = t.usuario_id_updated) ";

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
     * @param object $modelo
     * Envío del modelo por valor.
     * 
     * 
     * @return array $arrResponse
     * * Array de tipo asociativo con los nombres 
     *   de las columnas indicadas en la instrucción sql.
     * * Retorna array de tipo:
     *   fetch(PDO::FETCH_ASSOC): returns an array indexed by column name as returned in your result set
     * 
     */
    public function selectRecord(ClientesModel $model): array
    {

        try {

            $arrResponse = array();

            $sql = "SELECT ";
            $sql .= "t.*,  ";
            $sql .= "CONCAT_WS(' ', usr_datgen_register.nombre, usr_datgen_register.paterno, usr_datgen_register.materno) as usuario_register ";
            $sql .= "FROM " . self::PREFIJO_TABLA . SELF::TABLA . " t ";
            $sql .= "INNER JOIN usuarios_datos_generales usr_datgen_register ON (usr_datgen_register.usuario_id = t.usuario_id_updated) ";
            $sql .= "WHERE  ";
            $sql .= "t.id = :record_id ";

            /*-------------------------------------------
            [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [
                'record_id' => $model->getId()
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
     * Obtiene datos de un Registro determinado. por clues
     * 
     * @param object $modelo
     * Envío del modelo por valor.
     * 
     * 
     * @return array $arrResponse
     * * Array de tipo asociativo con los nombres 
     *   de las columnas indicadas en la instrucción sql.
     * * Retorna array de tipo:
     *   fetch(PDO::FETCH_ASSOC): returns an array indexed by column name as returned in your result set
     * 
     */
    public function selectRecordFromClues(ClientesModel $model): array
    {

        try {

            $arrResponse = array();

            $sql = "SELECT ";
            $sql .= "t.*,  ";
            $sql .= "CONCAT_WS(' ', usr_datgen_register.nombre, usr_datgen_register.paterno, usr_datgen_register.materno) as usuario_register ";
            $sql .= "FROM " . self::PREFIJO_TABLA . SELF::TABLA . " t ";
            $sql .= "INNER JOIN usuarios_datos_generales usr_datgen_register ON (usr_datgen_register.usuario_id = t.usuario_id_updated) ";
            $sql .= "WHERE  ";
            $sql .= "t.clues = :clues ";

            /*-------------------------------------------
            [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [
                'clues' => $model->getClues()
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
     * Valida para evitar registros nuevos duplicados
     * 
     * @param object $modelo
     * Envío del modelo por valor.
     * 
     * @return bool $response
     * * true indica si el registro ya existe.
     * * false en caso de que no exista.
     * 
     */
    public function validInsertExist(ClientesModel $model): bool
    {
        try {

            $response = false;

            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = "SELECT id FROM " . self::PREFIJO_TABLA . SELF::TABLA . " WHERE clues = :texto_valida ";

            /*-------------------------------------------
            [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [
                'texto_valida' => $model->getClues()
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
     * Validación para evitar registros existentes se puedan duplicar
     * 
     * @param object $modelo
     * Envío del modelo por valor.
     * 
     * @return bool $response
     * * true indica si el rol ya existe.
     * * false en caso de que no exista.
     * 
     */
    public function validUpdateExistRecord(ClientesModel $model): bool
    {

        try {

            $response = false;

            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = "SELECT * FROM " . self::PREFIJO_TABLA . SELF::TABLA . " WHERE clues = :texto_valida and id != :id";

            /*-------------------------------------------
            [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [
                'texto_valida' => $model->getClues(),
                'id' => $model->getId()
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
     * @param object $modelo
     * Envío del modelo por valor.
     * 
     * @return bool $response
     * * true - indica que fue exitoso.
     * * false - en caso de falla.
     * 
     */
    public function insertRecord(ClientesModel &$model): bool
    {

        try {

            $response = false;

            /*-------------------------------------------
            [ Begin Transaction ]*/
            $this->getConexion()->beginTransaction();


            /*-------------------------------------------
            [ Registrar ]*/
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
        [ rollBack ]*/
        $this->getConexion()->rollBack();

        /*-------------------------------------------
        [ Retorna bool ]*/
        return $response;
    }

    /**
     * Subrutina dentro de insertRecord para crear el registro
     * 
     * @param object $modelo
     * Envío del modelo por valor.
     *
     */
    public function recordCreate(ClientesModel $model): int
    {


        try {

            $response = 0;

            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = "INSERT INTO " . self::PREFIJO_TABLA . SELF::TABLA . " SET ";
            $sql .= "clues = :clues, ";
            $sql .= "estatus_licencia = :estatus_licencia, ";
            $sql .= "tipo_licencia = :tipo_licencia, ";
            $sql .= "clave_licencia = :clave_licencia, ";
            $sql .= "datos_fiscales = :datos_fiscales, ";
            $sql .= "datos_contacto = :datos_contacto, ";
            $sql .= "url_imagen_WA = :url_imagen_WA, ";
            $sql .= "permite_uso_WA = :permite_uso_WA, ";
            $sql .= "nombre_cliente = :nombre_cliente, ";
            $sql .= "activo = :activo, ";
            $sql .= "empresa_id = :empresa_id, ";
            $sql .= "sucursal_id = :sucursal_id, ";
            $sql .= "created_at = current_timestamp, ";
            $sql .= "updated_at = current_timestamp, ";
            $sql .= "usuario_id_created = :usuario_id_register, ";
            $sql .= "usuario_id_updated = :usuario_id_register ";


            /*-------------------------------------------
            [ Datos a insertar ]*/
            $arrData = [
                'clues' => $model->getClues(),
                'estatus_licencia' => $model->getEstatusLicencia(),
                'tipo_licencia' => $model->getTipoLicencia(),
                'clave_licencia' => $model->getClaveLicencia(),
                'datos_fiscales' => $model->getDatosFiscales(),
                'datos_contacto' => $model->getDatosContacto(),
                'url_imagen_WA' => $model->getUrlImagenWA(),
                'permite_uso_WA' => $model->getPermiteUsoWA(),
                'nombre_cliente' => $model->getNombreCliente(),
                'activo' => $model->getActivo(),
                'empresa_id' => $model->getEmpresaId(),
                'sucursal_id' => $model->getSucursalId(),
                'usuario_id_register' =>  $model->getUsuarioIdCreated()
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


    // /**
    //  * Subrutina dentro de updateRecord o insertRecord para insertar los videos adjuntos
    //  * 
    //  * @param object $ClientesModel 
    //  * Envío de object ContratosModel por valor, que contine la información a actualizar y
    //  * los parámetros condicionales para realizar el update.
    //  * 
    //  * 
    //  */
    // private function insertAdjunto(ClientesModel $modelo): bool
    // {

    //     try {


    //         $response = false;

    //         /*-------------------------------------------
    //         [ Se asignan la varibales de origen de los arhvios adjuntos ]*/
    //         $file = $modelo->getFiles();

    //         if (empty($file)) {
    //             return true;
    //         }

    //         if ($file['adjunto']['name'] == '') {
    //             return true;
    //         }

    //         $ruta_doctos = "Assets/files/clientes/";

    //         /*-------------------------------------------
    //         [ En caso de ser solo actualización de datos, se retorna true ]*/
    //         if ($file['adjunto']['error'] == 0) {
    //             $tmp_cer1 = $file['adjunto']['tmp_name'];
    //             $ruta_file1 =  $ruta_doctos . $modelo->getImage();
    //             $response_up_file1 =  move_uploaded_file($tmp_cer1, $ruta_file1);
    //             if ($response_up_file1 == false) {
    //                 return false;
    //             }
    //         }

    //         /*-------------------------------------------
    //         [ En caso de que no haya nigun error ]*/
    //         $response = true;
    //     } catch (\Throwable $th) {
    //         getLoggerSystem()->error(getMensajeError($th));
    //     }


    //     /*-------------------------------------------
    //     [ Retorna Id de Recibo Insertado ]*/
    //     return $response;
    // }

    /**
     * Actualiza datos da un Usuario determinado.
     * 
     * @param object $modelo
     * Envío del modelo por valor.
     * 
     * @return bool $response
     * * true - indica que fue exitoso.
     * * false - en caso de falla.
     * 
     */
    public function updateRecord(ClientesModel &$model): bool
    {

        try {

            $response = false;

            /*-------------------------------------------
            [ Begin Transaction ]*/
            $this->getConexion()->beginTransaction();

            /*-------------------------------------------
            [ Actualizar Datos Generales de Usuario ]*/
            /*-------------------------------------------
            [ Actualizar Datos de Usuario ]*/
            if ($this->recordUpdate($model)) {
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
     * Subrutina dentro de updateRecord para crear el registro
     * 
     * @param object $modelo
     * Envío del modelo por valor.
     *
     *
     */
    public function recordUpdate(ClientesModel $model): bool
    {

        try {

            $response = false;

            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = "UPDATE " . self::PREFIJO_TABLA . SELF::TABLA . " SET ";
            $sql .= "clues = :clues, ";
            $sql .= "estatus_licencia = :estatus_licencia, ";
            $sql .= "tipo_licencia = :tipo_licencia, ";
            $sql .= "clave_licencia = :clave_licencia, ";
            $sql .= "datos_fiscales = :datos_fiscales, ";
            $sql .= "datos_contacto = :datos_contacto, ";
            $sql .= "url_imagen_WA = :url_imagen_WA, ";
            $sql .= "permite_uso_WA = :permite_uso_WA, ";
            $sql .= "nombre_cliente = :nombre_cliente, ";
            $sql .= "empresa_id = :empresa_id, ";
            $sql .= "sucursal_id = :sucursal_id, ";
            $sql .= "updated_at = current_timestamp, ";
            $sql .= "usuario_id_updated = :usuario_id_register ";
            $sql .= "WHERE ";
            $sql .= "id = :id ";

            /*-------------------------------------------
            [ Datos a insertar ]*/
            $arrData = [
                'id' => $model->getId(),
                'clues' => $model->getClues(),
                'estatus_licencia' => $model->getEstatusLicencia(),
                'tipo_licencia' => $model->getTipoLicencia(),
                'clave_licencia' => $model->getClaveLicencia(),
                'datos_fiscales' => $model->getDatosFiscales(),
                'datos_contacto' => $model->getDatosContacto(),
                'url_imagen_WA' => $model->getUrlImagenWA(),
                'permite_uso_WA' => $model->getPermiteUsoWA(),
                'nombre_cliente' => $model->getNombreCliente(),
                'empresa_id' => $model->getEmpresaId(),
                'sucursal_id' => $model->getSucursalId(),
                'usuario_id_register' =>  $model->getUsuarioIdUpdated()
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
     * Actualiza el estatus activo/inactivo de un Registro determinado.
     * 
     * @param object $modelo
     * Envío del modelo por valor.
     *
     * @return bool $response
     * * true - indica que fue exitoso.
     * * false - en caso de falla.
     * 
     */
    public function updateEstatusRecord(ClientesModel $model): bool
    {

        try {

            $response = false;

            /*-------------------------------------------
            [ Begin Transaction ]*/
            $this->getConexion()->beginTransaction();

            /*-------------------------------------------
                [ Instruccion sql ]*/
            $sql = "UPDATE " . self::PREFIJO_TABLA . SELF::TABLA . " SET ";
            $sql .= "activo = :activo ";
            $sql .= "WHERE  ";
            $sql .= "id = :id";

            $arrData = [
                'id' => $model->getId(),
                'activo' => $model->getActivo()
            ];
            $respuesta = $this->update($sql, $arrData);

            /*-------------------------------------------
            [ Ejecuta el Metodo delete de MySQL ]*/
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
     * Get the value of estatus_licencia
     */
    public function getEstatusLicencia()
    {
        return $this->estatus_licencia;
    }

    /**
     * Set the value of estatus_licencia
     */
    public function setEstatusLicencia($estatus_licencia): self
    {
        $this->estatus_licencia = $estatus_licencia;

        return $this;
    }

    /**
     * Get the value of tipo_licencia
     */
    public function getTipoLicencia()
    {
        return $this->tipo_licencia;
    }

    /**
     * Set the value of tipo_licencia
     */
    public function setTipoLicencia($tipo_licencia): self
    {
        $this->tipo_licencia = $tipo_licencia;

        return $this;
    }

    /**
     * Get the value of clave_licencia
     */
    public function getClaveLicencia()
    {
        return $this->clave_licencia;
    }

    /**
     * Set the value of clave_licencia
     */
    public function setClaveLicencia($clave_licencia): self
    {
        $this->clave_licencia = $clave_licencia;

        return $this;
    }

    /**
     * Get the value of datos_fiscales
     */
    public function getDatosFiscales()
    {
        return $this->datos_fiscales;
    }

    /**
     * Set the value of datos_fiscales
     */
    public function setDatosFiscales($datos_fiscales): self
    {
        $this->datos_fiscales = $datos_fiscales;

        return $this;
    }

    /**
     * Get the value of datos_contacto
     */
    public function getDatosContacto()
    {
        return $this->datos_contacto;
    }

    /**
     * Set the value of datos_contacto
     */
    public function setDatosContacto($datos_contacto): self
    {
        $this->datos_contacto = $datos_contacto;

        return $this;
    }

    /**
     * Get the value of url_imagen_WA
     */
    public function getUrlImagenWA()
    {
        return $this->url_imagen_WA;
    }

    /**
     * Set the value of url_imagen_WA
     */
    public function setUrlImagenWA($url_imagen_WA): self
    {
        $this->url_imagen_WA = $url_imagen_WA;

        return $this;
    }

    /**
     * Get the value of permite_uso_WA
     */
    public function getPermiteUsoWA()
    {
        return $this->permite_uso_WA;
    }

    /**
     * Set the value of permite_uso_WA
     */
    public function setPermiteUsoWA($permite_uso_WA): self
    {
        $this->permite_uso_WA = $permite_uso_WA;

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
     * Get the value of files
     */
    public function getFiles()
    {
        return $this->files;
    }

    /**
     * Set the value of files
     */
    public function setFiles($files): self
    {
        $this->files = $files;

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
     * Get the value of nombre_cliente
     */
    public function getNombreCliente()
    {
        return $this->nombre_cliente;
    }

    /**
     * Set the value of nombre_cliente
     */
    public function setNombreCliente($nombre_cliente): self
    {
        $this->nombre_cliente = $nombre_cliente;

        return $this;
    }
}
