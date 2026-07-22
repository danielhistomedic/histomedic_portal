<!-- Header Admin 01 -->
<?php require_once("Template/header_01.php"); ?>

<!-- Theme Custom CSS -->
<style>
.signature-container {
    position: relative;
    width: 100%;
    max-width: 500px;
    margin: 15px auto;
    border: 2px dashed #ccc;
    border-radius: 8px;
    background: #fafafa;
    touch-action: none; /* Prevents scrolling when signing on mobile */
}
#canvasFirma {
    display: block;
    width: 100%;
    height: 220px;
    cursor: crosshair;
    background-color: #ffffff;
    border-radius: 6px;
}
.signature-buttons {
    display: flex;
    justify-content: space-between;
    margin-top: 10px;
}
.signature-preview-container {
    text-align: center;
    border: 1px solid #ddd;
    background-color: #fcfcfc;
    padding: 10px;
    border-radius: 6px;
}
#imgFirmaView {
    max-width: 100%;
    height: auto;
    border: 1px solid #eee;
    background-color: #fff;
    box-shadow: 0px 1px 3px rgba(0,0,0,0.1);
}
</style>

<!-- Header Admin 01 -->
<?php require_once("Template/header_02.php"); ?>

<section role="main" class="content-body fondo-general">

    <header class="page-header">
        <h2 class="text-3"><?= $data['page_form_title']; ?></h2>

        <div class="right-wrapper text-end">
            <ol class="breadcrumbs">
                <li>
                    <a href="<?= base_url() ?>/inicio">
                        <i class="bx bx-home-alt"></i>
                    </a>
                </li>
                <li><a href="<?= base_url() ?>/inicio"><span>Inicio</span></a></li>
                <li><span><?= $data['page_breadcrumb']; ?></span></li>
            </ol>
            <div class="sidebar-right-toggle" style="cursor: default;"> </div>
        </div>
    </header>

    <!-- start: page -->
    <div class="row">
        <div class="col-12">
            <section class="card card-featured shadow-sm mb-4">
                <header class="card-header">
                    <h2 class="card-title"><?= $data['page_card_title']; ?> <i title="Info" style="cursor:pointer;" class="text-primary fa-light fa-circle-question" data-bs-toggle="collapse" data-bs-target="#collapseInfo" aria-expanded="false" aria-controls="collapseInfo"></i></h2>
                    <div class="collapse mt-1" id="collapseInfo">
                        <span class="text-tertiary fw-normal"><?= $data['page_card_description']; ?></span>
                    </div>
                </header>

                <div class="card-body loading-panel-showing">
                    <div class="loading-panel">
                        <div class="bounce-loader">
                            <div class="bounce1"></div>
                            <div class="bounce2"></div>
                            <div class="bounce3"></div>
                        </div>
                    </div>

                    <div class="" id="panel_lista_registros">
                        <div class="row">

                            <!-- Subtitulo Lista -->
                            <div class="form-group col-12 mt-4">
                                <div class="border-bottom subtitulos_panel">
                                    <p class="mb-0 fw-600 text-primary fw-semibold">
                                        <i class="fa-regular fa-bars-staggered text-secondary text-4"></i> Lista de Registros.
                                    </p>
                                </div>
                            </div>

                            <div class="form-group col-12 mb-0">
                                <!-- Tabla de Registros -->
                                <div class="table-responsive export-table">
                                    <table id="tableRecords" class="table table-bordered text-nowrap table-striped table-hover key-buttons border-bottom w-100">
                                        <thead>
                                            <tr>
                                                <th class="border-bottom-0 fw-semibold text-center" style="width: 120px;">Opciones</th>
                                                <th class="border-bottom-0 fw-semibold text-center">Folio</th>
                                                <th class="border-bottom-0 fw-semibold text-center">Fecha Servicio</th>
                                                <th class="border-bottom-0 fw-semibold text-center">Quién Solicitó</th>
                                                <th class="border-bottom-0 fw-semibold text-center">Descripción</th>
                                                <th class="border-bottom-0 fw-semibold text-center">Observaciones</th>
                                                <th class="border-bottom-0 fw-semibold text-center">Estatus</th>
                                                <th class="border-bottom-0 fw-semibold text-center">Quién Recibió</th>
                                                <th class="border-bottom-0 fw-semibold text-center">Fecha Recibido</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                                <!-- Fin Tabla de Registros -->
                            </div>

                        </div>
                    </div>

                </div>
            </section>
        </div>
    </div>
</section>


