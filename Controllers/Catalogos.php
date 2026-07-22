<?php

/**
 * Controlador Catalogos 
 */
class Catalogos extends Controllers
{

    private $session;
    private $permisosMod;

    const prefijo_msj_error = "catalogos";

    /**
     * Método Constructor de Controlador Catalogos.
     * Inicializa Controllers::__construct.
     * Inicializa y valida datos de session.
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Obtiene la lista de registros, para crear el html con los options que llenaran el Select correspondiente.
     * 
     * @return string $htmlOptions
     * 
     */
    public function getSelect_Quirofanos()
    {

        try {

            /*-------------------------------------------
            [ Variables locales. ]*/
            $htmlOptions = '';

            /*-------------------------------------------
            [ Asignar varibales de sesión ]*/


            /*-------------------------------------------
            [ Generar HTML ]*/
            $htmlOptions .= '<option value="" selected="selected" disabled>Seleccione una opcion</option>';
            $class_model = new CatalogosModel;
            $class_model->setTabla('cat_quirofanos');
            $class_model->setCampoOrder('cdscquirofano');
            $class_model->setCampoActivo('iActivo');
            $class_model->setCampoId('icvequirofano');

            $arrData = $class_model->selectRecordsCatalogo($class_model, true);
            if (count($arrData) > 0) {
                for ($i = 0; $i < count($arrData); $i++) {
                    $htmlOptions .= '<option value="' . $arrData[$i]['icvequirofano'] . '">' . $arrData[$i]['cdscquirofano'] . '</option>';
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
     * Obtiene la data para el llenado de resource Id de fullCalendar
     * 
     * @return string $htmlOptions
     * 
     */
    public function getQuirofanos()
    {

        try {

            /*-------------------------------------------
            [ Variables locales. ]*/
            $arrResponse = array();

            /*-------------------------------------------
            [ Obtener Datos ]*/
            $class_model = new CatalogosModel;
            $class_model->setTabla('cat_quirofanos');
            $class_model->setCampoOrder('cdscquirofano');
            $class_model->setCampoActivo('iActivo');
            $class_model->setCampoId('icvequirofano');

            $arrData = $class_model->selectRecordsCatalogo($class_model, true);

            if (empty($arrData)) {
                $arrResponse = getResponse('Datos no encontrados', 'error', false);
                die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
            }

            $arrResponse = getResponse('Datos encontrados', 'ok', false);
            $arrResponse['data'] = $arrData;
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna respuesta string html ]*/
        die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
    }



    /**
     * Obtiene la data para el llenado de resource Id de fullCalendar
     * 
     * @return string $htmlOptions
     * 
     */
    public function getCamas(): array
    {

        try {

            /*-------------------------------------------
            [ Variables locales. ]*/
            $arrResponse = array();

            /*-------------------------------------------
            [ Obtener Datos ]*/
            $class_model = new CatalogosModel;
            $class_model->setQuery('Select icvecama, cdsccama, cdscservicio from cat_camas ' .
                'WHERE iActivo = 1 and icvecama > 1 ' .
                'order by cdscservicio, cdsccama');
            $arrResponse = $class_model->selectRecordsQuery($class_model, true);
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna respuesta string html ]*/
        return $arrResponse;
    }


    /**
     * Obtiene la data para el llenado de resource Id de fullCalendar
     * 
     * @return string $htmlOptions
     * 
     */
    public function getServiciosCamas(): array
    {

        try {

            /*-------------------------------------------
            [ Variables locales. ]*/
            $arrResponse = array();

            /*-------------------------------------------
            [ Obtener Datos ]*/
            $class_model = new CatalogosModel;
            $class_model->setQuery('Select DISTINCT cat_camas.cdscservicio from cat_camas ' .
                'INNER JOIN cat_servicios on (cat_servicios.cdscservicio = cat_camas.cdscservicio) ' .
                'WHERE cat_servicios.iActivo = 1 and cat_camas.iActivo = 1 and icvecama > 1 ' .
                'order by cat_camas.cdscservicio, cat_camas.cdsccama');
            $arrResponse = $class_model->selectRecordsQuery($class_model);
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna respuesta string html ]*/
        return $arrResponse;
    }



    /**
     * Obtiene la lista de registros, para crear el html con los options que llenaran el Select correspondiente.
     * 
     * @return string $htmlOptions
     * 
     */
    public function getSelect_Medicos()
    {

        try {

            /*-------------------------------------------
            [ Variables locales. ]*/
            $htmlOptions = '';

            /*-------------------------------------------
            [ Asignar varibales de sesión ]*/


            /*-------------------------------------------
            [ Generar HTML ]*/
            $htmlOptions .= '<option value="" selected="selected" disabled>Seleccione una opcion</option>';
            $class_model = new CatalogosModel;
            $class_model->setQuery("SELECT ccvemedico, CONCAT_wS(' ', cEmpleo, cNombre, cPriApellido, cSegApellido) AS medico FROM cat_medico " .
                "WHERE cdsctipousuario = 'MEDICO ADSCRITO'");

            $arrData = $class_model->selectRecordsQuery($class_model);
            if (count($arrData) > 0) {
                for ($i = 0; $i < count($arrData); $i++) {
                    $htmlOptions .= '<option value="' . $arrData[$i]['ccvemedico'] . '">' . $arrData[$i]['medico'] . '</option>';
                }
            }
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna respuesta string html ]*/
        die($htmlOptions);
    }
}
