<?php

/**
 * Controlador Activofijo
 */
class Activofijo extends Controllers
{
    private $session;
    private $permisosMod;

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
     * Carga la vista principal del módulo de Activo Fijo
     */
    public function activofijo()
    {
        try {
            // Auto-registro del módulo si no existe
            $this->model->insertModuleIfNeeded();

            /*-------------------------------------------
            [ Validación de Permisos ]*/
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                $this->session->redirect('inicio');
                return;
            }

            // Fallback de permisos al módulo de servicios
            if (!isset($arrPermisos[MOD_ACTIVO_FIJO]) || !$arrPermisos[MOD_ACTIVO_FIJO]['r']) {
                if (isset($arrPermisos[MOD_SERVICIOS])) {
                    $arrPermisos[MOD_ACTIVO_FIJO] = $arrPermisos[MOD_SERVICIOS];
                }
            }

            $this->permisosMod = $arrPermisos[MOD_ACTIVO_FIJO] ?? ['r' => 0];

            if (!$this->permisosMod['r']) {
                echo "<h4>Lo sentimos, Acceso restringido</h4>";
                die();
            }

            $data['permisos'] = $arrPermisos;
            $data['permisosMod'] = $this->permisosMod;

            // Datos de Sesión
            $data['empresa_id'] = $this->session->get('empresa_id');
            $data['sucursal_id'] = $this->session->get('sucursal_id');
            $data['theme'] = $this->session->get('theme');
            $data['usuario']['nombre_solo'] = $this->session->get('nombre_solo');
            $data['usuario']['paterno'] = $this->session->get('paterno');
            $data['usuario']['email'] = $this->session->get('email');
            $data['usuario']['rol'] = $this->session->get('rol');
            $data['url_logo'] = $this->session->get('url_logo');

            // Configuración general
            $configuracion_model = new ConfiguracionModel;
            $configuracion_model->setEmpresaId($data['empresa_id']);
            $configuracion = $configuracion_model->selectRecord($configuracion_model);
            $data['configuracion'] = $configuracion;

            // Fecha última actualización
            $fecha_act_data_model = new CatalogosModel;
            $arrFechaActData = $fecha_act_data_model->selectUltimaFechaHoraActualizacionDatos();
            $data['fecha_act_data'] = formatDateTime($arrFechaActData['fchActual'] ?? date('Y-m-d H:i:s'));

            // Metas de página
            $data['menu'] = MOD_ACTIVO_FIJO;
            $data['page_title'] = 'Seguimiento de Activos Fijos';
            $data['meta_keywords'] = 'activo, fijo, qr, seguimiento, materiales, existencias';
            $data['meta_description'] = 'Seguimiento y control de activos fijos mediante QR y Clave';
            $data['page_form_title'] = 'Seguimiento de Activo Fijo';
            $data['page_breadcrumb'] = 'Activo Fijo';
            $data['page_functions_js'] = 'activofijo.js';

            $this->views->getView($this, 'activofijo', $data);
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
            echo "Ocurrió un error al cargar la vista.";
        }
    }

    /**
     * Endpoint AJAX para buscar los detalles de un activo fijo por código QR (id) o por clave de material (ccvematerial)
     */
    public function searchAsset()
    {
        try {
            // Validar permisos
            $arrPermisos = getPermisosGlobal();
            if (!isset($arrPermisos[MOD_ACTIVO_FIJO]) || !$arrPermisos[MOD_ACTIVO_FIJO]['r']) {
                if (isset($arrPermisos[MOD_SERVICIOS])) {
                    $arrPermisos[MOD_ACTIVO_FIJO] = $arrPermisos[MOD_SERVICIOS];
                }
            }

            if (empty($arrPermisos) || !($arrPermisos[MOD_ACTIVO_FIJO]['r'] ?? false)) {
                echo json_encode(['status' => false, 'msg' => 'Acceso denegado.'], JSON_UNESCAPED_UNICODE);
                die();
            }

            // Obtener el término de búsqueda
            $searchTerm = trim($_POST['search_query'] ?? '');
            if ($searchTerm === '') {
                echo json_encode(['status' => false, 'msg' => 'Por favor introduzca un código QR o clave de material.'], JSON_UNESCAPED_UNICODE);
                die();
            }

            $ccvematerial = '';
            $selectedId = null;
            $selectedSerie = null;

            // 1. Intentar buscar por ID de existencia (Código QR)
            if (is_numeric($searchTerm)) {
                $existence = $this->model->selectMaterialKeyByQrId((int)$searchTerm);
                if (!empty($existence)) {
                    $ccvematerial = $existence['ccvematerial'];
                    $selectedId = (int)$existence['id'];
                    $selectedSerie = $existence['cNumSerie'];
                }
            }

            // 2. Si no se encontró por ID, intentar buscar directamente por ccvematerial
            if (empty($ccvematerial)) {
                $ccvematerial = $searchTerm;
            }

            // 3. Consultar datos generales del material
            $generalData = $this->model->selectGeneralData($ccvematerial);
            if (empty($generalData)) {
                echo json_encode(['status' => false, 'msg' => 'No se encontró ningún producto con el código QR o clave especificada.'], JSON_UNESCAPED_UNICODE);
                die();
            }

            // 4. Consultar foto
            $photoData = $this->model->selectPhoto($ccvematerial);
            $photoFile = $photoData['documento_ftp'] ?? '';

            // 5. Consultar ubicaciones e instancias
            $locations = $this->model->selectLocations($ccvematerial);

            // 6. Consultar datos de compra
            $purchaseData = $this->model->selectPurchaseData($ccvematerial);

            // 7. Consultar movimientos
            $movements = $this->model->selectMovements($ccvematerial);

            // 8. Consultar servicios de mantenimiento
            $services = $this->model->selectServices($ccvematerial);

            // Armar respuesta exitosa
            echo json_encode([
                'status' => true,
                'data' => [
                    'general' => $generalData,
                    'photo' => $photoFile,
                    'locations' => $locations,
                    'purchases' => $purchaseData,
                    'movements' => $movements,
                    'services' => $services,
                    'selected_id' => $selectedId,
                    'selected_serie' => $selectedSerie
                ]
            ], JSON_UNESCAPED_UNICODE);
            die();

        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
            echo json_encode(['status' => false, 'msg' => 'Ocurrió un error en el servidor.'], JSON_UNESCAPED_UNICODE);
            die();
        }
    }

    /**
     * Endpoint AJAX para subir y reemplazar la foto del producto en tb_almacen_existencias_series2
     */
    public function uploadPhoto()
    {
        try {
            // Validar permisos
            $arrPermisos = getPermisosGlobal();
            if (!isset($arrPermisos[MOD_ACTIVO_FIJO]) || !$arrPermisos[MOD_ACTIVO_FIJO]['r']) {
                if (isset($arrPermisos[MOD_SERVICIOS])) {
                    $arrPermisos[MOD_ACTIVO_FIJO] = $arrPermisos[MOD_SERVICIOS];
                }
            }

            if (empty($arrPermisos) || !($arrPermisos[MOD_ACTIVO_FIJO]['r'] ?? false)) {
                echo json_encode(['status' => false, 'msg' => 'Acceso denegado.'], JSON_UNESCAPED_UNICODE);
                die();
            }

            $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
            if ($id <= 0) {
                echo json_encode(['status' => false, 'msg' => 'ID de activo fijo no válido.'], JSON_UNESCAPED_UNICODE);
                die();
            }

            if (!isset($_FILES['foto']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
                echo json_encode(['status' => false, 'msg' => 'No se recibió ningún archivo de imagen válido.'], JSON_UNESCAPED_UNICODE);
                die();
            }

            $uploadedFile = $_FILES['foto'];
            $fileTmpPath = $uploadedFile['tmp_name'];
            $fileType = mime_content_type($fileTmpPath);

            $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
            if (!in_array($fileType, $allowedTypes)) {
                echo json_encode(['status' => false, 'msg' => 'Formato de imagen no permitido. Use JPG, PNG o WEBP.'], JSON_UNESCAPED_UNICODE);
                die();
            }

            // Definir carpeta de destino
            $uploadDir = 'Assets/files/activofijo/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            // Consultar foto previa para eliminarla si existe
            $existing = $this->model->selectPhotoBySeriesId($id);
            if (!empty($existing['foto'])) {
                $oldFile = $uploadDir . $existing['foto'];
                if (file_exists($oldFile) && is_file($oldFile)) {
                    @unlink($oldFile);
                }
            }

            // Generar nuevo nombre de archivo
            $newFileName = 'foto_series_' . $id . '_' . time() . '.jpg';
            $destPath = $uploadDir . $newFileName;

            // Procesar y comprimir la imagen en el servidor usando GD si está disponible
            $saved = false;
            if (extension_loaded('gd')) {
                $image = null;
                switch ($fileType) {
                    case 'image/jpeg':
                        $image = @imagecreatefromjpeg($fileTmpPath);
                        break;
                    case 'image/png':
                        $image = @imagecreatefrompng($fileTmpPath);
                        break;
                    case 'image/webp':
                        $image = @imagecreatefromwebp($fileTmpPath);
                        break;
                    case 'image/gif':
                        $image = @imagecreatefromgif($fileTmpPath);
                        break;
                }

                if ($image) {
                    $origWidth = imagesx($image);
                    $origHeight = imagesy($image);

                    $maxWidth = 1200;
                    $maxHeight = 1200;

                    if ($origWidth > $maxWidth || $origHeight > $maxHeight) {
                        $ratio = min($maxWidth / $origWidth, $maxHeight / $origHeight);
                        $newWidth = (int)round($origWidth * $ratio);
                        $newHeight = (int)round($origHeight * $ratio);
                    } else {
                        $newWidth = $origWidth;
                        $newHeight = $origHeight;
                    }

                    $resizedImage = imagecreatetruecolor($newWidth, $newHeight);

                    // Preservar transparencia si aplica
                    imagealphablending($resizedImage, false);
                    imagesavealpha($resizedImage, true);
                    $bg = imagecolorallocatealpha($resizedImage, 255, 255, 255, 127);
                    imagefilledrectangle($resizedImage, 0, 0, $newWidth, $newHeight, $bg);

                    imagecopyresampled($resizedImage, $image, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);

                    // Guardar como JPEG con calidad 80% para peso reducido
                    $saved = imagejpeg($resizedImage, $destPath, 80);
                    imagedestroy($image);
                    imagedestroy($resizedImage);
                }
            }

            // Fallback si GD no está disponible o falló la creación
            if (!$saved) {
                $saved = move_uploaded_file($fileTmpPath, $destPath);
            }

            if (!$saved) {
                echo json_encode(['status' => false, 'msg' => 'Error al guardar la imagen en el servidor.'], JSON_UNESCAPED_UNICODE);
                die();
            }

            // Actualizar en base de datos: foto y sinc = 1
            $updated = $this->model->updatePhoto($id, $newFileName);

            if ($updated) {
                echo json_encode([
                    'status' => true,
                    'msg' => 'Foto registrada correctamente.',
                    'foto' => $newFileName
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode(['status' => false, 'msg' => 'No se pudo actualizar el registro en la base de datos.'], JSON_UNESCAPED_UNICODE);
            }
            die();

        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
            echo json_encode(['status' => false, 'msg' => 'Ocurrió un error al procesar la foto.'], JSON_UNESCAPED_UNICODE);
            die();
        }
    }
}
