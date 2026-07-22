<?php

// require 'Libraries/phpspreadsheet/vendor/autoload.php';

// use PhpOffice\PhpSpreadsheet\Calculation\Logical\Boolean;
// use PhpOffice\PhpSpreadsheet\IOFactory;



/**
 * Controlador Pacientes 
 */
class Pacientes extends Controllers
{

    private $session;
    private $permisosMod;

    const prefijo_msj_error = "pacientes";

    /**
     * Método Constructor de Controlador Pacientes.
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
     * Obtiene los datos del registro seleccionado por Metodo POST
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
    public function getRecord()
    {

        try {

            // /*-------------------------------------------
            // [ Validación de Permisos ]*/
            // $arrPermisos = getPermisosGlobal();
            // if (empty($arrPermisos)) {
            //     $this->session->redirect('inicio');
            //     return;
            // }
            // $this->permisosMod = $arrPermisos[MOD_PACIENTES];
            // if (!$this->permisosMod['r']) {
            //     $this->session->redirect('inicio');
            //     die();
            // }

            /*-------------------------------------------
            [ Se reciben Datos del POST, y se limpian los datos recibidos ]*/
            $record_id = strClean($_POST['record_id']);

            /*-------------------------------------------
            [ Valida Datos de Form ]*/
            if ($record_id == '') {
                die(json_encode(getResponse('Debe seleccionar un registro'), JSON_UNESCAPED_UNICODE));
            }

            /*-------------------------------------------
            [ Asignar variables de sesión ]*/
            // $empresa_id = $this->session->get('empresa_id');
            // $sucursal_id = $this->session->get('sucursal_id');

            /*-------------------------------------------
            [ Dessencriptar datos ]*/
            $record_id = intval(openssl_decrypt($record_id, METHODENCRIPT, KEY));
            if ($record_id == 0) {
                die(json_encode(getResponse('Debe seleccionar un registro'), JSON_UNESCAPED_UNICODE));
            }

            /*-------------------------------------------
            [ Instanciar Modelo y asignar datos al modelo. ]*/
            $class_model = new PacientesModel;
            // $class_model->setEmpresaId($empresa_id);
            // $class_model->setSucursalId($sucursal_id);
            $class_model->setId($record_id);

            /*-------------------------------------------
            [ Obtiene array con los datos obtenidos ]*/
            $arrData = $class_model->selectRecord($class_model);
            if (empty($arrData)) {
                die(json_encode(getResponse('Lo sentimos, Datos no encontrados'), JSON_UNESCAPED_UNICODE));
            } else {
                $arrResponse = getResponse('Datos encontrados', 'ok', false);
                $arrResponse['data'] = $arrData;
                $arrResponse['data']['num_expediente'] = $arrData['iNumExpediente'];
                $arrResponse['data']['id'] = openssl_encrypt($record_id, METHODENCRIPT, KEY);
            }
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
            die(json_encode(getResponse('Codigo Error: ' .  self::prefijo_msj_error . '_1001. Error Desconocido'), JSON_UNESCAPED_UNICODE));
        }

        /*-------------------------------------------
        [ Retorna respuesta json_encode ]*/
        die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
    }

    /**
     * Obtiene la lista de registros, para crear el html con los datos del los pacientes correspondientes.
     * 
     * @return string $htmlOptions
     * 
     */
    public function getHtmlPacientesAgenda()
    {

        try {

            /*-------------------------------------------
            [ Validación de Permisos ]*/
            // $arrPermisos = getPermisosGlobal();
            // if (empty($arrPermisos)) {
            //     $this->session->redirect('inicio');
            //     return;
            // }
            // $this->permisosMod = $arrPermisos[MOD_AGENDA];
            // if (!$this->permisosMod['r']) {
            //     $this->session->redirect('inicio');
            //     die();
            // }

            /*-------------------------------------------
            [ Variables locales. ]*/
            $htmlOptions = '';

            /*-------------------------------------------
            [ Se aignan las variables de Sesión ]*/
            // $empresa_id = $this->session->get('empresa_id');
            // $usuario_id = $this->session->get('usuario_id');
            // $sucursal_id = $this->session->get('sucursal_id');
            $rol_id = $this->session->get('rol_id');
            $ccveusuario = $this->session->get('ccveusuario');


            /*-------------------------------------------
            [ Se aignan las variables del POST y se limpian los datos recibidos ]*/
            $filtro = strClean($_POST['filtro']);

            /*-------------------------------------------
            [ Asignar varibales de sesión ]*/
            // $empresa_id = $this->session->get('empresa_id');
            // $sucursal_id = $this->session->get('sucursal_id');

            /*-------------------------------------------
            [ Generar HTML ]*/
            $class_model = new PacientesModel;
            // $class_model->setEmpresaId($empresa_id);
            // $class_model->setSucursalId($sucursal_id);
            $class_model->setFiltro($filtro);

            if ($rol_id == 2) {
                $arrData = $class_model->selectRecordsMedico($class_model,  $ccveusuario, true);
            } else {
                $arrData = $class_model->selectRecords($class_model, true);
            }


            if (count($arrData) > 0) {

                $htmlOptions .= '<div class="table-responsive flex-fill p-2 pt-1 position-absolute buscador-agenda border shadow">
                                        <button type="button" class="p-0 m-0 mb-1 btn btn-xs fs-12 cancelarBusqueda"> <i class="fs-12 fa-sharp fa-solid fa-xmark"></i> Cerrar</button>
                                        <table class="table table-responsive-md table-sm mb-0 table-striped table-hover cursor-pointer">
                                            <tbody>';

                for ($i = 0; $i < count($arrData); $i++) {
                    $htmlOptions .= '<tr class="">
                                        <td class="text-center min-wd-150">
                                            <button type="button" class="btn btn-xs btn-primary seleccionar-paciente" data-id="' . openssl_encrypt($arrData[$i]['icvepaciente'], METHODENCRIPT, KEY) . '"><i class="fa-sharp fa-solid fa-check"></i> Seleccionar</button>
                                        </td>
                                        <td class="min-wd-300 text-start fw-semibold">
                                           ' . $arrData[$i]['cnombre'] . ' ' . $arrData[$i]['cpriapellido'] . ' ' . $arrData[$i]['csegapellido'] . '
                                        </td>
                                        <td class="text-center fw-semibold">' . formatDate($arrData[$i]['fchnac']) . '</td>
                                        <td class="text-center min-wd-150 text-center fw-semibold">' . $arrData[$i]['edad'] . '</td>
                                        <td class="text-center min-wd-100 text-center fw-semibold"> ' . $arrData[$i]['iNumExpediente'] . '</td>
                                    </tr>';
                }

                $htmlOptions .= '        </tbody>
                                    </table>
                                </div>';
            }
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna respuesta string html ]*/
        die($htmlOptions);
    }
}
