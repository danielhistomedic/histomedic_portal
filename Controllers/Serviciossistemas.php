<?php

/**
 * Controlador Serviciossistemas
 */
class Serviciossistemas extends Controllers
{
    private $session;
    private $permisosMod;

    /**
     * Método Constructor de Controlador Serviciossistemas.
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
            $this->session->redirect('login');
        }
    }

    /**
     * Carga la Vista Principal del Módulo
     */
    public function serviciossistemas()
    {
        try {
            /*-------------------------------------------
            [ Validación de Permisos ]*/
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                $this->session->redirect('inicio');
                return;
            }
            $this->permisosMod = $arrPermisos[MOD_SERVICIOS];

            // Valida si tiene acceso de lectura a la pagina.
            if (!$this->permisosMod['r']) {
                echo "<h4>Lo sentimos, Acceso restringido</h4>";
                die();
            }

            // Asigna los permisos de Módulo y SideBar
            $data['permisos'] = $arrPermisos;
            $data['permisosMod'] = $this->permisosMod;

            // Datos de Usuario en Sesión.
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
            $configuracion_model->setEmpresaId($data['empresa_id']);
            $configuracion = $configuracion_model->selectRecord($configuracion_model);
            $data['configuracion'] = $configuracion;

            // Fecha última actualización
            $fecha_act_data_model = new CatalogosModel;
            $arrFechaActData = $fecha_act_data_model->selectUltimaFechaHoraActualizacionDatos();
            $data['fecha_act_data'] = formatDateTime($arrFechaActData['fchActual'] ?? date('Y-m-d H:i:s'));

            // Id de Menu para el active link y scripts
            $data['menu'] = MOD_SERVICIOS;

            // Header/Textos de página
            $data['page_title'] = 'Firma de Servicios';
            $data['meta_keywords'] = "firma, recibido, servicios, sistemas, soporte";
            $data['meta_description'] = "Módulo de Firma de Recibido de Servicios Realizados";
            $data['meta_author'] = "HistoMedic";

            // Form Principal
            $data['page_form_title'] = "Firma de Recibido de Servicios Realizados";

            // Breadcrumb
            $data['page_breadcrumb'] = "Firma de Servicios";

            // Card Principal
            $data['page_card_title'] = 'Servicios Realizados';
            $data['page_card_description'] = "Visualice los servicios realizados y firme de recibido digitalmente.";

            // JS Principal
            $data['page_functions_js'] = "serviciossistemas.js";

            /*-------------------------------------------
            [ Ejecuta el método para generar la vista en el navegador ]*/
            $this->views->getView($this, "serviciossistemas", $data);
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }
    }

    /**
     * Retorna la lista de registros en formato JSON para el DataTable
     */
    public function getListaRecords()
    {
        try {
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos) || !$arrPermisos[MOD_SERVICIOS]['r']) {
                die(json_encode(getResponse("Acceso denegado"), JSON_UNESCAPED_UNICODE));
            }

            $arrData = $this->model->selectRecords();

            for ($i = 0; $i < count($arrData); $i++) {
                // Estatus con badges HTML
                if ($arrData[$i]['firmado'] == 1) {
                    $arrData[$i]['estatus_firma'] = '<span class="badge bg-success">Firmado</span>';
                } else {
                    $arrData[$i]['estatus_firma'] = '<span class="badge bg-warning">Pendiente</span>';
                }

                // Formatear fechas
                $arrData[$i]['fecha_servicio_format'] = !empty($arrData[$i]['fchregistro']) ? formatDateTime($arrData[$i]['fchregistro']) : '---';
                $arrData[$i]['fchregistro_recibe_format'] = !empty($arrData[$i]['fchregistro_recibe']) ? formatDateTime($arrData[$i]['fchregistro_recibe']) : '---';

                // Opciones de acción
                $btnFirma = '';
                $btnVer = '';

                if ($arrData[$i]['firmado'] == 0) {
                    if ($arrPermisos[MOD_SERVICIOS]['u']) {
                        $btnFirma = '<button class="btn btn-primary btn-sm me-1" title="Firmar Recibido" onclick="openFirmaModal(' . $arrData[$i]['id'] . ')"><i class="fa-solid fa-signature"></i> Firmar</button>';
                    }
                } else {
                    $btnVer = '<button class="btn btn-info btn-sm" title="Ver Firma" onclick="openVerFirmaModal(' . $arrData[$i]['id'] . ')"><i class="fa-light fa-eye"></i> Detalles</button>';
                }

                $arrData[$i]['options'] = '<div class="text-center">' . $btnFirma . $btnVer . '</div>';
            }

            echo json_encode($arrData, JSON_UNESCAPED_UNICODE);
            die();
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
            die(json_encode(getResponse("Error al obtener la lista de servicios"), JSON_UNESCAPED_UNICODE));
        }
    }

    /**
     * Retorna los detalles de un registro específico en formato JSON
     */
    public function getRecord()
    {
        try {
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos) || !$arrPermisos[MOD_SERVICIOS]['r']) {
                die(json_encode(getResponse("Acceso denegado"), JSON_UNESCAPED_UNICODE));
            }

            if ($_POST) {
                $id = intval($_POST['id']);
                if ($id > 0) {
                    $arrData = $this->model->selectRecord($id);
                    if (empty($arrData)) {
                        $arrResponse = getResponse("El servicio no existe o no fue encontrado.");
                    } else {
                        // Formatear fechas
                        $arrData['fecha_servicio_format'] = !empty($arrData['fchregistro']) ? formatDateTime($arrData['fchregistro']) : '---';
                        $arrData['fchregistro_recibe_format'] = !empty($arrData['fchregistro_recibe']) ? formatDateTime($arrData['fchregistro_recibe']) : '---';
                        $arrResponse = getResponse("Datos encontrados", "ok", false);
                        $arrResponse['data'] = $arrData;
                    }
                } else {
                    $arrResponse = getResponse("Identificador inválido.");
                }
                echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
                die();
            }
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
            die(json_encode(getResponse("Error al obtener los detalles del servicio"), JSON_UNESCAPED_UNICODE));
        }
    }

    /**
     * Guarda la firma digitalizada del servicio
     */
    public function setFirma()
    {
        try {
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos) || !$arrPermisos[MOD_SERVICIOS]['u']) {
                die(json_encode(getResponse("Acceso denegado"), JSON_UNESCAPED_UNICODE));
            }

            if ($_POST) {
                $id = intval($_POST['id']);
                $firmaBase64 = $_POST['firma'] ?? '';

                // Obtener el ccvemedico enviado desde el formulario (quien firma de recibido)
                $ccveusuario_recibe = trim($_POST['ccvemedico'] ?? '');
                if (empty($ccveusuario_recibe)) {
                    die(json_encode(getResponse("Debe seleccionar quién firma de recibido."), JSON_UNESCAPED_UNICODE));
                }

                if ($id > 0 && !empty($firmaBase64)) {
                    // Validar si el servicio ya está firmado
                    $checkRecord = $this->model->selectRecord($id);
                    if ($checkRecord['firmado'] == 1) {
                        $arrResponse = getResponse("Este servicio ya ha sido firmado anteriormente.");
                        die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
                    }

                    // Foto del servicio (opcional). Solo se guarda si aún no hay foto registrada.
                    $fotoNombreArchivo = '';
                    $fotoBase64Raw = trim($_POST['foto'] ?? '');

                    if (!empty($fotoBase64Raw)) {
                        // Detectar extensión desde el prefijo del dataURL (data:image/jpeg;base64,... o data:image/png;base64,...)
                        $extension = 'jpg'; // por defecto
                        if (preg_match('/^data:image\/(\w+);base64,/i', $fotoBase64Raw, $matches)) {
                            $extension = strtolower($matches[1]) === 'png' ? 'png' : 'jpg';
                            $fotoBase64Clean = preg_replace('/^data:image\/\w+;base64,/', '', $fotoBase64Raw);
                        } else {
                            $fotoBase64Clean = $fotoBase64Raw;
                        }

                        $fotoNombreArchivo = 'servicio_' . $id . '_' . time() . '.' . $extension;
                        $rutaDestino = __DIR__ . '/../Assets/files/servicios/' . $fotoNombreArchivo;

                        $imagenDecodificada = base64_decode($fotoBase64Clean);
                        if ($imagenDecodificada === false || !$this->comprimirYGuardarImagen($imagenDecodificada, $rutaDestino, $extension)) {
                            $fotoNombreArchivo = ''; // Si falla el guardado o la compresión, continuar sin foto
                        }
                    }

                    $response = $this->model->updateFirma($id, $ccveusuario_recibe, $firmaBase64, $fotoNombreArchivo);
                    if ($response) {
                        $arrResponse = getResponse("La firma se ha guardado correctamente y el servicio ha sido marcado como recibido.", "ok", true);
                        $arrResponse['tiempo'] = 3000;
                    } else {
                        $arrResponse = getResponse("Error al intentar guardar la firma en la base de datos.");
                    }
                } else {
                    $arrResponse = getResponse("Datos incompletos o inválidos.");
                }
                echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
                die();
            }
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
            die(json_encode(getResponse("Error al guardar la firma"), JSON_UNESCAPED_UNICODE));
        }
    }

    /**
     * Retorna las opciones HTML para el select de médicos (cat_medico) sin filtro de tipo
     */
    public function getSelectMedicos()
    {
        try {
            $htmlOptions = '<option value="" selected="selected" disabled>Seleccione quien recibe</option>';
            $class_model = new CatalogosModel;
            $class_model->setQuery(
                "SELECT ccvemedico, CONCAT_WS(' ', cNombre, cPriApellido, cSegApellido) AS nombre
                 FROM cat_medico
                 ORDER BY cPriApellido, cSegApellido, cNombre"
            );
            $arrData = $class_model->selectRecordsQuery($class_model);
            foreach ($arrData as $row) {
                $htmlOptions .= '<option value="' . htmlspecialchars($row['ccvemedico']) . '">' . htmlspecialchars($row['nombre']) . '</option>';
            }
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }
        die($htmlOptions);
    }

    /**
     * Redimensiona y comprime una imagen antes de guardarla.
     *
     * @param string $imagenDecodificada Datos binarios de la imagen.
     * @param string $rutaDestino Ruta completa de destino donde se guardará.
     * @param string $extension Extensión del archivo ('png' o 'jpg').
     * @param int $maxWidth Ancho máximo permitido.
     * @param int $maxHeight Alto máximo permitido.
     * @param int $calidad Calidad de compresión (0-100 para JPG).
     * @return bool True si se guardó con éxito, False de lo contrario.
     */
    private function comprimirYGuardarImagen($imagenDecodificada, $rutaDestino, $extension, $maxWidth = 1024, $maxHeight = 1024, $calidad = 75)
    {
        // Si no está disponible GD, guardar la imagen original directamente
        if (!extension_loaded('gd') || !function_exists('imagecreatefromstring')) {
            return file_put_contents($rutaDestino, $imagenDecodificada) !== false;
        }

        // Crear imagen desde string
        $srcImage = @imagecreatefromstring($imagenDecodificada);
        if ($srcImage === false) {
            return false;
        }

        $width = imagesx($srcImage);
        $height = imagesy($srcImage);

        // Si la imagen supera el ancho o alto máximo, la redimensionamos.
        // Si no, mantenemos sus dimensiones pero la procesamos igualmente para comprimir su peso.
        if ($width > $maxWidth || $height > $maxHeight) {
            $ratio = $width / $height;
            if ($ratio > 1) {
                $newWidth = $maxWidth;
                $newHeight = (int)round($maxWidth / $ratio);
            } else {
                $newHeight = $maxHeight;
                $newWidth = (int)round($maxHeight * $ratio);
            }

            $dstImage = imagecreatetruecolor($newWidth, $newHeight);

            // Preservar la transparencia si es PNG
            if ($extension === 'png') {
                imagealphablending($dstImage, false);
                imagesavealpha($dstImage, true);
                $transparency = imagecolorallocatealpha($dstImage, 255, 255, 255, 127);
                imagefilledrectangle($dstImage, 0, 0, $newWidth, $newHeight, $transparency);
            }

            imagecopyresampled($dstImage, $srcImage, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        } else {
            $dstImage = $srcImage;
        }

        // Guardar la imagen comprimida según su formato
        $success = false;
        if ($extension === 'png') {
            // Calidad de PNG va de 0 (sin compresión) a 9. Convertimos calidad 75 a la escala de PNG (aprox. 6)
            $pngQuality = 6; 
            $success = imagepng($dstImage, $rutaDestino, $pngQuality);
        } else {
            $success = imagejpeg($dstImage, $rutaDestino, $calidad);
        }

        // Liberar memoria
        if ($dstImage !== $srcImage) {
            imagedestroy($dstImage);
        }
        imagedestroy($srcImage);

        return $success;
    }
}
