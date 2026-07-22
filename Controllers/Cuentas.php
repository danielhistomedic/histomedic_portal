<?php

require 'Controllers/Catalogos.php';

/**
 * Controlador Cuentas 
 */
class Cuentas extends Controllers
{

    private $session;
    private $permisosMod;

    const prefijo_msj_error = "cuentas";

    /**
     * Método Constructor de Controlador Cuentas.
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
     * Carga la Vista Cuentas. 
     * Este método llama el metodo getview($controller, $view, $data=""), donde:
     * * $controller = $this, 
     * * $view = Nombre del archivo de la vista, 
     * * $data = Array con los siguentes datos:
     * 1) Datos de encabezado de la pagina html, 
     * 2) Archivo *.js correspondiente a la vista.
     * ** NOTA. El array $data puede ampliarse segun la necesidad de la vista.
     */
    public function Cuentas()
    {

        try {

            /*-------------------------------------------
            [ Validación de Permisos ]*/
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                $this->session->redirect('inicio');
                return;
            }
            $this->permisosMod = $arrPermisos[MOD_CUENTAS];

            /*-------------------------------------------
            [ Obtener datos de Modulo ]*/
            $menus_model = new MenusModel;
            $menu = $menus_model->selectMenu(MOD_CUENTAS);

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
            $data['menu'] = MOD_CUENTAS;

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
     * Obtiene la lista de registros para llenar la tabla en DataTable.net
     * 
     * @return string $arrData
     * json_encode($arrData, JSON_UNESCAPED_UNICODE)
     * 
     */
    public function getListaRecords()
    {

        try {

            /*-------------------------------------------
            [ Validación de Permisos ]*/
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                $this->session->redirect('inicio');
                return;
            }
            $this->permisosMod = $arrPermisos[MOD_CUENTAS];
            if (!$this->permisosMod['r']) {
                $this->session->redirect('inicio');
                die();
            }

            /*-------------------------------------------
            [ Variables. ]*/
            $arrData = array();
            $data_animation = "fadeIn";

            /*-------------------------------------------
            [ Asignar variables de sesión ]*/
            $empresa_id = $this->session->get('empresa_id');
            $sucursal_id = $this->session->get('sucursal_id');
            $rol_id = $this->session->get('rol_id');

            /*-------------------------------------------
            [ Instanciar Modelo y asignar variables ]*/
            $class_model = new CuentasModel;
            $class_model->setRolId($rol_id);
            $arrData = $class_model->selectRecords($class_model);

            /*-------------------------------------------
            [ Personaliza los datos del array ]*/
            for ($i = 0; $i < count($arrData); $i++) {

                // <i class="fa-regular fa-file-invoice-dollar"></i>
                $arrCuentas = $class_model->selectCuentasActivas($arrData[$i]['ccvepaciente']);
                $cuentas = '';
                for ($j = 0; $j < count($arrCuentas); $j++) {
                    $cuentas .= '<button type="button" class="mb-1 mt-1 me-1 btn btn-xs btn-outline-success panel_lista_registros" data-animation="' . $data_animation . '" onclick="fntCargarDetalleCuenta(this)" data-id-cuenta="' . $arrCuentas[$j]['cNumTicketec'] . '" title= "Ver Detalle de Cuenta"><i class="fa-sharp fa-regular fa-file-invoice-dollar fa-fw fa-lg "></i> ' . $arrCuentas[$j]['cNumTicketec'] . ' </button>';
                }

                // $arrData[$i]['fchCita'] = '<span class="text-primary fw-semibold"> ' . $arrData[$i]['fchCita'] .  '  </span>';

                // { "data": "cEstatus" },
                // $estatus = $arrData[$i]['cEstatus'];
                // $arrData[$i]['estatus'] = $estatus;

                // if ($estatus == 'CANCELADA') {
                //     $arrData[$i]['cEstatus'] = '<button type="button" class="shadow mb-1 mt-1 me-1 btn btn-xs btn-danger"><i class="fa-sharp fa-regular fa-circle-check"></i> ' . $estatus . '</button>';
                //     $color = "red";
                // } else if ($estatus == 'PROGRAMADA') {
                //     $arrData[$i]['cEstatus'] = '<button type="button" class="shadow mb-1 mt-1 me-1 btn btn-xs btn-warning"><i class="fa-sharp fa-regular fa-circle-check"></i> ' . $estatus . '</button>';
                //     $color = "";
                // } else if ($estatus == 'REPROGRAMADA') {
                //     $arrData[$i]['cEstatus'] = '<button style="background-color: #a74fdf!important;" type="button" class="shadow mb-1 mt-1 me-1 btn btn-xs btn-success"><i class="fa-sharp fa-regular fa-circle-check"></i> ' . $estatus . '</button>';
                //     $color = "#a74fdf";
                // } else if ($estatus == 'REALIZADA') {
                //     $arrData[$i]['cEstatus'] = '<button type="button" class="shadow mb-1 mt-1 me-1 btn btn-xs btn-success"><i class="fa-sharp fa-regular fa-circle-check"></i> ' . $estatus . '</button>';
                //     $color = "";
                // } else {
                //     $arrData[$i]['cEstatus'] = '<button type="button" class="shadow mb-1 mt-1 me-1 btn btn-xs btn-default"><i class="fa-sharp fa-regular fa-circle-check"></i> ' . $estatus . '</button>';
                //     $color = "";
                // }

                // $arrData[$i]['color'] = $color;

                // { "data": "fchCita" },
                // $arrData[$i]['fchCita'] = formatDateHms($arrData[$i]['fchCita']);

                // { "data": "cdscareaafectada" },
                // { "data": "cTipoIntervencion" },
                // { "data": "Medico_Programado" },
                // { "data": "Id" },
                // $arrData[$i]['Id'] = formatCerosIzquierda($arrData[$i]['Id'], 5);


                $btnView = '';
                // $btnEdit = '';
                // $btnDelete = '';

                // { "data": "options" }
                $arrData[$i]['options'] =  $cuentas;


                // $btnView = '<button type="button" class="mb-1 mt-1 me-1 btn btn-xs btn-outline-info panel_lista_registros" data-animation="' . $data_animation . '" onclick="fntView(this)" data-id-paciente="' . openssl_encrypt($arrData[$i]['ccvepaciente'], METHODENCRIPT, KEY) . '" title= "Ver Cuentas"><i class="fa-sharp fa-regular fa-magnifying-glass "></i> Ver Cuentas </button>';
                // $btnEdit .= '<button type="button" class="mb-1 mt-1 me-1 btn btn-xs btn-outline-secondary panel_crear_editar" data-animation="' . $data_animation . '" onclick="fntEdit(this)" data-id="' . openssl_encrypt($arrData[$i]['Id'], METHODENCRIPT, KEY) . '" title= "Editar Registro"><i class="fa-sharp fa-regular fa-pen-to-square "></i> </button>';
                // $btnDelete = '<button type="button" class="mb-1 mt-1 me-1 btn btn-xs btn-outline-danger" onclick="fntDeleteRecord(this)" data-id="' . openssl_encrypt($arrData[$i]['Id'], METHODENCRIPT, KEY) . '" title= "Suspender Registro"><i class="fa-sharp fa-regular fa-regular fa-trash-can "></i> </button>';

                // $btnView = ($this->permisosMod['r']) ? $btnView : '';
                // $btnEdit = ($this->permisosMod['u']) ? $btnEdit : '';
                // $btnDelete = ($this->permisosMod['d']) ? $btnDelete : '';
                // $arrData[$i]['options'] = '' . $btnView . '';

                // { "data": "Paciente" },
                // { "data": "Expediente" }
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
    public function getDetalleCuenta()
    {

        try {

            /*-------------------------------------------
            [ Validación de Permisos ]*/
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                $this->session->redirect('inicio');
                return;
            }
            $this->permisosMod = $arrPermisos[MOD_CUENTAS];
            if (!$this->permisosMod['r']) {
                $this->session->redirect('inicio');
                die();
            }

            /*-------------------------------------------
            [ Se reciben Datos del POST, y se limpian los datos recibidos ]*/
            $num_cuenta = strclean($_POST['num_cuenta']);


            /*-------------------------------------------
            [ Variables. ]*/
            $arrData = array();
            $data_animation = "fadeIn";

            /*-------------------------------------------
            [ Asignar variables de sesión ]*/
            $empresa_id = $this->session->get('empresa_id');
            $sucursal_id = $this->session->get('sucursal_id');
            $rol_id = $this->session->get('rol_id');

            /*-------------------------------------------
            [ Instanciar Modelo y asignar variables ]*/
            $class_model = new CuentasModel;
            $arrData = $class_model->selectDetalleCuenta($num_cuenta);

            /*-------------------------------------------
            [ Personaliza los datos del array ]*/
            for ($i = 0; $i < count($arrData); $i++) {

                // { "data": "PU" },
                $arrData[$i]['PU'] = formatMoney($arrData[$i]['PU']);

                // { "data": "Importe" },
                $arrData[$i]['Importe'] = formatMoney($arrData[$i]['Importe']);


                // $arrData[$i]['fchCita'] = '<span class="text-primary fw-semibold"> ' . $arrData[$i]['fchCita'] .  '  </span>';

                // { "data": "cEstatus" },
                // $estatus = $arrData[$i]['cEstatus'];
                // $arrData[$i]['estatus'] = $estatus;

                // if ($estatus == 'CANCELADA') {
                //     $arrData[$i]['cEstatus'] = '<button type="button" class="shadow mb-1 mt-1 me-1 btn btn-xs btn-danger"><i class="fa-sharp fa-regular fa-circle-check"></i> ' . $estatus . '</button>';
                //     $color = "red";
                // } else if ($estatus == 'PROGRAMADA') {
                //     $arrData[$i]['cEstatus'] = '<button type="button" class="shadow mb-1 mt-1 me-1 btn btn-xs btn-warning"><i class="fa-sharp fa-regular fa-circle-check"></i> ' . $estatus . '</button>';
                //     $color = "";
                // } else if ($estatus == 'REPROGRAMADA') {
                //     $arrData[$i]['cEstatus'] = '<button style="background-color: #a74fdf!important;" type="button" class="shadow mb-1 mt-1 me-1 btn btn-xs btn-success"><i class="fa-sharp fa-regular fa-circle-check"></i> ' . $estatus . '</button>';
                //     $color = "#a74fdf";
                // } else if ($estatus == 'REALIZADA') {
                //     $arrData[$i]['cEstatus'] = '<button type="button" class="shadow mb-1 mt-1 me-1 btn btn-xs btn-success"><i class="fa-sharp fa-regular fa-circle-check"></i> ' . $estatus . '</button>';
                //     $color = "";
                // } else {
                //     $arrData[$i]['cEstatus'] = '<button type="button" class="shadow mb-1 mt-1 me-1 btn btn-xs btn-default"><i class="fa-sharp fa-regular fa-circle-check"></i> ' . $estatus . '</button>';
                //     $color = "";
                // }

                // $arrData[$i]['color'] = $color;

                // { "data": "fchCita" },
                // $arrData[$i]['fchCita'] = formatDateHms($arrData[$i]['fchCita']);

                // { "data": "cdscareaafectada" },
                // { "data": "cTipoIntervencion" },
                // { "data": "Medico_Programado" },
                // { "data": "Id" },
                // $arrData[$i]['Id'] = formatCerosIzquierda($arrData[$i]['Id'], 5);


                $btnView = '';
                // $btnEdit = '';
                // $btnDelete = '';
                // <i class="fa-regular fa-circle-check"></i>
                // <i class="fa-regular fa-check"></i>
                // { "data": "options" }
                $btnView = '<button type="button" class="mb-1 mt-1 me-1 btn btn-xs btn-outline-success panel_lista_registros" data-animation="' . $data_animation . '" onclick="fntView(this)" data-id="' . openssl_encrypt($arrData[$i]['Id'], METHODENCRIPT, KEY) . '" title= "Ver Registro"><i class="fa-sharp fa-regular fa-check "></i> </button>';
                // $btnEdit .= '<button type="button" class="mb-1 mt-1 me-1 btn btn-xs btn-outline-secondary panel_crear_editar" data-animation="' . $data_animation . '" onclick="fntEdit(this)" data-id="' . openssl_encrypt($arrData[$i]['Id'], METHODENCRIPT, KEY) . '" title= "Editar Registro"><i class="fa-sharp fa-regular fa-pen-to-square "></i> </button>';
                // $btnDelete = '<button type="button" class="mb-1 mt-1 me-1 btn btn-xs btn-outline-danger" onclick="fntDeleteRecord(this)" data-id="' . openssl_encrypt($arrData[$i]['Id'], METHODENCRIPT, KEY) . '" title= "Suspender Registro"><i class="fa-sharp fa-regular fa-regular fa-trash-can "></i> </button>';

                $btnView = ($this->permisosMod['r']) ? $btnView : '';
                // $btnEdit = ($this->permisosMod['u']) ? $btnEdit : '';
                // $btnDelete = ($this->permisosMod['d']) ? $btnDelete : '';
                $arrData[$i]['options'] = '' . $btnView . '';

                // { "data": "Paciente" },
                // { "data": "Expediente" }
            }
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna respuesta json_encode ]*/
        die(json_encode($arrData, JSON_UNESCAPED_UNICODE));
    }

    /**
     * Obtiene el saldo de la cuenta seleccionada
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
    public function getSaldo()
    {

        try {

            /*-------------------------------------------
            [ Se reciben Datos del POST, y se limpian los datos recibidos ]*/
            $num_cuenta = strClean($_POST['num_cuenta']);

            /*-------------------------------------------
            [ Valida Datos de Form ]*/
            if ($num_cuenta == '') {
                die(json_encode(getResponse('Debe seleccionar una cuenta'), JSON_UNESCAPED_UNICODE));
            }

            /*-------------------------------------------
            [ Asignar variables de sesión ]*/
            $empresa_id = $this->session->get('empresa_id');
            $sucursal_id = $this->session->get('sucursal_id');

            /*-------------------------------------------
            [ Instanciar Modelo y asignar datos al modelo. ]*/
            $class_model = new CuentasModel;

            /*-------------------------------------------
            [ Obtiene array con los datos obtenidos ]*/
            $arrData = $class_model->selectSaldo($num_cuenta);
            if (empty($arrData)) {
                die(json_encode(getResponse('Lo sentimos, Datos no encontrados'), JSON_UNESCAPED_UNICODE));
            } else {
                $arrResponse = getResponse('Datos encontrados', 'ok', false);
                $arrResponse['data']['saldo'] = formatMoney($arrData['saldo']);
            }
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
            die(json_encode(getResponse('Codigo Error: ' . self::prefijo_msj_error . '_2001. Error Desconocido'), JSON_UNESCAPED_UNICODE));
        }

        /*-------------------------------------------
        [ Retorna respuesta json_encode ]*/
        die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
    }
}
