<?php

/**
 * Clase ActivofijoModel
 */
class ActivofijoModel extends Mysql
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Obtiene el ccvematerial a partir del ID de existencia (leído de código QR)
     * 
     * @param int $id
     * @return array|null
     */
    public function selectMaterialKeyByQrId(int $id)
    {
        try {
            $sql = "SELECT id, ccvematerial, cNumSerie, foto FROM tb_almacen_existencias_series2 WHERE id = :id";
            $arr_values = ['id' => $id];
            return $this->selectModel($sql, $arr_values);
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
            return null;
        }
    }

    /**
     * Obtiene los datos generales del material
     * 
     * @param string $ccvematerial
     * @return array|null
     */
    public function selectGeneralData(string $ccvematerial)
    {
        try {
            $sql = "SELECT m.ccvematerial, m.cDescripcion, m.icveclave, c.cdscclave
                    FROM tb_materiales m
                    LEFT JOIN cat_claves c ON c.icveclave = m.icveclave
                    WHERE m.ccvematerial = :ccvematerial";
            $arr_values = ['ccvematerial' => $ccvematerial];
            return $this->selectModel($sql, $arr_values);
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
            return null;
        }
    }

    /**
     * Obtiene la foto del producto
     * 
     * @param string $ccvematerial
     * @return array|null
     */
    public function selectPhoto(string $ccvematerial)
    {
        try {
            $sql = "SELECT documento_ftp FROM tb_materiales_ftp WHERE idDocto = :ccvematerial LIMIT 1";
            $arr_values = ['ccvematerial' => $ccvematerial];
            return $this->selectModel($sql, $arr_values);
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
            return null;
        }
    }

    /**
     * Obtiene una serie/existencia por su ID
     * 
     * @param int $id
     * @return array|null
     */
    public function selectPhotoBySeriesId(int $id)
    {
        try {
            $sql = "SELECT id, foto FROM tb_almacen_existencias_series2 WHERE id = :id";
            $arr_values = ['id' => $id];
            return $this->selectModel($sql, $arr_values);
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
            return null;
        }
    }

    /**
     * Actualiza la foto de una serie en tb_almacen_existencias_series2 y marca sinc = 1
     * 
     * @param int $id
     * @param string $fileName
     * @return bool
     */
    public function updatePhoto(int $id, string $fileName): bool
    {
        try {
            $sql = "UPDATE tb_almacen_existencias_series2 SET foto = :foto, sinc = 1 WHERE id = :id";
            $arr_values = [
                'foto' => $fileName,
                'id' => $id
            ];
            return $this->update($sql, $arr_values);
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
            return false;
        }
    }

    /**
     * Obtiene las ubicaciones y series de un material
     * 
     * @param string $ccvematerial
     * @return array
     */
    public function selectLocations(string $ccvematerial): array
    {
        try {
            $sql = "SELECT e.id, e.ccvematerial, e.cNumSerie, e.cdscProveedor, e.modelo, e.servicio_activo_fijo_id, e.departamento_activo_fijo_id, e.foto,
                           s.servicio, s.piso, s.area, d.departamento
                    FROM tb_almacen_existencias_series2 e
                    INNER JOIN tb_materiales m ON m.ccvematerial = e.ccvematerial
                    LEFT JOIN cat_servicios_activo_fijo s ON s.id = e.servicio_activo_fijo_id
                    LEFT JOIN cat_departamentos_activo_fijo d ON d.id = e.departamento_activo_fijo_id
                    WHERE e.ccvematerial = :ccvematerial";
            $arr_values = ['ccvematerial' => $ccvematerial];
            return $this->select($sql, $arr_values);
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
            return [];
        }
    }

    /**
     * Obtiene los movimientos de almacén de un material en el almacén 0023
     * 
     * @param string $ccvematerial
     * @return array
     */
    public function selectMovements(string $ccvematerial): array
    {
        try {
            $sql = "SELECT fchMovimiento, cTipoMovimiento, iCantidad, iExistencia, cdscProcDest, cDescripcion, icvetipomovimiento, cNumRecibo, cNumNotaSalida
                    FROM tb_movimientos_material
                    WHERE ccvematerial = :ccvematerial AND ccvealmacen = '0023'
                    ORDER BY fchMovimiento DESC, icvemovimientomaterial DESC";
            $arr_values = ['ccvematerial' => $ccvematerial];
            return $this->select($sql, $arr_values);
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
            return [];
        }
    }

    /**
     * Obtiene los datos de compra/entrada del material
     * 
     * @param string $ccvematerial
     * @return array
     */
    public function selectPurchaseData(string $ccvematerial): array
    {
        try {
            $sql = "SELECT r.fchRecibo, r.cNumRecibo, r.cNumFactura, rd.numfactura, rd.iCosto, ROUND((IF(rd.cExentoIVa = 'X', rd.iCosto, (rd.iCosto*1.16))), 6) AS iCosto, (rd.iCantidad * IF(rd.cExentoIVa = 'X', rd.iCosto, (rd.iCosto*1.16))) as iImporte, rd.iCantidad
                    FROM tb_recibos_detalle rd
                    INNER JOIN tb_recibos r ON r.cNumRecibo = rd.cNumRecibo
                    WHERE rd.ccvematerial = :ccvematerial 
                      AND r.iContabilizada = 1 
                      AND r.iCancelada = 0
                    ORDER BY r.fchRecibo DESC";
            $arr_values = ['ccvematerial' => $ccvematerial];
            return $this->select($sql, $arr_values);
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
            return [];
        }
    }

    /**
     * Obtiene los servicios de mantenimiento asociados al material
     * 
     * @param string $ccvematerial
     * @return array
     */
    public function selectServices(string $ccvematerial): array
    {
        try {
            $sql = "SELECT s.folio, sd.fchregistro, sd.seguimiento, sd.serie_id
                    FROM tb_servicios_sistemas s
                    INNER JOIN tb_servicios_sistemas_detalle sd ON s.id = sd.servicio_id
                    WHERE sd.ccvematerial = :ccvematerial
                    ORDER BY sd.fchregistro DESC";
            $arr_values = ['ccvematerial' => $ccvematerial];
            return $this->select($sql, $arr_values);
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
            return [];
        }
    }

    /**
     * Inserta el módulo en la base de datos de inquilino si no existe
     * 
     * @return bool
     */
    public function insertModuleIfNeeded(): bool
    {
        try {
            // Verificar si el módulo existe
            $sqlCheck = "SELECT id FROM ssf_modulos WHERE id = 114";
            $exists = $this->selectModel($sqlCheck, []);
            if (!empty($exists)) {
                return true;
            }

            // Insertar módulo
            $sqlInsert = "INSERT INTO ssf_modulos (
                            id, name, descripcion, activo, created_at, usuario_id_created, 
                            orden, icon, url, card_title, breadcrumb, form_title, js, views, icon_form_title
                          ) VALUES (
                            114, 'Area Administrativa - Activo Fijo', 'Módulo para el seguimiento de Activos Fijos', 1, NOW(), 1,
                            315, 'fa-solid fa-barcode', '/activofijo', 'Seguimiento de Activos Fijos', 'Activo Fijo', 'Seguimiento de Activo Fijo', 'activofijo.js', 'activofijo', '<i class=\"fa-regular fa-barcode fa-lg fa-fw me-2\"></i>'
                          )";
            $this->insert($sqlInsert, []);

            // Asignar permisos por defecto a administradores (Rol 1 y 5, si existen)
            $roles = [1, 5];
            foreach ($roles as $rolId) {
                $sqlPerm = "SELECT permisos FROM ssf_permisos WHERE rol_id = :rol_id";
                $permData = $this->selectModel($sqlPerm, ['rol_id' => $rolId]);
                if (!empty($permData)) {
                    $perms = json_decode($permData['permisos'], true);
                    if (is_array($perms)) {
                        $perms['114'] = ['r' => 1, 'c' => 1, 'u' => 1, 'd' => 1, 'e' => 1, 'p' => 1];
                        $updatedJson = json_encode($perms, JSON_UNESCAPED_UNICODE);
                        $sqlUpdate = "UPDATE ssf_permisos SET permisos = :permisos WHERE rol_id = :rol_id";
                        $this->update($sqlUpdate, ['permisos' => $updatedJson, 'rol_id' => $rolId]);
                    }
                }
            }

            return true;
        } catch (\Throwable $th) {
            getLoggerSystem()->error("Error auto-inserting modulo Activo Fijo: " . getMensajeError($th));
            return false;
        }
    }
}
