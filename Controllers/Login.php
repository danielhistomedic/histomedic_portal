<?php

/**
 * Controlador Login 
 */
class Login extends Controllers
{

    private $session;
    private $permisosMod;

    /**
     * Método Constructor de Controlador Roles.
     * Inicializa Controllers::__construct
     * Inicializa y valida variables de sesión.
     */
    public function __construct()
    {
        parent::__construct();

        /*-------------------------------------------
        // [ Validación de Sesion ]*/
        $this->session = new Session;
        if ($this->session->getStatus(true)) {
            header('Location: ' . base_url() . '/inicio');
        }
    }

    /**
     * Carga la Vista Login. 
     * Este método llama el metodo getview($controller, $view, $data=""), donde:
     * * $controller = $this, 
     * * $view = Nombre del archivo de la vista, 
     * * $data = Array con los siguentes datos:
     * 1) Datos de encabezado de la pagina html, 
     * 2) Archivo *.js correspondiente a la vista.
     * ** NOTA. El array $data puede ampliarse segun la necesidad de la vista.
     */
    public function Login()
    {

        try {


            //Header
            $data['page_title'] = 'HISTOMEDIC';
            $data['meta_description'] = 'Sistema HistoMedic 1.0';
            $data['meta_keywords'] = "panel, administracion, hsitomedic, hospital";

            //Titulo Login
            $data['sistema'] = "Portal Clientes HistoMedic";
            $data['cliente'] = "Sistema de Gestion Hospitalaria";

            //JS Principal
            $data['page_functions_js'] = "login.js";
            $data['token'] = openssl_encrypt(KEY_LOGIN, METHODENCRIPT, KEY);


            /*-------------------------------------------
            [ Ejecuta el método para generar la vista en el navegador ]*/
            $this->views->getView($this, "login", $data);
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }
    }

    /**
     * Carga la Vista Login con el email del usuario confirmado
     * Este método llama el metodo getview($controller, $view, $data=""), donde:
     * * $controller = $this, 
     * * $view = Nombre del archivo de la vista, 
     * * $data = Array con los siguentes datos:
     * 1) Datos de encabezado de la pagina html, 
     * 2) Archivo *.js correspondiente a la vista.
     * ** NOTA. El array $data puede ampliarse segun la necesidad de la vista.
     */
    public function accesoConfirmado($token)
    {

        try {

            /*-------------------------------------------
            // [ Crea el array $data para enviar a la vista ]*/
            // $data['meta_keywords'] = "sistema, pss";
            // $data['meta_description'] = "Sistema de Gestión Comercializadora La Jaibita";
            // $data['meta_author'] = "Comercializadora La Jaibita";
            // $data['title'] = "Comercializadora La Jaibita Admin";


            // $usuario_model = new UsuariosModel;
            // $usuario = $usuario_model->selectRecordFromToken($token);
            // $data['usuario'] = strClean($usuario['usuario']);

            // $data['page_functions_js'] = "login.js";
            // $data['token'] = openssl_encrypt(KEY_LOGIN, METHODENCRIPT, KEY);

            // /*-------------------------------------------
            // [ Ejecuta el método para generar la vista en el navegador ]*/
            // $this->views->getView($this, "login", $data);
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }
    }

