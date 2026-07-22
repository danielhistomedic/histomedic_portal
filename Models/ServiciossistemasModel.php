<?php

/**
 * Clase ServiciossistemasModel
 */
class ServiciossistemasModel extends Mysql
{
    /**
     * Método Constructor de ServiciossistemasModel.
     * Inicializa Mysql::__construct
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Obtiene la lista de servicios de sistemas
     * 
     * @return array $arrResponse
     */
    public function selectRecords(): array
    {
        try {
            $arrResponse = array();

            $sql = "SELECT 
                        s.id,
                        s.descripcion,
                        s.fchregistro,
                        s.fchregistrorealiza,
                        s.observaciones,
                        s.folio,
                        s.firmado,
                        s.fchregistro_recibe,
                        s.ccveusuariorealiza,
                        s.ccveusuario_recibe,
                        s.ccveusuario,
                        s.firma_recibe,
                        s.foto_servicio,
                        CONCAT_WS(' ', m_solicita.cNombre, m_solicita.cPriApellido, m_solicita.cSegApellido) as usuario_realiza_nombre,
                        CONCAT_WS(' ', m_realizo.cNombre, m_realizo.cPriApellido, m_realizo.cSegApellido) as usuario_realizo_nombre,
                        CONCAT_WS(' ', m_recibe.cNombre, m_recibe.cPriApellido, m_recibe.cSegApellido) as usuario_recibe_nombre
                    FROM tb_servicios_sistemas s
                    LEFT JOIN cat_medico m_solicita ON (m_solicita.ccvemedico = s.ccveusuario)
                    LEFT JOIN cat_medico m_realizo ON (m_realizo.ccvemedico = s.ccveusuariorealiza)
                    LEFT JOIN cat_medico m_recibe ON (m_recibe.ccvemedico = s.ccveusuario_recibe)
                    ORDER BY s.id DESC";

            $arr_values = [];
            $arrResponse = $this->select($sql, $arr_values);
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        return $arrResponse;
    }

    /**
     * Obtiene los datos de un servicio específico
     * 
     * @param int $id
     * @return array
     */
    public function selectRecord(int $id): array
    {
        try {
            $arrResponse = array();

            $sql = "SELECT 
                        s.id,
                        s.descripcion,
                        s.fchregistro,
                        s.fchregistrorealiza,
                        s.observaciones,
                        s.folio,
                        s.firmado,
                        s.fchregistro_recibe,
                        s.ccveusuariorealiza,
                        s.ccveusuario_recibe,
                        s.ccveusuario,
                        s.firma_recibe,
                        s.foto_servicio,
                        CONCAT_WS(' ', m_solicita.cNombre, m_solicita.cPriApellido, m_solicita.cSegApellido) as usuario_realiza_nombre,
                        CONCAT_WS(' ', m_realizo.cNombre, m_realizo.cPriApellido, m_realizo.cSegApellido) as usuario_realizo_nombre,
                        CONCAT_WS(' ', m_recibe.cNombre, m_recibe.cPriApellido, m_recibe.cSegApellido) as usuario_recibe_nombre
                    FROM tb_servicios_sistemas s
                    LEFT JOIN cat_medico m_solicita ON (m_solicita.ccvemedico = s.ccveusuario)
                    LEFT JOIN cat_medico m_realizo ON (m_realizo.ccvemedico = s.ccveusuariorealiza)
                    LEFT JOIN cat_medico m_recibe ON (m_recibe.ccvemedico = s.ccveusuario_recibe)
                    WHERE s.id = :id";

            $arr_values = ['id' => $id];
            $arrResponse = $this->selectModel($sql, $arr_values);
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        return $arrResponse;
    }

    /**
     * Guarda la firma digitalizada y foto del servicio para un registro específico
     * 
     * @param int $id
     * @param string $usuario_recibe
     * @param string $firma_base64
     * @param string $foto_base64   Nombre del archivo de foto guardado en Assets/files/servicios/ (vacío si no se adjuntó foto)
     * @return bool
     */
    public function updateFirma(int $id, string $usuario_recibe, string $firma_base64, string $foto_base64 = ''): bool
    {
        try {
            $sql = "UPDATE tb_servicios_sistemas SET
                        firmado = 1,
                        sinc = 1,
                        ccveusuario_recibe = :usuario_recibe,
                        fchregistro_recibe = CURRENT_TIMESTAMP,
                        firma_recibe = :firma_base64,
                        foto_servicio = CASE WHEN (foto_servicio IS NULL OR foto_servicio = '') THEN :foto_base64 ELSE foto_servicio END
                    WHERE id = :id AND firmado = 0";
            $arrData = [
                'id'             => $id,
                'usuario_recibe' => $usuario_recibe,
                'firma_base64'   => $firma_base64,
                'foto_base64'    => $foto_base64,
            ];
            $response = $this->update($sql, $arrData);
            return $response;
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
            return false;
        }
    }
}
