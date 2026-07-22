<?php

/**
 * Clase TutorialesModel
 */
class TutorialesModel extends Mysqladmin
{

    private $id;
    private $empresa_id;
    private $sucursal_id;
    private $archivo;
    private $titulo;
    private $menu;
    private $submenu;
    private $descripcion;
    private $activo;
    private $created_at;
    private $usuario_id_created;
    private $updated_at;
    private $usuario_id_updated;
    private $filtro;
    private $arrFiltro;

    const TABLA = "tutoriales";
    const PREFIJO_TABLA = "ssf_";

    /**
     * Método Constructor de TutorialesModel.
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
    public function selectRecords(TutorialesModel $model, bool $ordenarAlfabeticamente = false): array
    {

        try {

            $arrResponse = array();

            /*-------------------------------------------
            [ Instruccion sql ]*/

            $sql = "SELECT ";
            $sql .= "t.* ";
            $sql .= "FROM " . self::PREFIJO_TABLA . self::TABLA . " t ";
            $sql .= "WHERE ";
            $sql .= "t.empresa_id = :empresa_id ";
            if ($ordenarAlfabeticamente) {
                $sql .= "ORDER BY t.descripcion";
            } else {
                $sql .= "ORDER BY t.created_at DESC";
            }

            /*-------------------------------------------
                [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [
                'empresa_id' => $model->getEmpresaId()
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
     * Obtiene la lista de registros para llenar DataTable o Selects de un texto determinado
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
    public function selectRecordsFiltro(TutorialesModel $model, bool $ordenarAlfabeticamente = false): array
    {

        try {

            $filtro = str_replace(' ', '%', $model->getFiltro());

            $arrResponse = array();

            /*-------------------------------------------
            [ Instruccion sql ]*/

            $sql = "SELECT ";
            $sql .= "t.* ";
            $sql .= "FROM " . self::PREFIJO_TABLA . self::TABLA . " t ";
            $sql .= "WHERE ";
            $sql .= "activo = 1 and ";
            $sql .= "(t.titulo LIKE '%" . $filtro . "%' OR ";
            $sql .= " t.menu LIKE '%" . $filtro . "%' OR ";
            $sql .= " t.submenu LIKE '%" . $filtro . "%' OR ";
            $sql .= " t.descripcion LIKE '%" . $filtro . "%') and ";
            $sql .= "t.empresa_id = :empresa_id ";
            if ($ordenarAlfabeticamente) {
                $sql .= "ORDER BY t.descripcion";
            } else {
                $sql .= "ORDER BY t.created_at DESC";
            }

            /*-------------------------------------------
                [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [
                'empresa_id' => $model->getEmpresaId()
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
     * Obtiene la lista de registros para llenar DataTable o Selects de un menu determinado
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
    public function selectRecordsFiltroMenu(TutorialesModel $model, bool $ordenarAlfabeticamente = false): array
    {

        try {

            $filtro =  $model->getFiltro();
            $arrResponse = array();

            /*-------------------------------------------
            [ Instruccion sql ]*/