    /**
     * Validar acceso al sistema
     * 
     * @response $arrResponse, donde:
     * * respuesta (string). Valores 'ok'/'error'. 'ok' en caso de que la respuesta sea existosa repsonde '', caso contrario = 'error'.
     * * mostrar_mensaje (bool). Valores true/false en caso de que se desee mostrar modal con los resultados de la respuesta.
     * * tiempo (int). Total de segundos que desea que se muestre el mensaje modal de la respuesta.
     * * mensaje (string). Contiene el mensaje que aparecerá en el modal.
     * 
     * @return json json_encode($arrResponse, JSON_UNESCAPED_UNICODE).
     */
    public function validaAcceso()
    {

        try {

            if (empty($_POST)) {
                header('Location: ' . base_url());
            }

            /*-------------------------------------------
            [ Se reciben Datos del POST con FormData ]*/
            $email = strtolower(strClean($_POST['email']));
            $pass = strclean($_POST['pass']);
            $token = strClean($_POST['token']);
            $recordarme_post = 0;
            if (isset($_POST['recordarme'])) {
                $recordarme_post = 1;
            }

            /*-------------------------------------------
            [ Validaciones PHP ]*/
            $token_login = openssl_encrypt(KEY_LOGIN, METHODENCRIPT, KEY);
            if ($token != $token_login) {
                $arrResponse = getResponse("Formulario No Válido");
                die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
            }
            if ($email == '') {
                $arrResponse = getResponse("Usuario o Password No Válido");
                die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
            }
            if ($pass == '') {
                $arrResponse = getResponse("Usuario o Password No Válido");
                die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
            }


            /*-------------------------------------------
            [ Validar si email ya fue confirmado ]*/
            // $confirmado = $this->usuarioConfirmado($email);
            // if (!$confirmado) {
            //     $arrResponse = getResponse(
            //         "Debe confirmar su correo antes de hacer uso del Sistema. <br>
            //          Verifique su cuenta de correo y de Clic en el Botón <strong>'Confirmar Cuenta'</strong> en el mensaje del correo que recibió después de realizar su registro.",
            //         "error",
            //         true,
            //         10000
            //     );
            //     die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
            // }


            /*-------------------------------------------
            [ Hash Password ]*/
            $password_hash = hash('SHA256', $pass);

            /*-------------------------------------------
            [ Conexion Admin ]*/

            try {

                $conn_admin = new Conexionadmin;
                $con_ext =  $conn_admin->connectadmin();

                $query = "SELECT ";
                $query .= "t.id, t.clues, cl.db_name, cl.db_user, cl.db_pass, cl.url_logo ";
                $query .= "FROM ssf_usuarios t ";
                $query .= "INNER JOIN ssf_clientes cl on (cl.clues = t.clues) ";
                $query .= "WHERE  ";
                $query .= "t.usuario = :usuario AND ";
                $query .= "t.pass = :pass";
                $arrValues = [
                    'usuario' => $email,
                    'pass' =>  $password_hash
                ];
                $stm = $con_ext->prepare($query);
                $result = $stm->execute($arrValues);
                $arrUsuaurioAdmin = array();
                if (!$result) {
                    $arrResponse = getResponse("Usuario o Password No Válido");
                    die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
                } else {
                    $response = $stm->fetch(PDO::FETCH_ASSOC);
                    if ($response != false) {
                        $arrUsuaurioAdmin = $response;
                    } else {
                        $arrResponse = getResponse("Usuario o Password No Válido");
                        die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
                    }
                }
            } catch (\Throwable $th) {
                $arrResponse = getResponse("Usuario o Password No Válido");
                die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
            }


            /*-------------------------------------------
            [ Accesos a Admin al Iniciar el Portal ]*/
            $this->session->add('DB_HOST', DB_HOST);
            $this->session->add('DB_NAME', $arrUsuaurioAdmin['db_name']);
            $this->session->add('DB_PORT', DB_PORT);
            $this->session->add('DB_USER', $arrUsuaurioAdmin['db_user']);
            $this->session->add('DB_PASSWORD', $arrUsuaurioAdmin['db_pass']);
            /*------------------------------------------- */


            /* ===================================================
            [ Continua Proceso con la Base de Datos Correspondiente al Cliente ]*/


            /*-------------------------------------------
            [ Se aignan las variables al Modelo ]*/
            $user_model = new UsuariosModel;
            $user_model->setUsuario($email);
            $user_model->setPass($password_hash);

            /*-------------------------------------------
            [ Se ejecuta el Método loginUser del modelo para validar al usuario ]*/
            $usuario = $user_model->validaDatosUsuario($user_model);

            if (empty($usuario)) {
                $arrResponse = getResponse("Usuario o Password No Válido");
                die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
            }

            //Valida si el usuario está activo NO se ocupa, se va a ver edentro validar de acuerdo el estatus de activo o inactivo los privilegios de acceso.
            if ($usuario['activo'] == 0) {
                die(json_encode(getResponse('USUARIO INACTIVO. <br> Contacte a soporte@histomedic.mx.'), JSON_UNESCAPED_UNICODE));
            }

            /*-------------------------------------------
            [ Asigan valores de usuario ] */
            $usuario_id = intval($usuario['id']);

            /*-------------------------------------------
            [ Valida si solo pertecece a una Unidad Médica ] */
            $empresas_model = new EmpresasModel;
            $empresas_model->setUsuarioId(intval($usuario_id));


            $arrEmpresas = $empresas_model->getEmpresasUsuarios($empresas_model);
            $total_empresas = count($arrEmpresas);

            if ($total_empresas == 1) {
                $empresa_id = intval($arrEmpresas[0]['empresa_id']);
                $sucursal_id = intval($arrEmpresas[0]['sucursal_id']);
            } else {
                // Se debe validar y
                // buscar un modo de enviar un modal para que seleccione la empresa y sucursal donde va a laborar
            }

            //Valida si el usuario está activo NO se ocupa, se va a ver edentro validar de acuerdo el estatus de activo o inactivo los privilegios de acceso.
            if ($arrEmpresas[0]['activo'] == 0) {
                die(json_encode(getResponse('USUARIO INACTIVO. <br> Contacte al Administrador de su Empresa o Sucursal.'), JSON_UNESCAPED_UNICODE));
            }

            $arrUnidadMedica = $empresas_model->getDataUnidadMedica($arrUsuaurioAdmin['clues']);

            /*-------------------------------------------
            [ Obtener Datos General de Perfil para session ] */
            $user_model->setEmpresaId($empresa_id);
            $user_model->setSucursalId($sucursal_id);
            $user_model->setId($usuario_id);

            $arrUsuario = $user_model->selectUsuarioLogin($user_model);
            if (count($arrUsuario) == 0) {
                $arrResponse = getResponse("Err Code 1003. Usuario o contraseña invalido, intente nuevamente");
                die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
            };

            $user_model->setUsuarioLocal($arrUsuario['usuario_local']);
            $arrUsuarioCatMedico = $user_model->selectUsuarioCatMedico($user_model);


            /*-------------------------------------------
            [ Inicializa las variables de sesión ] */
            $this->session->add('usuario', $arrUsuario['usuario']);
            $this->session->add('theme', $arrUsuario['theme']);
            $this->session->add('usuario_id', $usuario_id);
            $this->session->add('email', $arrUsuario['email']);
            $this->session->add('empresa_id', $empresa_id);
            $this->session->add('sucursal_id', $sucursal_id);
            $this->session->add('nombre', $arrUsuario['nombre'] . ' ' . $arrUsuario['paterno'] . ' ' . $arrUsuario['materno']);
            $this->session->add('nombre_solo', $arrUsuario['nombre']);
            $this->session->add('paterno', $arrUsuario['paterno']);
            $this->session->add('rol_id', $arrUsuario['rol_id']);
            $this->session->add('rol', $arrUsuario['rol']);
            $this->session->add('recordarme', $recordarme_post);
            $this->session->add('clues', $arrUsuaurioAdmin['clues']);
            $this->session->add('url_logo', $arrUsuaurioAdmin['url_logo']);
            $this->session->add('unidad_medica', $arrUnidadMedica['cNombreAbreviado']);
            $this->session->add('ccveusuario', $arrUsuarioCatMedico['ccvemedico']);
            $this->session->add('id_user_admin', $arrUsuario['id_user_admin']);

            /*-------------------------------------------
            [ Set Auth Cookies if 'Remember Me' checked ] */
            if ($recordarme_post == 1) {

                $usuario_encrypted = openssl_encrypt($arrUsuario['usuario'], METHODENCRIPT, KEY);
                $this->session->setCookie("usuario", $usuario_encrypted, $this->session->getCookieExpirationTime());

                $password_encrypted = openssl_encrypt($password_hash, METHODENCRIPT, KEY);
                $this->session->setCookie("password", $password_encrypted, $this->session->getCookieExpirationTime());

                $loginModel = new LoginModel;
                $loginModel->insertToken($usuario_encrypted, $password_encrypted, '', 1);
            }

            $arrResponse = getResponse("Acceso Autorizado", "ok", false);
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
            $arrResponse = getResponse("Code Error log_1001. Usuario o contraseña invalido, intente nuevamente");
        }

        /*-------------------------------------------
        [ Retorna respuesta json_encode ]*/
        die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
    }

    /**
     * Subrutina de validaAcceso para verificar si el usuario ya confirmó si cuenta de email.
     * 
     * @return bool $response.
     */
    private function usuarioConfirmado(string $usuario): bool
    {

        $response = true;

        // $usuario_model = new UsuariosModel;
        // $usuario = $usuario_model->selectRecordFromUsuario($usuario);
        // if (empty($usuario)) {
        //     return false;
        // }
        // if ($usuario['email_confirmado'] == 1) {
        //     return true;
        // }

        return $response;
    }


    /**
     * Abrir Modal de Terminso y Condiciones
     *
     * Ejecuta la funcion getModal(string $nameModal, $data) para mostrar el formualrio
     * de registro de seguimiento de prospectos, donde:
     * 1) $nameModal = Id del elemento modal que se va a ejecutar.
     * 2) $data = Array con los datos complementarios para llenar datos en la vista del Modal
     *
     */
    public function getModalTerminosCondiciones(): void
    {

        try {

            $data = array();

            /*-------------------------------------------
            [ Obtiene html del modal de permisos enviando como parametro data, el array $arrPermisoRol ]*/
            $html = getModal("modalTerminos", $data);
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }
    }

    /*-------------------------------------------
    [ GETTERS Y SETTERS ]*/
}
