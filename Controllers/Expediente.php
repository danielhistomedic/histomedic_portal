<?php

/**
 * Controlador Expediente 
 */
class Expediente extends Controllers
{

    private $session;
    private $permisosMod;

    const prefijo_msj_error = "expediente";

    /**
     * Método Constructor de Controlador Expediente.
     * Inicializa Controllers::__construct.
     * Inicializa y valida datos de session.
     */
    public function __construct()
    {
        parent::__construct();

        /*-------------------------------------------
        // [ Validación de Sesion ]*/
        $this->session = new Session;
        if (!$this->session->getStatus()) {
            $this->session->redirect('inicio');
        }
    }

    /**
     * Carga la Vista Expediente. 
     * Este método llama el metodo getview($controller, $view, $data=""), donde:
     * * $controller = $this, 
     * * $view = Nombre del archivo de la vista, 
     * * $data = Array con los siguentes datos:
     * 1) Datos de encabezado de la pagina html, 
     * 2) Archivo *.js correspondiente a la vista.
     * ** NOTA. El array $data puede ampliarse segun la necesidad de la vista.
     */
    public function Expediente()
    {

        try {

            /*-------------------------------------------
            [ Validación de Permisos ]*/
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                $this->session->redirect('inicio');
                return;
            }
            $this->permisosMod = $arrPermisos[MOD_EXPEDIENTE];

            /*-------------------------------------------
            [ Obtener datos de Modulo ]*/
            $menus_model = new MenusModel;
            $menu = $menus_model->selectMenu(MOD_EXPEDIENTE);

            // Valida si tiene acceso a la pagina.
            if (!$this->permisosMod['r']) {
                echo "<h4>Lo sentimos, Acceso restringido</h4>";
                die();
            }

            // Asigna los permisos de Módulo y SideBar
            $data['permisos'] = $arrPermisos;
            $data['permisosMod'] = $this->permisosMod;

            //Datos de Usuario en Sesión.
            $data['empresa_id'] = $this->session->get('empresa_id');
            $data['sucursal_id'] = $this->session->get('sucursal_id');
            $data['theme'] = $this->session->get('theme');
            $data['usuario']['nombre_solo'] = $this->session->get('nombre_solo');
            $data['usuario']['paterno'] = $this->session->get('paterno');
            $data['usuario']['email'] = $this->session->get('email');
            $data['usuario']['rol'] = $this->session->get('rol');
            $data['url_logo'] = $this->session->get('url_logo');

            // Configuracion
            $configuracion_model = new ConfiguracionModel;
            $configuracion_model->setEmpresaId(1);
            $configuracion = $configuracion_model->selectRecord($configuracion_model);
            $data['configuracion'] = $configuracion;

            $fecha_act_data_model = new CatalogosModel;
            $arrFechaActData = $fecha_act_data_model->selectUltimaFechaHoraActualizacionDatos();
            $data['fecha_act_data'] = formatDateTime($arrFechaActData['fchActual']);

            //Id de Menu para script de Pemisos de Boton exportar a Excel
            $data['menu'] = MOD_EXPEDIENTE;

            //Header
            $data['page_title'] = $menu['name'];
            $data['meta_description'] = $menu['descripcion'];
            $data['meta_keywords'] =  $menu['tags'];

            //Form Principal
            $data['icon_form_title'] = $menu['icon_form_title'];
            $data['page_form_title'] = $menu['icon_form_title'] . $menu['form_title'];

            //Breadcrump
            $data['page_breadcrumb'] = $menu['breadcrumb'];

            //Card Principal
            $data['page_card_title'] =  $menu['card_title'];
            $data['page_card_description'] = $menu['descripcion'];

            //JS Principal
            $data['page_functions_js'] = $menu['js'];

            //Call Vista
            $this->views->getView($this, $menu['views'], $data);
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }
    }

    /**
     * Obtiene la lista de registros, de pacientes ingresados. 
     * 
     * @return string $htmlOptions
     * 
     */
    public function getSelectPacientesIngresados()
    {

        try {

            /*-------------------------------------------
            [ Variables locales. ]*/
            $htmlOptions = '';

            /*-------------------------------------------
            [ Asignar varibales de sesión ]*/
            $empresa_id = $this->session->get('empresa_id');
            $sucursal_id = $this->session->get('sucursal_id');
            $rol_id = $this->session->get('rol_id');
            $ccveusuario = $this->session->get('ccveusuario');

            /*-------------------------------------------
            [ Generar HTML ]*/
            $htmlOptions .= '<option value="" selected="selected" disabled>Seleccione una opcion</option>';
            $class_model = new PacientesModel;
            // $class_model->setEmpresaId($empresa_id);

            if ($rol_id == 2) {
                $arrData = $class_model->selectPacientesIngresadosMedico($ccveusuario);
            } else {
                $arrData = $class_model->selectPacientesIngresados();
            }

            if (count($arrData) > 0) {
                for ($i = 0; $i < count($arrData); $i++) {
                    $htmlOptions .= '<option value="' . $arrData[$i]['Id'] . '">' . $arrData[$i]['cdsccama'] . ' &nbsp;&nbsp; Paciente: ' . $arrData[$i]['Paciente'] . '</option>';
                }
            }
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna respuesta string html ]*/
        die($htmlOptions);
    }

    /**
     * Obtiene la data para el llenado del calendario fullcalendar
     * 
     * @return string $htmlOptions
     * 
     */
    public function getPacienteIngresado()
    {

        try {

            /*-------------------------------------------
            [ Validación de Permisos ]*/
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                $this->session->redirect('inicio');
                return;
            }
            $this->permisosMod = $arrPermisos[MOD_EXPEDIENTE];

            /*-------------------------------------------
            [ Obtener datos de Modulo ]*/
            $menus_model = new MenusModel;
            $menu = $menus_model->selectMenu(MOD_EXPEDIENTE);

            // Valida si tiene acceso a la pagina.
            if (!$this->permisosMod['r']) {
                die(json_encode(getResponse('Acceso restringido'), JSON_UNESCAPED_UNICODE));
            }

            /*-------------------------------------------
            [ Se reciben Datos del POST, y se limpian los datos recibidos ]*/
            $recepcion_id = strClean($_POST['recepcion_id']);

            /*-------------------------------------------
            [ Valida Datos de Form ]*/
            if ($recepcion_id == '') {
                die(json_encode(getResponse('Debe seleccionar un paciente'), JSON_UNESCAPED_UNICODE));
            }

            /*-------------------------------------------
            [ Variables locales. ]*/
            $arrResponse = array();
            $html_response = '';

            /*-------------------------------------------
            [ Asignar varibales de sesión ]*/
            $empresa_id = $this->session->get('empresa_id');
            $sucursal_id = $this->session->get('sucursal_id');

            /*-------------------------------------------
            [ Obtener Datos ]*/
            $class_model = new PacientesModel;
            $arrData = $class_model->selectPacienteIngresado($recepcion_id);

            $sexo_icon = '';
            $sexo = $arrData['sexo'];
            if ($sexo == 'MASCULINO') {
                $sexo_icon = '<i class="fa-solid fa-mars fa-fw fa-lg text-primary"></i>';
            } else {
                $sexo_icon = '<i class="fa-solid fa-venus fa-fw fa-lg text-primary"></i>';
            }
            $html_response = '<div class="card-body border shadow">
                                        <div class="row">
                                            <div class="col-lg-2-5 col-xl-1-5 pt-3 pb-3">
                                                <i class="card-big-info-icon fa-regular fa-bed-pulse"></i>
                                                <h2 class="card-big-info-title">' . $arrData['cdsccama'] . '</h2>
                                                <p class="card-big-info-desc m-0"> ' . $sexo_icon  . ' ' . $arrData['Paciente'] . '.</p>
                                            </div>
                                            <div class="col-lg-3-5 col-xl-4-5 pt-3">

                                                <ul class="list list-unstyled mb-0">
                                                    <li class="activity-item mb-1">
                                                        <span class="activity-time text-info text-shadow">Paciente:</span> <i class="fas fa-chevron-right text-color-primary"></i>
                                                        <span class="activity-description">
                                                            <p class="m-0 text-color-dark"><strong>' . $arrData['Paciente'] . '</strong></p>
                                                        </span>
                                                    </li>
                                                    <li class="activity-item mb-1">
                                                        <span class="activity-time text-info text-shadow">Num. Exp:</span> <i class="fas fa-chevron-right text-color-primary"></i>
                                                        <span class="activity-description">
                                                            <p class="m-0 text-color-dark"><strong>' . $arrData['iNumExpediente'] . '</strong></p>
                                                        </span>
                                                    </li>
                                                    <li class="activity-item mb-1">
                                                        <span class="activity-time text-info text-shadow">Fecha de Nacimiento:</span> <i class="fas fa-chevron-right text-color-primary"></i>
                                                        <span class="activity-description">
                                                            <p class="m-0 text-color-dark"><strong>' . formatDate($arrData['fecha_nacimiento']) . '</strong></p>
                                                        </span>
                                                    </li>
                                                     <li class="activity-item mb-1">
                                                        <span class="activity-time text-info text-shadow">Edad Actual:</span> <i class="fas fa-chevron-right text-color-primary"></i>
                                                        <span class="activity-description">
                                                            <p class="m-0 text-color-dark"><strong>' . $arrData['edad_actual'] . '</strong></p>
                                                        </span>
                                                    </li>
                                                    <li class="activity-item mb-1">
                                                        <span class="activity-time text-info text-shadow">Medico Ingresa:</span> <i class="fas fa-chevron-right text-color-primary"></i>
                                                        <span class="activity-description">
                                                            <p class="m-0 text-color-dark"><strong>' . $arrData['Medico'] . '</strong></p>
                                                        </span>
                                                    </li>
                                                    <li class="activity-item mb-1">
                                                        <span class="activity-time text-info text-shadow">Hora de Ingreso:</span> <i class="fas fa-chevron-right text-color-primary"></i>
                                                        <span class="activity-description">
                                                            <p class="m-0 text-color-dark"><strong>' . formatDateHms($arrData['fchHoraRecepcion']) . '</strong></p>
                                                        </span>
                                                    </li>
                                                    <li class="activity-item mb-1">
                                                        <span class="activity-time text-info text-shadow">Tiempo Ingresado:</span> <i class="fas fa-chevron-right text-color-primary"></i>
                                                        <span class="activity-description">
                                                            <p class="m-0 text-color-dark"><strong>' . $arrData['tiempo_ingresado'] . '</strong></p>
                                                        </span>
                                                    </li>
                                                </ul>

                                            </div>
                                        </div>
                                    </div>';

            $arrResponse = getResponse('Datos encontrados', 'ok', false);
            $arrResponse['data'] = $arrData;
            $arrResponse['html'] = $html_response;
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna respuesta string html ]*/
        die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
    }

    /**
     * Obtiene la data para el llenado del calendario fullcalendar
     * 
     * @return string $htmlOptions
     * 
     */
    public function getPacienteBusqueda()
    {

        try {

            /*-------------------------------------------
            [ Validación de Permisos ]*/
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                $this->session->redirect('inicio');
                return;
            }
            $this->permisosMod = $arrPermisos[MOD_EXPEDIENTE];

            /*-------------------------------------------
            [ Obtener datos de Modulo ]*/
            $menus_model = new MenusModel;
            $menu = $menus_model->selectMenu(MOD_EXPEDIENTE);

            // Valida si tiene acceso a la pagina.
            if (!$this->permisosMod['r']) {
                die(json_encode(getResponse('Acceso restringido'), JSON_UNESCAPED_UNICODE));
            }

            /*-------------------------------------------
            [ Se reciben Datos del POST, y se limpian los datos recibidos ]*/
            $ccvepaciente = strClean($_POST['ccvepaciente']);

            /*-------------------------------------------
            [ Valida Datos de Form ]*/
            if ($ccvepaciente == '') {
                die(json_encode(getResponse('Debe seleccionar un paciente'), JSON_UNESCAPED_UNICODE));
            }

            /*-------------------------------------------
            [ Variables locales. ]*/
            $arrResponse = array();
            $html_response = '';

            /*-------------------------------------------
            [ Asignar varibales de sesión ]*/
            $empresa_id = $this->session->get('empresa_id');
            $sucursal_id = $this->session->get('sucursal_id');
            $rol_id = $this->session->get('rol_id');
            $ccveusuario = $this->session->get('ccveusuario');

            /*-------------------------------------------
            [ Obtener Datos ]*/
            $class_model = new PacientesModel;
            $arrData = $class_model->selectPacienteBusqueda($ccvepaciente);

            $sexo_icon = '';
            $sexo = $arrData['sexo'];
            if ($sexo == 'MASCULINO') {
                $sexo_icon = '<i class="fa-solid fa-mars fa-fw fa-lg text-primary"></i>';
            } else {
                $sexo_icon = '<i class="fa-solid fa-venus fa-fw fa-lg text-primary"></i>';
            }
            $html_response = '<div class="card-body border shadow">
                                        <div class="row">
                                            <div class="col-lg-2-5 col-xl-1-5 pt-3 pb-3">
                                                <i class="card-big-info-icon fa-regular fa-bed-pulse"></i>
                                                <h2 class="card-big-info-title"></h2>
                                                <p class="card-big-info-desc m-0"> ' . $sexo_icon  . ' ' . $arrData['Paciente'] . '.</p>
                                            </div>
                                            <div class="col-lg-3-5 col-xl-4-5 pt-3">

                                                <ul class="list list-unstyled mb-0">
                                                    <li class="activity-item mb-1">
                                                        <span class="activity-time text-info text-shadow">Paciente:</span> <i class="fas fa-chevron-right text-color-primary"></i>
                                                        <span class="activity-description">
                                                            <p class="m-0 text-color-dark"><strong>' . $arrData['Paciente'] . '</strong></p>
                                                        </span>
                                                    </li>
                                                    <li class="activity-item mb-1">
                                                        <span class="activity-time text-info text-shadow">Num. Exp:</span> <i class="fas fa-chevron-right text-color-primary"></i>
                                                        <span class="activity-description">
                                                            <p class="m-0 text-color-dark"><strong>' . $arrData['iNumExpediente'] . '</strong></p>
                                                        </span>
                                                    </li>
                                                    <li class="activity-item mb-1">
                                                        <span class="activity-time text-info text-shadow">Fecha de Nacimiento:</span> <i class="fas fa-chevron-right text-color-primary"></i>
                                                        <span class="activity-description">
                                                            <p class="m-0 text-color-dark"><strong>' . formatDate($arrData['fecha_nacimiento']) . '</strong></p>
                                                        </span>
                                                    </li>
                                                     <li class="activity-item mb-1">
                                                        <span class="activity-time text-info text-shadow">Edad Actual:</span> <i class="fas fa-chevron-right text-color-primary"></i>
                                                        <span class="activity-description">
                                                            <p class="m-0 text-color-dark"><strong>' . $arrData['edad_actual'] . '</strong></p>
                                                        </span>
                                                    </li>
                                                    <li class="activity-item mb-1">
                                                        <span class="activity-time text-info text-shadow">Medico Ingresa:</span> <i class="fas fa-chevron-right text-color-primary"></i>
                                                        <span class="activity-description">
                                                            <p class="m-0 text-color-dark"><strong></strong></p>
                                                        </span>
                                                    </li>
                                                    <li class="activity-item mb-1">
                                                        <span class="activity-time text-info text-shadow">Hora de Ingreso:</span> <i class="fas fa-chevron-right text-color-primary"></i>
                                                        <span class="activity-description">
                                                            <p class="m-0 text-color-dark"><strong></strong></p>
                                                        </span>
                                                    </li>
                                                    <li class="activity-item mb-1">
                                                        <span class="activity-time text-info text-shadow">Tiempo Ingresado:</span> <i class="fas fa-chevron-right text-color-primary"></i>
                                                        <span class="activity-description">
                                                            <p class="m-0 text-color-dark"><strong></strong></p>
                                                        </span>
                                                    </li>
                                                </ul>

                                            </div>
                                        </div>
                                    </div>';

            $arrResponse = getResponse('Datos encontrados', 'ok', false);
            $arrResponse['data'] = $arrData;
            $arrResponse['html'] = $html_response;
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna respuesta string html ]*/
        die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
    }

    /**
     * Obtiene los datos del grafico de Ventas por Periodo MNensual
     * 
     * @response $arrResponse, donde:
     * * respuesta (string). Valores 'ok'/'error'. 'ok' en caso de que la respuesta sea existosa repsonde '', caso contrario = 'error'.
     * * mostrar_mensaje (bool). Valores true/false en caso de que se desee mostrar modal con los resultados de la respuesta.
     * * tiempo (int). Total de segundos que desea que se muestre el mensaje modal de la respuesta.
     * * mensaje (string). Contiene el mensaje que aparecerá en el modal.
     * * data (array). En caso de ser exitoso, el elemento data contiene la información solicitada.
     * 
     * @return string 
     * json_encode($arrResponse, JSON_UNESCAPED_UNICODE).
     * 
     * 
     */
    public function getExpedienteSignos()
    {

        try {

            $arrData = array();

            /*-------------------------------------------
            [ Validación de Permisos ]*/
            $arrPermisos = getPermisosGlobal();
            $this->permisosMod = $arrPermisos[MOD_EXPEDIENTE];
            if (!$this->permisosMod['r']) {
                $arrResponse['data'] = $arrData;
                die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
            }

            /*-------------------------------------------
            [ Variables. ]*/
            $data_animation = "fadeIn";
            $tipo_font = "fa-light";
            $arrFiltro = array();

            /*-------------------------------------------
            [ Limpiar y subdividir parametros recibidos. ]*/
            $ccvepaciente = strClean($_POST['ccvepaciente']);

            /*-------------------------------------------
            [ Obtiene array con los datos del cliente ]*/
            $expediente_signos_model = new ExpedientesignosModel;
            $expediente_signos_model->setCcvepaciente($ccvepaciente);
            $expediente_signos_model->setFiltro("WHERE ccvepaciente = '" . $ccvepaciente . "' ");
            $expediente_signos_model->setLimit('20');



            $arrData = $expediente_signos_model->selectRecords($expediente_signos_model);
            if (empty($arrData)) {
                die(json_encode(getResponse('Lo sentimos, Datos no encontrados para el gráfico'), JSON_UNESCAPED_UNICODE));
            } else {
                $arrResponse = getResponse('Datos encontrados', 'ok', false);
                $arrResponse['data'] = $arrData;
            }
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
            die(json_encode(getResponse('Code Error repventas_1001. Error Desconocido para el gráfico'), JSON_UNESCAPED_UNICODE));
        }

        /*-------------------------------------------
        [ Retorna respuesta json_encode ]*/
        die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
    }

    /**
     * Obtiene la lista de registros para llenar la tabla en DataTable.net
     * 
     * @return string $arrData
     * json_encode($arrData, JSON_UNESCAPED_UNICODE)
     * 
     */
    public function getExpedienteMedicamentos()
    {

        try {

            /*-------------------------------------------
            [ Validación de Permisos ]*/
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                $this->session->redirect('inicio');
                return;
            }
            $this->permisosMod = $arrPermisos[MOD_EXPEDIENTE];
            if (!$this->permisosMod['r']) {
                $this->session->redirect('inicio');
                die();
            }

            /*-------------------------------------------
            [ Limpiar y subdividir parametros recibidos. ]*/
            $ccvepaciente = strClean($_POST['ccvepaciente']);

            /*-------------------------------------------
            [ Variables. ]*/
            $arrData = array();
            $data_animation = "fadeIn";

            /*-------------------------------------------
            [ Asignar variables de sesión ]*/
            $empresa_id = $this->session->get('empresa_id');
            $sucursal_id = $this->session->get('sucursal_id');

            /*-------------------------------------------
            [ Instanciar Modelo y asignar variables ]*/
            $expediente_model = new ExpedientesmedicamentosModel;
            $expediente_model->setCcvepaciente($ccvepaciente);
            $expediente_model->setFiltro("WHERE t.ccvepaciente = '" . $ccvepaciente . "' ");
            $expediente_model->setLimit('');
            $arrData = $expediente_model->selectRecords($expediente_model);

            /*-------------------------------------------
            [ Personaliza los datos del array ]*/
            for ($i = 0; $i < count($arrData); $i++) {

                $medicamento = '';
                $medicamento_oculto = '';

                $arrData[$i]['cDosisAplicada'] = str_replace("…", "-", $arrData[$i]['cDosisAplicada']);
                $longitud = strlen($arrData[$i]['cDosisAplicada']);

                if ($longitud < 200) {
                    $arrData[$i]['cDosisAplicada']  =  '<div style="white-space: pre-wrap;" class="fs-12">' . $arrData[$i]['cDosisAplicada'] . '</div>';
                } else {
                    $medicamento = mb_strimwidth($arrData[$i]['cDosisAplicada'], 0, 200);
                    $medicamento_oculto = mb_strimwidth($arrData[$i]['cDosisAplicada'], 200, ($longitud - 200));

                    $arrData[$i]['cDosisAplicada']  =  '<div style="white-space: pre-wrap;" class="fs-12"><span class="m-0 p-0">' . trim($medicamento) . '<span class="oculto m-0 p-0" id="' . $arrData[$i]['id'] . '">' . trim($medicamento_oculto) . '</span></span> 
                                                           <button class="btn btn-sm btn-outline-info" onclick="mostrarContenido(this, ' . $arrData[$i]['id'] . ')"><i class="fa-regular fa-arrow-down-to-line fa-fw"></i> Ver más</button></div>';
                }


                $tratamiento = '';
                $tratamiento_oculto = '';
                $longitud_tx = strlen($arrData[$i]['tratamiento']);

                if ($longitud_tx < 100) {
                    $arrData[$i]['tratamiento'] = '<div style="white-space: pre-wrap;" class="fs-12"> ' .
                        'Médico Registró: ' . $arrData[$i]['medico'] . ' <br>' .
                        'Fecha Registró: ' . $arrData[$i]['fecha_tratamiento'] . ' <br> <br> ' .
                        'Detalle de Tratamiento Folio: ' . $arrData[$i]['Id_TratamientoMed'] . '<br>' .
                        'Diagnóstico: ' . '(' . $arrData[$i]['icvediagnostico'] . ') ' . $arrData[$i]['cdscDiagCIE10']  . '<br>' .
                        'Tipo: ' . $arrData[$i]['cTipoDx'] . ') ' . '<br>' .
                        'Indicaciones Médicas: <br>' . $arrData[$i]['tratamiento'] . '</div>';
                } else {

                    $tx = '111';
                    $tratamiento = mb_strimwidth($arrData[$i]['tratamiento'], 0, 100);
                    $tratamiento_oculto = mb_strimwidth($arrData[$i]['tratamiento'], 100, ($longitud_tx - 100));

                    $arrData[$i]['tratamiento'] = '<div style="white-space: pre-wrap;" class="fs-12"> <span class="m-0 p-0">' .
                        'Médico Registró: ' . $arrData[$i]['medico'] . ' <br>  ' .
                        'Fecha Registró: ' . $arrData[$i]['fecha_tratamiento'] . ' <br><br> ' .
                        'Detalle de Tratamiento Folio: ' . $arrData[$i]['Id_TratamientoMed'] . '<br>' .
                        'Diagnóstico: ' . '(' . $arrData[$i]['icvediagnostico'] . ') ' . $arrData[$i]['cdscDiagCIE10']  . '<br>' .
                        'Tipo: ' . $arrData[$i]['cTipoDx'] . ')  <br> ' .
                        'Indicaciones Médicas:  <br>' . $tratamiento . '<span class="oculto m-0 p-0" id="' . $arrData[$i]['id'] . $tx . '">' . $tratamiento_oculto . '</span></span>
                        <button class="btn btn-sm btn-outline-info" onclick="mostrarContenidoIndicaiones(this, ' . $arrData[$i]['id'] . $tx . ')"><i class="fa-regular fa-arrow-down-to-line fa-fw"></i> Ver más</button>
                        </div>';
                }
            }
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna respuesta json_encode ]*/
        die(json_encode($arrData, JSON_UNESCAPED_UNICODE));
    }

    /**
     * Obtiene la lista de registros para llenar la tabla en DataTable.net
     * 
     * @return string $arrData
     * json_encode($arrData, JSON_UNESCAPED_UNICODE)
     * 
     */
    public function getExpedienteMedicamentosNew()
    {

        try {

            $arrData = array();

            /*-------------------------------------------
            [ Validación de Permisos ]*/
            $arrPermisos = getPermisosGlobal();
            $this->permisosMod = $arrPermisos[MOD_EXPEDIENTE];
            if (!$this->permisosMod['r']) {
                $arrResponse['data'] = $arrData;
                die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
            }

            /*-------------------------------------------
            [ Variables. ]*/
            $data_animation = "fadeIn";
            $tipo_font = "fa-light";
            $arrFiltro = array();

            /*-------------------------------------------
            [ Limpiar y subdividir parametros recibidos. ]*/
            $ccvepaciente = strClean($_POST['ccvepaciente']);

            $filtro = (isset($_POST['filtro'])) ? strClean($_POST['filtro']) : false;
            $fecha_ini = (isset($_POST['fecha_ini'])) ? strClean($_POST['fecha_ini']) : '';
            $fecha_fin = (isset($_POST['fecha_fin'])) ? strClean($_POST['fecha_fin']) : '';
            $hora_ini = (isset($_POST['hora_ini'])) ? strClean($_POST['hora_ini']) : '';
            $hora_fin = (isset($_POST['hora_fin'])) ? strClean($_POST['hora_fin']) : '';
            $medicamento = (isset($_POST['medicamento'])) ? strClean($_POST['medicamento']) : '';
            $setfiltro_periodo = (isset($_POST['setfiltro_periodo'])) ? strClean($_POST['setfiltro_periodo']) : '';

            /*-------------------------------------------
            [ Instanciar Modelo y asignar variables ]*/
            $expediente_model = new ExpedientesmedicamentosModel;
            $expediente_model->setCcvepaciente($ccvepaciente);


            if (!$filtro) {
                $sql_filtro = "";
                $sql_filtro .= "WHERE ";
                $sql_filtro .= "tb_enf_admonmed.icvedosis = 0 and ";
                $sql_filtro .= "tb_enf_admonmed.ccvepaciente = '" . $ccvepaciente . "' ";
            } else {
                $sql_filtro = "";
                $sql_filtro .= "WHERE ";
                $sql_filtro .= "tb_enf_admonmed.icvedosis = 0 and ";
                $sql_filtro .= "tb_enf_admonmed.ccvepaciente = '" . $ccvepaciente . "' ";
                if ($setfiltro_periodo == 'true') {
                    $sql_filtro .= "and tb_enf_admonmed.fchHoraMinistra BETWEEN '" . $fecha_ini . " " . $hora_ini . "' and '" . $fecha_fin . " " . $hora_fin .  "' ";
                }
                if ($medicamento != '') {
                    $sql_filtro .= "and tb_enf_admonmed.cMinistraMedicamento LIKE '%" . $medicamento . "%' ";
                }
            }

            $expediente_model->setFiltro($sql_filtro);
            $expediente_model->setLimit('200');
            $arrData = $expediente_model->selectRecords($expediente_model);

            if (empty($arrData)) {
                die(json_encode(getResponse('Lo sentimos, Datos no encontrados.'), JSON_UNESCAPED_UNICODE));
            } else {
                $arrResponse = getResponse('Datos encontrados', 'ok', false);
                $arrResponse['data'] = $arrData;
            }
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
            die(json_encode(getResponse('Code Error repventas_1001. Error Desconocido para el gráfico'), JSON_UNESCAPED_UNICODE));
        }

        /*-------------------------------------------
        [ Retorna respuesta json_encode ]*/
        die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
    }

    /**
     * Obtiene la lista de registros para llenar la tabla en DataTable.net
     * 
     * @return string $arrData
     * json_encode($arrData, JSON_UNESCAPED_UNICODE)
     * 
     */
    public function getExpedienteNotas()
    {

        try {

            /*-------------------------------------------
            [ Validación de Permisos ]*/
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                $this->session->redirect('inicio');
                return;
            }
            $this->permisosMod = $arrPermisos[MOD_EXPEDIENTE];
            if (!$this->permisosMod['r']) {
                $this->session->redirect('inicio');
                die();
            }

            /*-------------------------------------------
            [ Limpiar y subdividir parametros recibidos. ]*/
            $ccvepaciente = strClean($_POST['ccvepaciente']);

            /*-------------------------------------------
            [ Variables. ]*/
            $arrData = array();
            $data_animation = "fadeIn";

            /*-------------------------------------------
            [ Asignar variables de sesión ]*/
            $empresa_id = $this->session->get('empresa_id');
            $sucursal_id = $this->session->get('sucursal_id');
            $rol_id = $this->session->get('rol_id');
            $ccveusuario = $this->session->get('ccveusuario');

            /*-------------------------------------------
            [ Instanciar Modelo y asignar variables ]*/
            $expediente_model = new ExpedientenotasModel;
            $expediente_model->setCcvepaciente($ccvepaciente);


            if ($rol_id == 2) {

                $paciente_model = new PacientesModel;
                $paciente_model->setCcvepaciente($ccvepaciente);
                $ingresado = $paciente_model->validaPacienteIngresado($paciente_model);
                if ($ingresado) {
                    $expediente_model->setFiltro("WHERE t.ccvepaciente = '" . $ccvepaciente . "' ");
                    $expediente_model->setLimit('');
                    $arrData = $expediente_model->selectRecords($expediente_model);
                } else {
                    $expediente_model->setFiltro("WHERE t.ccvepaciente = '" . $ccvepaciente . "' and t.ccvemedico = '" . $ccveusuario . "'");
                    $expediente_model->setLimit('');
                    $arrData = $expediente_model->selectRecords($expediente_model);
                }
            } else {

                $expediente_model->setFiltro("WHERE t.ccvepaciente = '" . $ccvepaciente . "' ");
                $expediente_model->setLimit('');
                $arrData = $expediente_model->selectRecords($expediente_model);
            }

            /*-------------------------------------------
            [ Personaliza los datos del array ]*/
            for ($i = 0; $i < count($arrData); $i++) {

                // { "data": "fchreg" },
                // { "data": "cexplogeneral" },
                // { "data": "diagnostico" },
                // { "data": "usuario_registro" }
                $arrData[$i]['diagnostico'] = 'Diagnóstico: ' . '(' . $arrData[$i]['icvediagnostico'] . ') ' . $arrData[$i]['cdscDiagCIE10']  . '<br>
                                               Tipo: ' . $arrData[$i]['cTipoDx'] . '<br> 
                                               Diagnóstico ampliado: ' . $arrData[$i]['cDxAmpliado'] . '';

                $notas = '';
                $notas_oculto = '';
                $arrData[$i]['cexplogeneral'] = str_replace("…", "-", $arrData[$i]['cexplogeneral']);

                $nota_lng = $arrData[$i]['cexplogeneral'] . '<br> Pronóstico: ' . $arrData[$i]['cpronostico'];
                $longitud = strlen($nota_lng);
                $nx = '112';

                if ($longitud < 200) {
                    $arrData[$i]['cexplogeneral']  =  '<div style="white-space: pre-wrap;" class="fs-12">' . $arrData[$i]['cexplogeneral'] . '<br> Pronóstico: ' . $arrData[$i]['cpronostico'] . '</div>';
                } else {

                    $notas_base = $arrData[$i]['cexplogeneral'] . '<br> Pronóstico: ' . $arrData[$i]['cpronostico'];
                    $notas = mb_strimwidth($notas_base, 0, 200);
                    $notas_oculto = mb_strimwidth($notas_base, 200, ($longitud - 200));

                    $arrData[$i]['cexplogeneral']  =  '<div style="white-space: pre-wrap;" class="fs-12"><span class="m-0 p-0">' . trim($notas) . '<span class="oculto m-0 p-0" id="' . $arrData[$i]['id'] . $nx . '">' . trim($notas_oculto) . '</span></span> 
                                                           <button class="btn btn-sm btn-outline-info" onclick="mostrarContenidoNotas(this, ' . $arrData[$i]['id'] . $nx . ')"><i class="fa-regular fa-arrow-down-to-line fa-fw"></i> Ver más</button></div>';
                }
            }
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna respuesta json_encode ]*/
        die(json_encode($arrData, JSON_UNESCAPED_UNICODE));
    }

    /**
     * Obtiene la lista de registros para llenar la tabla en DataTable.net
     * 
     * @return string $arrData
     * json_encode($arrData, JSON_UNESCAPED_UNICODE)
     * 
     */
    public function getExpedienteIndicaciones()
    {

        try {

            /*-------------------------------------------
            [ Validación de Permisos ]*/
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                $this->session->redirect('inicio');
                return;
            }
            $this->permisosMod = $arrPermisos[MOD_EXPEDIENTE];
            if (!$this->permisosMod['r']) {
                $this->session->redirect('inicio');
                die();
            }

            /*-------------------------------------------
            [ Limpiar y subdividir parametros recibidos. ]*/
            $ccvepaciente = strClean($_POST['ccvepaciente']);

            /*-------------------------------------------
            [ Variables. ]*/
            $arrData = array();
            $data_animation = "fadeIn";

            /*-------------------------------------------
            [ Asignar variables de sesión ]*/
            $empresa_id = $this->session->get('empresa_id');
            $sucursal_id = $this->session->get('sucursal_id');
            $rol_id = $this->session->get('rol_id');
            $ccveusuario = $this->session->get('ccveusuario');

            /*-------------------------------------------
            [ Instanciar Modelo y asignar variables ]*/
            $expediente_model = new ExpedienteindicacionesModel;
            $expediente_model->setCcvepaciente($ccvepaciente);

            $paciente_model = new PacientesModel;
            $paciente_model->setCcvepaciente($ccvepaciente);

            if ($rol_id == 2) {

                $paciente_model = new PacientesModel;
                $paciente_model->setCcvepaciente($ccvepaciente);
                $ingresado = $paciente_model->validaPacienteIngresado($paciente_model);
                if ($ingresado) {
                    $expediente_model->setFiltro("WHERE t.ccvepaciente = '" . $ccvepaciente . "' ");
                    $expediente_model->setLimit('');
                    $arrData = $expediente_model->selectRecords($expediente_model);
                } else {
                    $expediente_model->setFiltro("WHERE t.ccvepaciente = '" . $ccvepaciente . "' and t.ccvemedico = '" . $ccveusuario . "'");
                    $expediente_model->setLimit('');
                    $arrData = $expediente_model->selectRecords($expediente_model);
                }
            } else {

                $expediente_model->setFiltro("WHERE t.ccvepaciente = '" . $ccvepaciente . "' ");
                $expediente_model->setLimit('');
                $arrData = $expediente_model->selectRecords($expediente_model);
            }

            // $ingresado = $paciente_model->validaPacienteIngresado($paciente_model);
            // if ($rol_id == 2) {
            //     if (!$ingresado) {
            //         $expediente_model->setFiltro("WHERE t.ccvepaciente = '" . $ccvepaciente . "' and t.ccvemedico = '" . $ccveusuario . "'");
            //     }
            // } else {
            //     $expediente_model->setFiltro("WHERE t.ccvepaciente = '" . $ccvepaciente . "' ");
            // }
            // $expediente_model->setLimit('');
            // $arrData = $expediente_model->selectRecords($expediente_model);

            /*-------------------------------------------
            [ Personaliza los datos del array ]*/
            for ($i = 0; $i < count($arrData); $i++) {

                // { "data": "fchreg" },
                // { "data": "cTratamiento" },
                // { "data": "diagnostico" },
                // { "data": "usuario_registro" }
                $arrData[$i]['diagnostico'] = 'Diagnóstico: ' . '(' . $arrData[$i]['icvediagnostico'] . ') ' . $arrData[$i]['cdscDiagCIE10']  . '<br>
                                               Tipo: ' . $arrData[$i]['cTipoDx'] . '<br> 
                                               Diagnóstico ampliado: ' . $arrData[$i]['cDxAmpliado'] . '';

                $tratamiento_tx = '';
                $tratamiento_oculto_tx = '';
                $arrData[$i]['cTratamiento'] = str_replace("…", "-", $arrData[$i]['cTratamiento']);
                $longitud = strlen($arrData[$i]['cTratamiento']);
                $ttx = '114';

                if ($longitud < 200) {
                    $arrData[$i]['cTratamiento']  =  '<div style="white-space: pre-wrap;" class="fs-12">' . $arrData[$i]['cTratamiento'] . '</div>';
                } else {
                    $tratamiento_tx = mb_strimwidth(($arrData[$i]['cTratamiento']), 0, 200);
                    $tratamiento_oculto_tx = mb_strimwidth(($arrData[$i]['cTratamiento']), 200, ($longitud - 200));

                    $arrData[$i]['cTratamiento']  =  '<div style="white-space: pre-wrap;" class="fs-12"><span class="m-0 p-0">' . trim($tratamiento_tx) . '<span class="oculto m-0 p-0" id="' . $arrData[$i]['Id'] . $ttx . '">' . trim($tratamiento_oculto_tx) . '</span></span> 
                                                           <button class="btn btn-sm btn-outline-info" onclick="mostrarContenidoIndicaiones2(this, ' . $arrData[$i]['Id'] . $ttx . ')"><i class="fa-regular fa-arrow-down-to-line fa-fw"></i> Ver más</button></div>';
                }
            }
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna respuesta json_encode ]*/
        die(json_encode($arrData, JSON_UNESCAPED_UNICODE));
    }

    /**
     * Obtiene la lista de registros para llenar la tabla en DataTable.net
     * 
     * @return string $arrData
     * json_encode($arrData, JSON_UNESCAPED_UNICODE)
     * 
     */
    public function getExpedienteHistoriaClinica()
    {

        try {

            /*-------------------------------------------
            [ Validación de Permisos ]*/
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                $this->session->redirect('inicio');
                return;
            }
            $this->permisosMod = $arrPermisos[MOD_EXPEDIENTE];
            if (!$this->permisosMod['r']) {
                $this->session->redirect('inicio');
                die();
            }

            /*-------------------------------------------
            [ Limpiar y subdividir parametros recibidos. ]*/
            $ccvepaciente = strClean($_POST['ccvepaciente']);

            /*-------------------------------------------
            [ Variables. ]*/
            $arrData = array();
            $data_animation = "fadeIn";

            /*-------------------------------------------
            [ Asignar variables de sesión ]*/
            $empresa_id = $this->session->get('empresa_id');
            $sucursal_id = $this->session->get('sucursal_id');
            $rol_id = $this->session->get('rol_id');
            $ccveusuario = $this->session->get('ccveusuario');

            /*-------------------------------------------
            [ Instanciar Modelo y asignar variables ]*/
            $expediente_model = new ExpedientehistoriaclinicaModel;
            $expediente_model->setCcvepaciente($ccvepaciente);

            $paciente_model = new PacientesModel;
            $paciente_model->setCcvepaciente($ccvepaciente);

            if ($rol_id == 2) {

                $paciente_model = new PacientesModel;
                $paciente_model->setCcvepaciente($ccvepaciente);
                $ingresado = $paciente_model->validaPacienteIngresado($paciente_model);
                if ($ingresado) {
                    $expediente_model->setFiltro("WHERE t.ccvepaciente = '" . $ccvepaciente . "' ");
                    $expediente_model->setLimit('');
                    $arrData = $expediente_model->selectRecords($expediente_model);
                } else {
                    $expediente_model->setFiltro("WHERE t.ccvepaciente = '" . $ccvepaciente . "' and t.ccvemedico = '" . $ccveusuario . "'");
                    $expediente_model->setLimit('');
                    $arrData = $expediente_model->selectRecords($expediente_model);
                }
            } else {

                $expediente_model->setFiltro("WHERE t.ccvepaciente = '" . $ccvepaciente . "' ");
                $expediente_model->setLimit('');
                $arrData = $expediente_model->selectRecords($expediente_model);
            }

            /*-------------------------------------------
            [ Personaliza los datos del array ]*/
            for ($i = 0; $i < count($arrData); $i++) {

                $HistoriaClinica = '<strong>ANTECEDENTES HEREDOFAMILIARES:</strong> <br>' . $arrData[$i]['cdscneofam'] . '<br>' . '<br>' .
                    '<strong>PERSONALES NO PATOLÓGICOS:</strong> <br>' . $arrData[$i]['cpernopat'] . '<br>' . '<br>' .
                    '<strong>ANTECEDENTES PERSONALES PATOLÓGICOS:</strong> <br>' . $arrData[$i]['cperpat'] . '<br>' . '<br>' .
                    '<strong>ANTECEDENTES NEONATALES:</strong> <br>' . $arrData[$i]['cNeonatales'] . '<br>' . '<br>' .
                    '<strong>ANTECEDENTES GINECO-OBSTETRICOS:</strong> <br>' . $arrData[$i]['cGinecoObstetricos'] . '<br>' . '<br>' .
                    '<strong>PADECIMIENTO ACTUAL:</strong> <br>' . $arrData[$i]['cpadecimiento'] . '<br>' . '<br>' .
                    '<strong>INTERROGATORIO POR APARATOS Y SISTEMAS:</strong> <br>' .
                    '<strong>* Aparato Digestivo:</strong> ' . $arrData[$i]['cdigestivo'] . '<br>' .
                    '<strong>* Aparato Respiratorio:</strong> ' . $arrData[$i]['crespiratorio'] . '<br>' .
                    '<strong>* Sistema Cardiovascular:</strong> ' . $arrData[$i]['ccardiovascular'] . '<br>' .
                    '<strong>* Sistema Nervioso:</strong> ' . $arrData[$i]['cnervioso'] . '<br>' .
                    '<strong>* Sistema Ganglionar:</strong> ' . $arrData[$i]['cganglio'] . '<br>' .
                    '<strong>* Sistema Músculo-esquelético:</strong> ' . $arrData[$i]['cmusesqart'] . '<br>' .
                    '<strong>* Aparato Urinario y Genital:</strong> ' . $arrData[$i]['curinagenital'] . '<br>' .
                    '<strong>* Sistema Endocrino:</strong> ' . $arrData[$i]['cendocrino'] . '<br>' .
                    '<strong>* Piel y Fanéras:</strong> ' . $arrData[$i]['cpielfan'] . '<br>' . '<br>' .
                    '<strong>SIGNOS VITALES:</strong> <br>' .
                    '<strong>* Talla:</strong> ' . $arrData[$i]['iestatura'] . ' mts ' . '<br>' .
                    '<strong>* Peso:</strong> ' . $arrData[$i]['ipeso'] . ' Kgs' . '<br>' .
                    '<strong>* IMC::</strong> ' . $arrData[$i]['iimc'] . '<br>' .
                    '<strong>* Perímetro Cefálico:</strong> ' . $arrData[$i]['iPerimCefalico'] . ' cms' . '<br>' .
                    '<strong>* Cintura:</strong> ' . $arrData[$i]['icintura'] . ' cms' . '<br>' .
                    '<strong>* Perímetro Abdominal:</strong> ' . $arrData[$i]['iPerimetroAbdominal'] . ' cms' . '<br>' .
                    '<strong>* Superficie Corporal:</strong> ' . $arrData[$i]['isuperficie'] . '<br>' .
                    '<strong>* Frecuencia Cardiaca:</strong> ' . $arrData[$i]['cpulso'] . ' latidos/min' . '<br>' .
                    '<strong>* Frecuencia Respiratoria:</strong> ' . $arrData[$i]['cfresp'] . ' resp./min' . '<br>' .
                    '<strong>* Temperatura:</strong> ' . $arrData[$i]['itemperatura'] . ' °C' . '<br>' .
                    '<strong>* Presión Arterial:</strong> ' . $arrData[$i]['ipresion2'] . '/' . $arrData[$i]['ipresion1'] . ' mm Hg' . '<br>' .
                    '<strong>* Presión Arterial Media:</strong> ' . $arrData[$i]['ipresionMedia'] . '<br>' .
                    '<strong>* Coloración:</strong> ' . $arrData[$i]['cColor'] . '<br>' .
                    '<strong>* Llenado capilar:</strong> ' . $arrData[$i]['cCopilan'] . '<br>' . '<br>' .
                    '<strong>EXPLORACIÓN FÍSICA:</strong> <br>' .
                    '<strong>* Cabeza:</strong> ' . $arrData[$i]['cabeza'] . '<br>' .
                    '<strong>* Cuello::</strong> ' . $arrData[$i]['cuello'] . '<br>' .
                    '<strong>* Torax:</strong> ' . $arrData[$i]['torax'] . '<br>' .
                    '<strong>* Abdomen:</strong> ' . $arrData[$i]['abdomen'] . '<br>' .
                    '<strong>* Extremidades:</strong> ' . $arrData[$i]['extremidades'] . '<br>' .
                    '<strong>* Urogenital:</strong> ' . $arrData[$i]['genitales'] . '<br>' .
                    '<strong>* Otro:</strong> ' . $arrData[$i]['cexploracionfisica'] . '<br>' . '<br>' .
                    '<strong>RESULTADOS PREVIOS Y ACTUALES DE LABORATORIO, GABINETE Y OTROS:</strong> <br>' . $arrData[$i]['cResultadoPrevio'] . '<br>' . '<br>' .
                    '<strong>DIAGNÓSTICOS O PROBLEMAS CLÍNICOS:</strong> <br>' .
                    '<strong>* Diagnóstico:</strong> ' . $arrData[$i]['cDxAmpliado'] . '<br>' .
                    '<strong>* Tipo:</strong> ' . $arrData[$i]['boolTipoD'] . '<br>' .
                    '<strong>* Diagnóstico CIE:</strong> (' . $arrData[$i]['icvediagnostico'] . ') ' . $arrData[$i]['cdscDiagCIE10'] . '<br>' . '<br>' .
                    '<strong>PRONÓSTICO:</strong> <br>' . $arrData[$i]['cPronostico'] . '<br>' . '<br>' .
                    '<strong>INDICACIÓN TERAPÉUTICA:</strong> <br>' . $arrData[$i]['cTratamiento'];

                $historaclinica_hx = '';
                $historaclinica_oculto_hx = '';
                $HistoriaClinica = str_replace("…", "-", $HistoriaClinica);
                $longitud = strlen($HistoriaClinica);
                $hc = '120';

                if ($longitud < 420) {
                    $arrData[$i]['HistoriaClinica']  =  '<div style="white-space: pre-wrap;" class="fs-12">' . $HistoriaClinica . '</div>';
                } else {
                    $historaclinica_hx = mb_strimwidth(($HistoriaClinica), 0, 420);
                    $historaclinica_oculto_hx = mb_strimwidth(($HistoriaClinica), 420, ($longitud - 420));

                    $arrData[$i]['HistoriaClinica']  =  '<div style="white-space: pre-wrap;" class="fs-12"><span class="m-0 p-0">' . trim($historaclinica_hx) . '<span class="oculto m-0 p-0" id="' . $arrData[$i]['id'] . $hc . '">' . trim($historaclinica_oculto_hx) . '</span></span> 
                                                           <button class="btn btn-sm btn-outline-info" onclick="mostrarContenidoHistoriaClinica(this, ' . $arrData[$i]['id'] . $hc . ')"><i class="fa-regular fa-arrow-down-to-line fa-fw"></i> Ver más</button></div>';
                }
            }
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna respuesta json_encode ]*/
        die(json_encode($arrData, JSON_UNESCAPED_UNICODE));
    }

    /**
     * Obtiene la lista de registros para llenar la tabla en DataTable.net
     * 
     * @return string $arrData
     * json_encode($arrData, JSON_UNESCAPED_UNICODE)
     * 
     */
    public function getExpedientePacs()
    {

        try {

            /*-------------------------------------------
            [ Validación de Permisos ]*/
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                $this->session->redirect('inicio');
                return;
            }
            $this->permisosMod = $arrPermisos[MOD_EXPEDIENTE];
            if (!$this->permisosMod['r']) {
                $this->session->redirect('inicio');
                die();
            }

            /*-------------------------------------------
            [ Limpiar y subdividir parametros recibidos. ]*/
            $ccvepaciente = strClean($_POST['ccvepaciente']);

            /*-------------------------------------------
            [ Variables. ]*/
            $arrData = array();
            $data_animation = "fadeIn";

            /*-------------------------------------------
            [ Asignar variables de sesión ]*/
            $empresa_id = $this->session->get('empresa_id');
            $sucursal_id = $this->session->get('sucursal_id');

            /*-------------------------------------------
            [ Instanciar Modelo y asignar variables ]*/
            $expediente_model = new ExpedientepacsModel;
            $expediente_model->setCcvepaciente($ccvepaciente);
            $expediente_model->setFiltro("WHERE t.ccvepaciente = '" . $ccvepaciente . "' and t.iCancelada = 1 and tb_estudiosapoyodetalle.cEstatus = 'FINALIZADO' ");
            $expediente_model->setLimit('');
            $arrData = $expediente_model->selectRecords($expediente_model);

            /*-------------------------------------------
            [ Personaliza los datos del array ]*/
            for ($i = 0; $i < count($arrData); $i++) {


                $url = '';
                // <button type="button" class="mb-1 mt-1 me-1 btn btn-xs btn-outline-success panel_lista_registros" data-animation="fadeIn" onclick="fntCargarDetalleCuenta(this)" data-id-cuenta="EC-H-0003543" title="Ver Detalle de Cuenta"><i class="fa-sharp fa-regular fa-file-invoice-dollar fa-fw fa-lg "></i> EC-H-0003543 </button> <i class="fa-regular fa-x-ray"></i>
                $url = '<a class="mb-1 mt-1 me-1 btn btn-xs btn-outline-success panel_lista_registros" data-animation="' . $data_animation . '" href="' . $arrData[$i]['url']  . '" target="_blank"><i class="fa-sharp fa-regular fa-x-ray fa-fw fa-lg "></i> Ver Imagen PACS</a>';

                // { "data": "options" }
                $arrData[$i]['options'] =  $url;
            }
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna respuesta json_encode ]*/
        die(json_encode($arrData, JSON_UNESCAPED_UNICODE));
    }


    /**
     * Obtiene la lista de registros para llenar table normal
     * 
     * @return string $arrData
     * json_encode($arrData, JSON_UNESCAPED_UNICODE)
     * 
     */
    public function getExpedienteBalanceGeneral()
    {

        try {

            /*-------------------------------------------
            [ Validación de Permisos ]*/
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                $this->session->redirect('inicio');
                return;
            }
            $this->permisosMod = $arrPermisos[MOD_EXPEDIENTE];
            if (!$this->permisosMod['r']) {
                $this->session->redirect('inicio');
                die();
            }

            /*-------------------------------------------
            [ Limpiar y subdividir parametros recibidos. ]*/
            $ccvepaciente = strClean($_POST['ccvepaciente']);
            $recepcion_id = strClean($_POST['recepcion_id']);

            $filtro = (isset($_POST['filtro'])) ? strClean($_POST['filtro']) : false;
            $fecha_ini = (isset($_POST['fecha_ini'])) ? strClean($_POST['fecha_ini']) : '';
            $fecha_fin = (isset($_POST['fecha_fin'])) ? strClean($_POST['fecha_fin']) : '';
            $hora_ini = (isset($_POST['hora_ini'])) ? strClean($_POST['hora_ini']) : '';
            $hora_fin = (isset($_POST['hora_fin'])) ? strClean($_POST['hora_fin']) : '';

            /*-------------------------------------------
            [ Variables. ]*/
            $arrResponse = array();
            $data_animation = "fadeIn";

            /*-------------------------------------------
            [ Asignar variables de sesión ]*/
            $empresa_id = $this->session->get('empresa_id');
            $sucursal_id = $this->session->get('sucursal_id');

            /*-------------------------------------------
            [ Instanciar Modelo y asignar variables ]*/
            $expediente_model = new ExpedientesbalancegeneralModel;
            $expediente_model->setCcvepaciente($ccvepaciente);
            $expediente_model->setRecepcionId($recepcion_id);

            if (!$filtro) {
                if ($recepcion_id > 0) {
                    $expediente_model->setFiltro("WHERE t.ccvepaciente = '" . $ccvepaciente . "' and t.Id_tb_urg_recepcion = '" . $recepcion_id . "' ");
                } else {
                    $expediente_model->setFiltro("WHERE t.ccvepaciente = '" . $ccvepaciente . "' ");
                }
            } else {
                $expediente_model->setFiltro("WHERE t.ccvepaciente = '" . $ccvepaciente . "' and t.fchHoraRegBalance BETWEEN '" . $fecha_ini . " " . $hora_ini . "' and '" . $fecha_fin . " " . $hora_fin .  "' ");
            }
            $expediente_model->setLimit('');
            $arrData = $expediente_model->selectRecords($expediente_model);

            $html_balance = '';


            /*-------------------------------------------
            [ Personaliza los datos del array ]*/
            for ($i = 0; $i < count($arrData); $i++) {

                $iOral_Ing = $arrData[$i]['iOral_Ing'];
                $iOral_Ing_str = ($iOral_Ing > 0) ? "bg-warning" : "";

                $iSolucionIV_Ing = $arrData[$i]['iSolucionIV_Ing'];
                $iSolucionIV_Ing_str = ($iSolucionIV_Ing > 0) ? "bg-warning" : "";

                $iSangre_Ing = $arrData[$i]['iSangre_Ing'];
                $iSangre_Ing_str = ($iSangre_Ing > 0) ? "bg-warning" : "";

                $iPlasma_Ing = $arrData[$i]['iPlasma_Ing'];
                $iPlasma_Ing_str = ($iPlasma_Ing > 0) ? "bg-warning" : "";

                $iSonda_Ing = $arrData[$i]['iSonda_Ing'];
                $iSonda_Ing_str = ($iSonda_Ing > 0) ? "bg-warning" : "";

                $iReposicion_Ing = $arrData[$i]['iReposicion_Ing'];
                $iReposicion_Ing_str = ($iReposicion_Ing > 0) ? "bg-warning" : "";

                $iNTP_Ing = $arrData[$i]['iNTP_Ing'];
                $iNTP_Ing_str = ($iNTP_Ing > 0) ? "bg-warning" : "";

                $iAminas_Ing = $arrData[$i]['iAminas_Ing'];
                $iAminas_Ing_str = ($iAminas_Ing > 0) ? "bg-warning" : "";

                $iQuimio_Ing = $arrData[$i]['iQuimio_Ing'];
                $iQuimio_Ing_str = ($iQuimio_Ing > 0) ? "bg-warning" : "";

                $iOtros_Ing = $arrData[$i]['iOtros_Ing'];
                $iOtros_Ing_str = ($iOtros_Ing > 0) ? "bg-warning" : "";

                $iOtros_Ing_Descripcion = $arrData[$i]['iOtros_Ing_Descripcion'];
                $iOtros_Ing_Descripcion_str = ($iOtros_Ing_Descripcion != '') ? "bg-warning" : "";

                $iOrina_Egr = $arrData[$i]['iOrina_Egr'];
                $iOrina_Egr_str = ($iOrina_Egr > 0) ? "bg-warning" : "";

                $iEvacuacion_Egr = $arrData[$i]['iEvacuacion_Egr'];
                $iEvacuacion_Egr_str = ($iEvacuacion_Egr > 0) ? "bg-warning" : "";

                $iVomito_Egr = $arrData[$i]['iVomito_Egr'];
                $iVomito_Egr_str = ($iVomito_Egr > 0) ? "bg-warning" : "";

                $iHemorragia_Egr = $arrData[$i]['iHemorragia_Egr'];
                $iHemorragia_Egr_str = ($iHemorragia_Egr > 0) ? "bg-warning" : "";

                $iSuccion_Egr = $arrData[$i]['iSuccion_Egr'];
                $iSuccion_Egr_str = ($iSuccion_Egr > 0) ? "bg-warning" : "";

                $iCanalizacion_Egr = $arrData[$i]['iCanalizacion_Egr'];
                $iCanalizacion_Egr_str = ($iCanalizacion_Egr > 0) ? "bg-warning" : "";

                $iRespSudor_Egr = $arrData[$i]['iRespSudor_Egr'];
                $iRespSudor_Egr_str = ($iRespSudor_Egr > 0) ? "bg-warning" : "";

                $iSondaOrogastrica_Egr = $arrData[$i]['iSondaOrogastrica_Egr'];
                $iSondaOrogastrica_Egr_str = ($iSondaOrogastrica_Egr > 0) ? "bg-warning" : "";

                $iPenRosse_Egr = $arrData[$i]['iPenRosse_Egr'];
                $iPenRosse_Egr_str = ($iPenRosse_Egr > 0) ? "bg-warning" : "";

                $iOtros_Egr = $arrData[$i]['iOtros_Egr'];
                $iOtros_Egr_str = ($iOtros_Egr > 0) ? "bg-warning" : "";

                $iOtros_Egr_Descripcion = $arrData[$i]['iOtros_Egr_Descripcion'];
                $iOtros_Egr_Descripcion_str = ($iOtros_Egr_Descripcion != '') ? "bg-warning" : "";

                $html_balance .= '<tr onclick="resaltarFila(this)">

                                    <td class="border-bottom-0 fw-semibold text-center">' . $arrData[$i]['fchHoraRegBalance'] . '</td>

                                    <td class="border-bottom-0 fw-semibold text-center ' . $iOral_Ing_str  . '">' . $arrData[$i]['iOral_Ing'] . '</td>
                                    <td class="border-bottom-0 fw-semibold text-center ' . $iSolucionIV_Ing_str  . '">' . $arrData[$i]['iSolucionIV_Ing'] . '</td>
                                    <td class="border-bottom-0 fw-semibold text-center ' . $iSangre_Ing_str  . '">' . $arrData[$i]['iSangre_Ing'] . '</td>
                                    <td class="border-bottom-0 fw-semibold text-center ' . $iPlasma_Ing_str  . '">' . $arrData[$i]['iPlasma_Ing'] . '</td>
                                    <td class="border-bottom-0 fw-semibold text-center ' . $iSonda_Ing_str  . '">' . $arrData[$i]['iSonda_Ing'] . '</td>
                                    <td class="border-bottom-0 fw-semibold text-center ' . $iReposicion_Ing_str  . '">' . $arrData[$i]['iReposicion_Ing'] . '</td>
                                    <td class="border-bottom-0 fw-semibold text-center ' . $iNTP_Ing_str  . '">' . $arrData[$i]['iNTP_Ing'] . '</td>
                                    <td class="border-bottom-0 fw-semibold text-center ' . $iAminas_Ing_str  . '">' . $arrData[$i]['iAminas_Ing'] . '</td>
                                    <td class="border-bottom-0 fw-semibold text-center ' . $iQuimio_Ing_str  . '">' . $arrData[$i]['iQuimio_Ing'] . '</td>
                                    <td class="border-bottom-0 fw-semibold text-center ' . $iOtros_Ing_str  . '">' . $arrData[$i]['iOtros_Ing'] . '</td>
                                    <td class="border-bottom-0 fw-semibold text-center ' . $iOtros_Ing_Descripcion_str  . '">' . $arrData[$i]['iOtros_Ing_Descripcion'] . '</td>
                                    <td class="border-bottom-0 fw-semibold text-center ' . $iOrina_Egr_str  . '">' . $arrData[$i]['iOrina_Egr'] . '</td>
                                    <td class="border-bottom-0 fw-semibold text-center ' . $iEvacuacion_Egr_str  . '">' . $arrData[$i]['iEvacuacion_Egr'] . '</td>
                                    <td class="border-bottom-0 fw-semibold text-center ' . $iVomito_Egr_str  . '">' . $arrData[$i]['iVomito_Egr'] . '</td>
                                    <td class="border-bottom-0 fw-semibold text-center ' . $iHemorragia_Egr_str  . '">' . $arrData[$i]['iHemorragia_Egr'] . '</td>
                                    <td class="border-bottom-0 fw-semibold text-center ' . $iSuccion_Egr_str  . '">' . $arrData[$i]['iSuccion_Egr'] . '</td>
                                    <td class="border-bottom-0 fw-semibold text-center ' . $iCanalizacion_Egr_str  . '">' . $arrData[$i]['iCanalizacion_Egr'] . '</td>
                                    <td class="border-bottom-0 fw-semibold text-center ' . $iRespSudor_Egr_str  . '">' . $arrData[$i]['iRespSudor_Egr'] . '</td>
                                    <td class="border-bottom-0 fw-semibold text-center ' . $iSondaOrogastrica_Egr_str  . '">' . $arrData[$i]['iSondaOrogastrica_Egr'] . '</td>
                                    <td class="border-bottom-0 fw-semibold text-center ' . $iPenRosse_Egr_str  . '">' . $arrData[$i]['iPenRosse_Egr'] . '</td>
                                    <td class="border-bottom-0 fw-semibold text-center ' . $iOtros_Egr_str  . '">' . $arrData[$i]['iOtros_Egr'] . '</td>
                                    <td class="border-bottom-0 fw-semibold text-center ' . $iOtros_Egr_Descripcion_str  . '">' . $arrData[$i]['iOtros_Egr_Descripcion'] . '</td>
                                    
                                    <td class="border-bottom-0 fw-semibold text-center">' . $arrData[$i]['usuario_registro'] . '</td>
                                  
                                </tr>';
            }

            $arrResponse = getResponse('Datos encontrados', 'ok');
            $arrResponse['html'] =  $html_balance;
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna respuesta json_encode ]*/
        die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
    }


    /**
     * Obtiene datos del resuem de banalce general
     * 
     * @return string $arrData
     * json_encode($arrData, JSON_UNESCAPED_UNICODE)
     * 
     */
    public function getExpedienteBalanceGeneralTotales()
    {

        try {

            /*-------------------------------------------
            [ Validación de Permisos ]*/
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                $this->session->redirect('inicio');
                return;
            }
            $this->permisosMod = $arrPermisos[MOD_EXPEDIENTE];
            if (!$this->permisosMod['r']) {
                $this->session->redirect('inicio');
                die();
            }

            /*-------------------------------------------
            [ Limpiar y subdividir parametros recibidos. ]*/
            $ccvepaciente = strClean($_POST['ccvepaciente']);
            $recepcion_id = strClean($_POST['recepcion_id']);

            $filtro = (isset($_POST['filtro'])) ? strClean($_POST['filtro']) : false;
            $fecha_ini = (isset($_POST['fecha_ini'])) ? strClean($_POST['fecha_ini']) : '';
            $fecha_fin = (isset($_POST['fecha_fin'])) ? strClean($_POST['fecha_fin']) : '';
            $hora_ini = (isset($_POST['hora_ini'])) ? strClean($_POST['hora_ini']) : '';
            $hora_fin = (isset($_POST['hora_fin'])) ? strClean($_POST['hora_fin']) : '';

            /*-------------------------------------------
            [ Variables. ]*/
            $arrResponse = array();
            $data_animation = "fadeIn";

            /*-------------------------------------------
            [ Asignar variables de sesión ]*/
            $empresa_id = $this->session->get('empresa_id');
            $sucursal_id = $this->session->get('sucursal_id');

            /*-------------------------------------------
            [ Instanciar Modelo y asignar variables ]*/
            $expediente_model = new ExpedientesbalancegeneralModel;
            $expediente_model->setCcvepaciente($ccvepaciente);
            $expediente_model->setRecepcionId($recepcion_id);

            if (!$filtro) {

                if ($recepcion_id > 0) {
                    $expediente_model->setFiltro("WHERE t.ccvepaciente = '" . $ccvepaciente . "' and t.Id_tb_urg_recepcion = '" . $recepcion_id . "' ");
                } else {
                    $expediente_model->setFiltro("WHERE t.ccvepaciente = '" . $ccvepaciente . "' ");
                }
            } else {
                $expediente_model->setFiltro("WHERE t.ccvepaciente = '" . $ccvepaciente . "' and t.fchHoraRegBalance BETWEEN '" . $fecha_ini . " " . $hora_ini . "' and '" . $fecha_fin . " " . $hora_fin .  "' ");
            }

            $expediente_model->setLimit('');
            $arrData = $expediente_model->selectTotalIngresosEgresos($expediente_model);

            /*-------------------------------------------
            [ Personaliza los datos del array ]*/
            $arrResponse = getResponse('Datos encontrados', 'ok');
            $arrResponse['TotalIngresos'] =  mathRound((floatval($arrData['TotalIngresos'])), 2);
            $arrResponse['TotalEgresos'] =  mathRound((floatval($arrData['TotalEgresos'])), 2);

            $TotalIngresos = floatval($arrData['TotalIngresos']);
            $TotalEgresos = floatval($arrData['TotalEgresos']);
            $TotalDiferencia =  $TotalIngresos -  $TotalEgresos;
            $arrResponse['TotalDiferencia'] =  mathRound($TotalDiferencia, 2);
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna respuesta json_encode ]*/
        die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
    }


    /**
     * Obtiene la lista de registros para llenar table normal de resumen
     * 
     * @return string $arrData
     * json_encode($arrData, JSON_UNESCAPED_UNICODE)
     * 
     */
    public function getExpedienteBalanceGeneralResumen()
    {

        try {

            /*-------------------------------------------
            [ Validación de Permisos ]*/
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                $this->session->redirect('inicio');
                return;
            }
            $this->permisosMod = $arrPermisos[MOD_EXPEDIENTE];
            if (!$this->permisosMod['r']) {
                $this->session->redirect('inicio');
                die();
            }

            /*-------------------------------------------
            [ Limpiar y subdividir parametros recibidos. ]*/
            $ccvepaciente = strClean($_POST['ccvepaciente']);
            $recepcion_id = strClean($_POST['recepcion_id']);

            $filtro = (isset($_POST['filtro'])) ? strClean($_POST['filtro']) : false;
            $fecha_ini = (isset($_POST['fecha_ini'])) ? strClean($_POST['fecha_ini']) : '';
            $fecha_fin = (isset($_POST['fecha_fin'])) ? strClean($_POST['fecha_fin']) : '';
            $hora_ini = (isset($_POST['hora_ini'])) ? strClean($_POST['hora_ini']) : '';
            $hora_fin = (isset($_POST['hora_fin'])) ? strClean($_POST['hora_fin']) : '';

            /*-------------------------------------------
            [ Variables. ]*/
            $arrResponse = array();
            $data_animation = "fadeIn";

            /*-------------------------------------------
            [ Asignar variables de sesión ]*/
            $empresa_id = $this->session->get('empresa_id');
            $sucursal_id = $this->session->get('sucursal_id');

            /*-------------------------------------------
            [ Instanciar Modelo y asignar variables ]*/
            $expediente_model = new ExpedientesbalancegeneralModel;
            $expediente_model->setCcvepaciente($ccvepaciente);
            $expediente_model->setRecepcionId($recepcion_id);

            if (!$filtro) {
                if ($recepcion_id > 0) {
                    $expediente_model->setFiltro("WHERE t.ccvepaciente = '" . $ccvepaciente . "' and t.Id_tb_urg_recepcion = '" . $recepcion_id . "' ");
                } else {
                    $expediente_model->setFiltro("WHERE t.ccvepaciente = '" . $ccvepaciente . "' ");
                }
            } else {
                $expediente_model->setFiltro("WHERE t.ccvepaciente = '" . $ccvepaciente . "' and t.fchHoraRegBalance BETWEEN '" . $fecha_ini . " " . $hora_ini . "' and '" . $fecha_fin . " " . $hora_fin .  "' ");
            }

            $expediente_model->setLimit('');
            $arrData = $expediente_model->selectResumenIngresosEgresos($expediente_model);

            $html_balance = '';


            /*-------------------------------------------
            [ Personaliza los datos del array ]*/


            $iOral_Ing = $arrData['iOral_Ing'];
            $iOral_Ing_str = ($iOral_Ing > 0) ? "bg-warning" : "";
            $iOral_Ing_str_label = ($iOral_Ing > 0) ? "fw-bold text-secondary" : "";

            $iSolucionIV_Ing = $arrData['iSolucionIV_Ing'];
            $iSolucionIV_Ing_str = ($iSolucionIV_Ing > 0) ? "bg-warning" : "";
            $iSolucionIV_Ing_str_label = ($iSolucionIV_Ing > 0) ? "fw-bold text-secondary" : "";

            $iSangre_Ing = $arrData['iSangre_Ing'];
            $iSangre_Ing_str = ($iSangre_Ing > 0) ? "bg-warning" : "";
            $iSangre_Ing_str_label = ($iSangre_Ing > 0) ? "fw-bold text-secondary" : "";

            $iPlasma_Ing = $arrData['iPlasma_Ing'];
            $iPlasma_Ing_str = ($iPlasma_Ing > 0) ? "bg-warning" : "";
            $iPlasma_Ing_str_label = ($iPlasma_Ing > 0) ? "fw-bold text-secondary" : "";

            $iSonda_Ing = $arrData['iSonda_Ing'];
            $iSonda_Ing_str = ($iSonda_Ing > 0) ? "bg-warning" : "";
            $iSonda_Ing_str_label = ($iSonda_Ing > 0) ? "fw-bold text-secondary" : "";

            $iReposicion_Ing = $arrData['iReposicion_Ing'];
            $iReposicion_Ing_str = ($iReposicion_Ing > 0) ? "bg-warning" : "";
            $iReposicion_Ing_str_label = ($iReposicion_Ing > 0) ? "fw-bold text-secondary" : "";

            $iNTP_Ing = $arrData['iNTP_Ing'];
            $iNTP_Ing_str = ($iNTP_Ing > 0) ? "bg-warning" : "";
            $iNTP_Ing_str_label = ($iNTP_Ing > 0) ? "fw-bold text-secondary" : "";

            $iAminas_Ing = $arrData['iAminas_Ing'];
            $iAminas_Ing_str = ($iAminas_Ing > 0) ? "bg-warning" : "";
            $iAminas_Ing_str_label = ($iAminas_Ing > 0) ? "fw-bold text-secondary" : "";

            $iQuimio_Ing = $arrData['iQuimio_Ing'];
            $iQuimio_Ing_str = ($iQuimio_Ing > 0) ? "bg-warning" : "";
            $iQuimio_Ing_str_label = ($iQuimio_Ing > 0) ? "fw-bold text-secondary" : "";

            $iOtros_Ing = $arrData['iOtros_Ing'];
            $iOtros_Ing_str = ($iOtros_Ing > 0) ? "bg-warning" : "";
            $iOtros_Ing_str_label = ($iOtros_Ing > 0) ? "fw-bold text-secondary" : "";

            $iOrina_Egr = $arrData['iOrina_Egr'];
            $iOrina_Egr_str = ($iOrina_Egr > 0) ? "bg-warning" : "";
            $iOrina_Egr_str_label = ($iOrina_Egr > 0) ? "fw-bold text-secondary" : "";

            $iEvacuacion_Egr = $arrData['iEvacuacion_Egr'];
            $iEvacuacion_Egr_str = ($iEvacuacion_Egr > 0) ? "bg-warning" : "";
            $iEvacuacion_Egr_str_label = ($iEvacuacion_Egr > 0) ? "fw-bold text-secondary" : "";

            $iVomito_Egr = $arrData['iVomito_Egr'];
            $iVomito_Egr_str = ($iVomito_Egr > 0) ? "bg-warning" : "";
            $iVomito_Egr_str_label = ($iVomito_Egr > 0) ? "fw-bold text-secondary" : "";

            $iHemorragia_Egr = $arrData['iHemorragia_Egr'];
            $iHemorragia_Egr_str = ($iHemorragia_Egr > 0) ? "bg-warning" : "";
            $iHemorragia_Egr_str_label = ($iHemorragia_Egr > 0) ? "fw-bold text-secondary" : "";

            $iSuccion_Egr = $arrData['iSuccion_Egr'];
            $iSuccion_Egr_str = ($iSuccion_Egr > 0) ? "bg-warning" : "";
            $iSuccion_Egr_str_label = ($iSuccion_Egr > 0) ? "fw-bold text-secondary" : "";

            $iCanalizacion_Egr = $arrData['iCanalizacion_Egr'];
            $iCanalizacion_Egr_str = ($iCanalizacion_Egr > 0) ? "bg-warning" : "";
            $iCanalizacion_Egr_str_label = ($iCanalizacion_Egr > 0) ? "fw-bold text-secondary" : "";

            $iRespSudor_Egr = $arrData['iRespSudor_Egr'];
            $iRespSudor_Egr_str = ($iRespSudor_Egr > 0) ? "bg-warning" : "";
            $iRespSudor_Egr_str_label = ($iRespSudor_Egr > 0) ? "fw-bold text-secondary" : "";

            $iSondaOrogastrica_Egr = $arrData['iSondaOrogastrica_Egr'];
            $iSondaOrogastrica_Egr_str = ($iSondaOrogastrica_Egr > 0) ? "bg-warning" : "";
            $iSondaOrogastrica_Egr_str_label = ($iSondaOrogastrica_Egr > 0) ? "fw-bold text-secondary" : "";

            $iPenRosse_Egr = $arrData['iPenRosse_Egr'];
            $iPenRosse_Egr_str = ($iPenRosse_Egr > 0) ? "bg-warning" : "";
            $iPenRosse_Egr_str_label = ($iPenRosse_Egr > 0) ? "fw-bold text-secondary" : "";

            $iOtros_Egr = $arrData['iOtros_Egr'];
            $iOtros_Egr_str = ($iOtros_Egr > 0) ? "bg-warning" : "";
            $iOtros_Egr_str_label = ($iOtros_Egr > 0) ? "fw-bold text-secondary" : "";

            $html_balance .= '<tr onclick="resaltarFila(this)">
                                    <td class="' . $iOral_Ing_str_label  . '">Oral: (ml)</td>
                                    <td class="' . $iOral_Ing_str  . '">' . $arrData['iOral_Ing'] . '</td>
                                    <td class="' . $iPlasma_Ing_str_label  . '">Plasma: (ml)</td>
                                    <td class="' . $iPlasma_Ing_str  . '">' . $arrData['iPlasma_Ing'] . '</td>

                                    <td class="' . $iOrina_Egr_str_label  . '">Orina: (ml)</td>
                                    <td class="' . $iOrina_Egr_str  . '"> ' . $arrData['iOrina_Egr'] . '</td>
                                    <td class="' . $iCanalizacion_Egr_str_label  . '">Canalización: (ml)</td>
                                    <td class="' . $iCanalizacion_Egr_str  . '">' . $arrData['iCanalizacion_Egr'] . '</td>

                                </tr>
                                <tr onclick="resaltarFila(this)">
                                    <td class="' . $iSolucionIV_Ing_str_label  . '">Solución I.V.: (ml)</td>
                                    <td class="' . $iSolucionIV_Ing_str  . '">' . $arrData['iSolucionIV_Ing'] . '</td>
                                    <td class="' . $iSonda_Ing_str_label  . '">Sonda: (ml)</td>
                                    <td class="' . $iSonda_Ing_str  . '">' . $arrData['iSonda_Ing'] . '</td>

                                    <td class="' . $iEvacuacion_Egr_str_label  . '">Evacuación: (ml)</td>
                                    <td class="' . $iEvacuacion_Egr_str  . '">' . $arrData['iEvacuacion_Egr'] . '</td>
                                    <td class="' . $iRespSudor_Egr_str_label  . '">Perdidas Insensibles: (ml)</td>
                                    <td class="' . $iRespSudor_Egr_str  . '">' . $arrData['iRespSudor_Egr'] . '</td>

                                </tr>
                                <tr onclick="resaltarFila(this)">
                                    <td class="' . $iSangre_Ing_str_label  . '">Sangre: (ml)</td>
                                    <td class="' . $iSangre_Ing_str  . '">' . $arrData['iSangre_Ing'] . '</td>
                                    <td class="' . $iReposicion_Ing_str_label  . '">Reposición: (ml)</td>
                                    <td class="' . $iReposicion_Ing_str  . '">' . $arrData['iReposicion_Ing'] . '</td>

                                    <td class="' . $iVomito_Egr_str_label  . '">Vomito: (ml)</td>
                                    <td class="' . $iVomito_Egr_str  . '">' . $arrData['iVomito_Egr'] . '</td>
                                    <td class="' . $iSondaOrogastrica_Egr_str_label  . '">Sonda orogastrica: (ml)</td>
                                    <td class="' . $iSondaOrogastrica_Egr_str  . '">' . $arrData['iSondaOrogastrica_Egr'] . '</td>

                                </tr>
                                <tr onclick="resaltarFila(this)">
                                    <td class="' . $iNTP_Ing_str_label  . '">NTP: (ml)</td>
                                    <td class="' . $iNTP_Ing_str  . '">' . $arrData['iNTP_Ing'] . '</td>
                                    <td class="' . $iOtros_Ing_str_label  . '">Otros: (ml)</td>
                                    <td class="' . $iOtros_Ing_str  . '">' . $arrData['iOtros_Ing'] . '</td>

                                    <td class="' . $iHemorragia_Egr_str_label  . '">Hemorragia: (ml)</td>
                                    <td class="' . $iHemorragia_Egr_str  . '">' . $arrData['iHemorragia_Egr'] . '</td>
                                    <td class="' . $iPenRosse_Egr_str_label  . '">Pen Rosse: (ml)</td>
                                    <td class="' . $iPenRosse_Egr_str  . '">' . $arrData['iPenRosse_Egr'] . '</td>
                                </tr>
                                <tr onclick="resaltarFila(this)">
                                    <td class="' . $iAminas_Ing_str_label  . '">Aminas: (ml)</td>
                                    <td class="' . $iAminas_Ing_str  . '">' . $arrData['iAminas_Ing'] . '</td>
                                    <td class="' . $iQuimio_Ing_str_label  . '">Trat. Quimio: (ml)</td>
                                    <td class="' . $iQuimio_Ing_str  . '">' . $arrData['iQuimio_Ing'] . '</td>

                                    <td class="' . $iSuccion_Egr_str_label  . '">Succión: (ml)</td>
                                    <td class="' . $iSuccion_Egr_str  . '">' . $arrData['iSuccion_Egr'] . '</td>
                                    <td class="' . $iOtros_Egr_str_label  . '">Otros: (ml)</td>
                                    <td class="' . $iOtros_Egr_str  . '">' . $arrData['iOtros_Egr'] . '</td>

                                </tr>';


            $arrResponse = getResponse('Datos encontrados', 'ok');
            $arrResponse['html'] =  $html_balance;
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna respuesta json_encode ]*/
        die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
    }
}