            if ($filtro == 'Todos') {
                $sql = "SELECT ";
                $sql .= "t.* ";
                $sql .= "FROM " . self::PREFIJO_TABLA . self::TABLA . " t ";
                $sql .= "WHERE ";
                $sql .= "activo = 1 and ";
                $sql .= "t.empresa_id = :empresa_id ";
                if ($ordenarAlfabeticamente) {
                    $sql .= "ORDER BY t.descripcion";
                } else {
                    $sql .= "ORDER BY t.created_at DESC";
                }

                /*-------------------------------------------
                [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
                $arr_values = [
                    'empresa_id' => $model->getEmpresaId()
                ];
            } else {

                $sql = "SELECT ";
                $sql .= "t.* ";
                $sql .= "FROM " . self::PREFIJO_TABLA . self::TABLA . " t ";
                $sql .= "WHERE ";
                $sql .= "activo = 1 and ";
                $sql .= "menu = :menu and ";
                $sql .= "t.empresa_id = :empresa_id ";
                if ($ordenarAlfabeticamente) {
                    $sql .= "ORDER BY t.descripcion";
                } else {
                    $sql .= "ORDER BY t.created_at DESC";
                }

                /*-------------------------------------------
                [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
                $arr_values = [
                    'menu' => $filtro,
                    'empresa_id' => $model->getEmpresaId()
                ];
            }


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
     * Obtiene la lista de registros para llenar DataTable o Selects de un menu y submenu determinado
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
    public function selectRecordsFiltroSubMenu(TutorialesModel $model, bool $ordenarAlfabeticamente = false): array
    {

        try {

            $arrFiltro = $model->getArrFiltro();
            $menu = $arrFiltro['menu'];
            $submenu = $arrFiltro['submenu'];

            $arrResponse = array();

            /*-------------------------------------------
            [ Instruccion sql ]*/

            if ($submenu == 'Todos') {
                $submenu_filtro = '';
            } else {
                $submenu_filtro = 'and submenu = :submenu ';
            }

            $sql = "SELECT ";
            $sql .= "t.* ";
            $sql .= "FROM " . self::PREFIJO_TABLA . self::TABLA . " t ";
            $sql .= "WHERE ";
            $sql .= "activo = 1 and ";
            $sql .= "menu = :menu and ";
            $sql .= "t.empresa_id = :empresa_id ";
            $sql .= $submenu_filtro;
            if ($ordenarAlfabeticamente) {
                $sql .= "ORDER BY t.descripcion";
            } else {
                $sql .= "ORDER BY t.created_at DESC";
            }


            /*-------------------------------------------
            [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            if ($submenu == 'Todos') {
                $arr_values = [
                    'menu' => $menu,
                    'empresa_id' => $model->getEmpresaId()
                ];
            } else {
                $arr_values = [
                    'menu' => $menu,
                    'submenu' => $submenu,
                    'empresa_id' => $model->getEmpresaId()
                ];
            }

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
     * Obtiene la lista de registros para llenar DataTable o Selects de todos los menus
     *
     * 
     * @return array $arrResponse
     * * Retorna array de tipo:
     *   fetchAll(PDO::FETCH_ASSOC): returns an array containing all of the remaining rows in the result set. 
     * 
     */
    public function selectRecordsMenu(TutorialesModel $model): array
    {

        try {

            $arrResponse = array();

            /*-------------------------------------------
            [ Instruccion sql ]*/

            $sql = "SELECT ";
            $sql .= "distinct t.menu ";
            $sql .= "FROM " . self::PREFIJO_TABLA . self::TABLA . " t ";
            $sql .= "WHERE t.activo = 1 and ";
            $sql .= "t.empresa_id = :empresa_id ";
            $sql .= "ORDER BY t.menu ";

            /*-------------------------------------------
                [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [
                'empresa_id' => $model->getEmpresaId()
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
     * Obtiene la lista de registros para llenar DataTable o Selects de todos los submenus
     * de un menu determinado
     *
     * 
     * @return array $arrResponse
     * * Retorna array de tipo:
     *   fetchAll(PDO::FETCH_ASSOC): returns an array containing all of the remaining rows in the result set. 
     * 
     */
    public function selectRecordsSubmenu(TutorialesModel $model): array
    {

        try {

            $arrResponse = array();

            /*-------------------------------------------
            [ Instruccion sql ]*/

            $sql = "SELECT ";
            $sql .= "distinct t.submenu ";
            $sql .= "FROM " . self::PREFIJO_TABLA . self::TABLA . " t ";
            $sql .= "WHERE t.activo = 1 and menu = :menu and ";
            $sql .= "t.empresa_id = :empresa_id ";
            $sql .= "ORDER BY t.submenu ";

            /*-------------------------------------------
                [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [
                'menu' => $model->getMenu(),
                'empresa_id' => $model->getEmpresaId()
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
    public function selectRecord(TutorialesModel $model): array
    {

        try {

            $arrResponse = array();

            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = "SELECT ";
            $sql .= "t.*, CONCAT_WS(' ', usr_dg.nombre, usr_dg.paterno, usr_dg.materno) AS usuario ";
            $sql .= "FROM " . self::PREFIJO_TABLA . self::TABLA . " t ";
            $sql .= "INNER JOIN " . self::PREFIJO_TABLA . "usuarios_datos_generales usr_dg ON (usr_dg.usuario_id = t.usuario_id_updated) ";
            $sql .= "WHERE ";
            $sql .= "t.empresa_id = :empresa_id and ";
            $sql .= "t.id = :record_id ";

            /*-------------------------------------------
            [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [
                'empresa_id' => $model->getEmpresaId(),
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
     * Valida para evitar registros nuevos duplicados
     * 
     * @return bool $response
     * * true indica si el registro ya existe.
     * * false en caso de que no exista.
     * 
     */
    public function validInsertExist(TutorialesModel $model): bool
    {

        try {


            $response = false;

            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = "SELECT ";
            $sql .= "t.titulo ";
            $sql .= "FROM " . self::PREFIJO_TABLA . self::TABLA . " t ";
            $sql .= "WHERE ";
            $sql .= "t.empresa_id = :empresa_id and ";
            $sql .= "t.titulo = :titulo ";

            /*-------------------------------------------
            [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [
                'empresa_id' => $model->getEmpresaId(),
                'titulo' => $model->getTitulo()
            ];

            /*-------------------------------------------
            [ Ejecuta el Metodo selectModel de MySQL ]*/
            $arrResponse = $this->select($sql, $arr_values);
            if (!empty($arrResponse)) {
                return true;
            }
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna array asociativo con los datos del registro o empty en caso de error ]*/
        return $response;
    }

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
    public function insertRecord(TutorialesModel $modelo): bool
    {

        try {

            $response = false;

            /*-------------------------------------------
            [ Begin Transaction ]*/
            $this->getConexion()->beginTransaction();

            /*-------------------------------------------
            [ Registrar Datos ]*/
            $id =  $this->recordCreate($modelo);
            if ($id > 0) {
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
     * @param object Model $modelo
     * Envío del modelo por referencia con los datos requeridos para el insert
     *
     */
    private function recordCreate(TutorialesModel $model): int
    {

        $result = 0;

        /*-------------------------------------------
        [ Instruccion sql ]*/
        $sql = "INSERT INTO " . self::PREFIJO_TABLA . self::TABLA . " SET ";
        $sql .= "empresa_id = :empresa_id, ";
        $sql .= "sucursal_id = :sucursal_id, ";
        $sql .= "archivo = :archivo, ";
        $sql .= "titulo = :titulo, ";
        $sql .= "menu = :menu, ";
        $sql .= "submenu = :submenu, ";
        $sql .= "descripcion = :descripcion, ";
        $sql .= "activo = 1, ";
        $sql .= "created_at = current_timestamp, ";
        $sql .= "updated_at = current_timestamp, ";
        $sql .= "usuario_id_created = :usuario_id_register, ";
        $sql .= "usuario_id_updated = :usuario_id_register ";

        /*-------------------------------------------
        [ Datos a insertar ]*/
        $arrData = [
            'empresa_id' => $model->getEmpresaId(),
            'sucursal_id' => $model->getSucursalId(),
            'archivo' => $model->getArchivo(),
            'titulo' => $model->getTitulo(),
            'menu' => $model->getMenu(),
            'submenu' => $model->getSubmenu(),
            'descripcion' => $model->getDescripcion(),
            'usuario_id_register' => $model->getUsuarioIdCreated()
        ];

        /*-------------------------------------------
        [ Ejecuta el Metodo insert de MySQL ]*/
        $lastInsertId = $this->insert($sql, $arrData);
        if ($lastInsertId > 0) {
            $model->setId($lastInsertId);
            $result = $lastInsertId;
        }

        /*-------------------------------------------
        [ Retorna Id de Recibo Insertado ]*/
        return $result;
    }

    /**
     * Validación para evitar registros existentes se puedan duplicar
     * 
     * @return bool $response
     * * true indica si el registro ya existe.
     * * false en caso de que no exista.
     * 
     */
    public function validUpdateExistRecord(TutorialesModel $model): bool
    {

        try {

            $response = false;

            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = "SELECT ";
            $sql .= "t.id  ";
            $sql .= "FROM " . self::PREFIJO_TABLA . self::TABLA . " t ";
            $sql .= "WHERE ";
            $sql .= "t.titulo = :titulo and ";
            $sql .= "t.id NOT IN(:id) ";

            /*-------------------------------------------
            [ Parametros condicionales, se envía vacío en caso de no aplicar ]*/
            $arr_values = [
                'titulo' => $model->getTitulo(),
                'id' => $model->getId()
            ];

            /*-------------------------------------------
            [ Ejecuta el Metodo selectModel de MySQL ]*/
            $arrResponse = $this->select($sql, $arr_values);
            if (!empty($arrResponse)) {
                $response = true;
            }
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna bolleano ]*/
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
    public function updateRecord(TutorialesModel $modelo): bool
    {

        try {

            $response = false;

            /*-------------------------------------------
            [ Begin Transaction ]*/
            $this->getConexion()->beginTransaction();

            // /*-------------------------------------------
            // [ Guardar Datos  ]*/
            $result =  $this->recordUpdate($modelo);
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
     * Subrutina dentro de updateRecord para actualizar datos de registro
     * 
     * @param object $modelo
     * Envío de object TutorialesModel por valor, que contine la información a actualizar y
     * los parámetros condicionales para realizar el update.
     * 
     * 
     */
    private function recordUpdate(TutorialesModel $model): bool
    {

        $response = false;

        /*-------------------------------------------
        [ Instruccion sql ]*/
        $sql = "UPDATE " . self::PREFIJO_TABLA . self::TABLA . " SET ";
        $sql .= "empresa_id = :empresa_id, ";
        $sql .= "sucursal_id = :sucursal_id, ";
        $sql .= "archivo = :archivo, ";
        $sql .= "titulo = :titulo, ";
        $sql .= "menu = :menu, ";
        $sql .= "submenu = :submenu, ";
        $sql .= "descripcion = :descripcion, ";
        $sql .= "updated_at = current_timestamp, ";
        $sql .= "usuario_id_updated = :usuario_id_register ";
        $sql .= "WHERE ";
        $sql .= "id = :id ";

        /*-------------------------------------------
        [ Datos a actualizar y parámetros condicionales para realizar el update ]*/
        $arrData = [
            'id' => $model->getId(),
            'empresa_id' => $model->getEmpresaId(),
            'sucursal_id' => $model->getSucursalId(),
            'archivo' => $model->getArchivo(),
            'titulo' => $model->getTitulo(),
            'menu' => $model->getMenu(),
            'submenu' => $model->getSubmenu(),
            'descripcion' => $model->getDescripcion(),
            'usuario_id_register' => $model->getUsuarioIdUpdated()
        ];

        /*-------------------------------------------
        [ Ejecuta el Metodo update de MySQL ]*/
        $response = $this->update($sql, $arrData);

        /*-------------------------------------------
        [ devuelve boleeano ]*/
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
    public function updateEstatusRecord(TutorialesModel $model): bool
    {

        try {

            $response = false;

            /*-------------------------------------------
            [ Begin Transaction ]*/
            $this->getConexion()->beginTransaction();

            /*-------------------------------------------
            [ Instruccion sql ]*/
            $sql = "UPDATE " . self::PREFIJO_TABLA . self::TABLA . " SET ";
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
     * Get the value of archivo
     */
    public function getArchivo()
    {
        return $this->archivo;
    }

    /**
     * Set the value of archivo
     */
    public function setArchivo($archivo): self
    {
        $this->archivo = $archivo;

        return $this;
    }

    /**
     * Get the value of titulo
     */
    public function getTitulo()
    {
        return $this->titulo;
    }

    /**
     * Set the value of titulo
     */
    public function setTitulo($titulo): self
    {
        $this->titulo = $titulo;

        return $this;
    }

    /**
     * Get the value of menu
     */
    public function getMenu()
    {
        return $this->menu;
    }

    /**
     * Set the value of menu
     */
    public function setMenu($menu): self
    {
        $this->menu = $menu;

        return $this;
    }

    /**
     * Get the value of submenu
     */
    public function getSubmenu()
    {
        return $this->submenu;
    }

    /**
     * Set the value of submenu
     */
    public function setSubmenu($submenu): self
    {
        $this->submenu = $submenu;

        return $this;
    }

    /**
     * Get the value of descripcion
     */
    public function getDescripcion()
    {
        return $this->descripcion;
    }

    /**
     * Set the value of descripcion
     */
    public function setDescripcion($descripcion): self
    {
        $this->descripcion = $descripcion;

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
     * Get the value of arrFiltro
     */
    public function getArrFiltro()
    {
        return $this->arrFiltro;
    }

    /**
     * Set the value of arrFiltro
     */
    public function setArrFiltro($arrFiltro): self
    {
        $this->arrFiltro = $arrFiltro;

        return $this;
    }
}