<!-- MODAL FIRMA -->
<div class="modal fade" id="modalFirma" tabindex="-1" role="dialog" aria-labelledby="modalFirmaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-top-primary">
            <div class="modal-header">
                <h5 class="modal-title" id="modalFirmaLabel"><i class="fa-solid fa-signature text-primary"></i> Firmar Recibido de Servicio</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3 text-3">
                    <table class="table table-bordered table-striped table-sm">
                        <tr>
                            <th style="width: 35%;">Folio:</th>
                            <td id="f_folio" class="text-secondary fw-semibold"></td>
                        </tr>
                        <tr>
                            <th>Fecha Solicitud:</th>
                            <td id="f_fecha" class="text-secondary"></td>
                        </tr>
                        <tr>
                            <th>Quién Solicitó:</th>
                            <td id="f_realizo" class="text-secondary"></td>
                        </tr>
                        <tr>
                            <th>Descripción:</th>
                            <td id="f_descripcion" class="text-secondary" style="white-space: pre-line;"></td>
                        </tr>
                        <tr>
                            <th>Quién Realizó:</th>
                            <td id="f_realizo_nombre" class="text-secondary"></td>
                        </tr>
                        <tr>
                            <th>Observaciones:</th>
                            <td id="f_observaciones" class="text-secondary" style="white-space: pre-line;"></td>
                        </tr>
                    </table>
                </div>

                <div class="form-group mb-3">
                    <label for="comboMedicoRecibe" class="control-label fw-bold text-dark text-3">
                        <i class="fa-regular fa-user-pen text-primary"></i> Quién firma de recibido: <span class="text-danger">*</span>
                    </label>
                    <select class="form-control populate custom-select"
                            id="comboMedicoRecibe"
                            name="ccvemedico"
                            style="width: 100%">
                    </select>
                    <div class="invalid-feedback d-none" id="comboMedicoRecibe_error">Debe seleccionar quien firma de recibido.</div>
                </div>

                <!-- Foto del servicio -->
                <div class="form-group mb-3" id="foto_servicio_group">
                    <label class="control-label fw-bold text-dark text-3">
                        <i class="fa-regular fa-camera text-primary"></i> Foto del servicio: <span class="text-muted text-2">(opcional)</span>
                    </label>
                    <div id="foto_drop_area" class="border rounded text-center p-2" style="cursor:pointer; min-height:80px; background:#f8f9fa; position:relative;">
                        <input type="file" id="inputFotoServicio" accept="image/*" capture="environment"
                               style="position:absolute;inset:0;width:100%;height:100%;opacity:0;cursor:pointer;">
                        <div id="foto_placeholder" class="text-muted text-2 pt-2">
                            <i class="fa-regular fa-image fa-2x d-block mb-1"></i>
                            Toca aquí para tomar una foto o seleccionar imagen
                        </div>
                        <img id="foto_preview" src="" alt="Vista previa" class="img-fluid d-none"
                             style="max-height:160px; border-radius:6px;">
                    </div>
                    <button type="button" id="btnQuitarFoto" class="btn btn-sm btn-outline-danger mt-1 d-none">
                        <i class="fa-solid fa-trash-can"></i> Quitar foto
                    </button>
                </div>

                <div class="form-group mb-2">
                    <label class="control-label fw-bold text-dark text-3">Dibuje su firma en el recuadro:</label>
                    <div class="signature-container">
                        <canvas id="canvasFirma" width="460" height="220"></canvas>
                    </div>
                    <div class="signature-buttons">
                        <button type="button" class="btn btn-warning btn-sm" id="btnLimpiarCanvas">
                            <i class="fa-solid fa-eraser"></i> Limpiar
                        </button>
                        <span class="text-muted text-2">Use mouse o pantalla táctil</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <input type="hidden" id="service_id_firma" value="">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btnGuardarFirma"><i class="fa-solid fa-floppy-disk"></i> Guardar Firma</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL VER DETALLES -->
<div class="modal fade" id="modalVerFirma" tabindex="-1" role="dialog" aria-labelledby="modalVerFirmaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-top-info">
            <div class="modal-header">
                <h5 class="modal-title" id="modalVerFirmaLabel"><i class="fa-light fa-eye text-info"></i> Detalles del Servicio Firmado</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3 text-3">
                    <table class="table table-bordered table-striped table-sm">
                        <tr>
                            <th style="width: 35%;">Folio:</th>
                            <td id="v_folio" class="text-secondary fw-semibold"></td>
                        </tr>
                        <tr>
                            <th>Fecha Solicitud:</th>
                            <td id="v_fecha" class="text-secondary"></td>
                        </tr>
                        <tr>
                            <th>Quién Solicitó:</th>
                            <td id="v_realizo" class="text-secondary"></td>
                        </tr>
                        <tr>
                            <th>Quién Recibió:</th>
                            <td id="v_recibio" class="text-secondary"></td>
                        </tr>
                        <tr>
                            <th>Fecha Recibido:</th>
                            <td id="v_fecha_recibido" class="text-secondary"></td>
                        </tr>
                        <tr>
                            <th>Descripción:</th>
                            <td id="v_descripcion" class="text-secondary" style="white-space: pre-line;"></td>
                        </tr>
                        <tr>
                            <th>Observaciones:</th>
                            <td id="v_observaciones" class="text-secondary" style="white-space: pre-line;"></td>
                        </tr>
                    </table>
                </div>

                <div class="mb-3">
                    <label class="control-label fw-bold text-dark text-3">Firma Digitalizada de Recibido:</label>
                    <div class="signature-preview-container mt-1">
                        <img id="imgFirmaView" src="" alt="Firma Recibido">
                    </div>
                </div>

                <!-- Foto del servicio -->
                <div class="mb-2" id="v_foto_container" style="display:none;">
                    <label class="control-label fw-bold text-dark text-3">
                        <i class="fa-regular fa-camera text-primary"></i> Foto del Servicio:
                    </label>
                    <div class="mt-1 text-center">
                        <img id="imgFotoServicio" src="" alt="Foto del servicio"
                             class="img-fluid rounded border"
                             style="max-height:260px; cursor:pointer;"
                             onclick="window.open(this.src,'_blank')">
                        <div class="text-muted text-2 mt-1"><i class="fa-regular fa-hand-pointer"></i> Toca la imagen para ampliar</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<?php require_once("Template/footer_01.php"); ?>
<?php require_once("Template/footer_02.php"); ?>
