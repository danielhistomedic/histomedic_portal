<?php require_once("Template/header_01.php"); ?>

<!-- Premium Custom CSS for Activo Fijo module -->
<style>
.search-card {
    border-radius: 12px;
    background: linear-gradient(145deg, #ffffff, #f5f7fa);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    border: none;
    transition: all 0.3s ease;
}
.search-card:hover {
    box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
}
.input-search-custom {
    border-radius: 30px;
    padding-left: 20px;
    padding-right: 20px;
    border: 2px solid #e2e8f0;
    transition: all 0.3s ease;
}
.input-search-custom:focus {
    border-color: #0088cc;
    box-shadow: 0 0 0 3px rgba(0, 136, 204, 0.15);
}
.btn-search-custom {
    border-radius: 30px;
    padding-left: 25px;
    padding-right: 25px;
    font-weight: 600;
}
.info-card {
    border-radius: 12px;
    border: none;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
    background: #fff;
    margin-bottom: 20px;
    overflow: hidden;
}
.info-card .card-header-custom {
    background: #f8fafc;
    border-bottom: 1px solid #edf2f7;
    padding: 15px 20px;
    font-weight: 700;
    color: #2d3748;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.info-card .card-body-custom {
    padding: 20px;
}
.product-photo-container {
    width: 100%;
    max-height: 250px;
    border-radius: 10px;
    overflow: hidden;
    border: 1px solid #edf2f7;
    background: #f7fafc;
    display: flex;
    align-items: center;
    justify-content: center;
}
.product-photo-img {
    max-width: 100%;
    max-height: 250px;
    object-fit: contain;
    transition: transform 0.3s ease;
}
.product-photo-img:hover {
    transform: scale(1.05);
}
.badge-movement-in {
    background-color: #e6fffa;
    color: #047857;
    font-weight: 600;
    padding: 5px 10px;
    border-radius: 12px;
}
.badge-movement-out {
    background-color: #fef2f2;
    color: #b91c1c;
    font-weight: 600;
    padding: 5px 10px;
    border-radius: 12px;
}
.highlight-row {
    background-color: #f0fdf4 !important;
    border-left: 4px solid #22c55e !important;
}
#qr-reader-container {
    max-width: 500px;
    margin: 15px auto;
    border: 2px dashed #0088cc;
    border-radius: 12px;
    padding: 10px;
    background: #fff;
}
.no-photo-placeholder {
    width: 100%;
    height: 200px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: #f8fafc;
    color: #a0aec0;
    border-radius: 10px;
    border: 2px dashed #e2e8f0;
}
.no-photo-placeholder i {
    font-size: 3rem;
    margin-bottom: 10px;
}
</style>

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

    <!-- Formulario de Búsqueda y Escáner QR -->
    <div class="row mb-4">
        <div class="col-md-8 mx-auto">
            <div class="card search-card">
                <div class="card-body p-4 loading-panel-showing">
                    <div class="loading-panel">
                        <div class="bounce-loader">
                            <div class="bounce1"></div>
                            <div class="bounce2"></div>
                            <div class="bounce3"></div>
                        </div>
                    </div>
                    <h4 class="fw-semibold text-primary mb-3 text-center">
                        <i class="fa-solid fa-barcode me-2"></i> Buscar Activo Fijo
                    </h4>
                    <p class="text-muted text-center mb-4">
                        Escanee el código QR del activo o introduzca la clave de material manualmente.
                    </p>

                    <form id="formSearchAsset" onsubmit="event.preventDefault(); triggerManualSearch();">
                        <div class="input-group mb-3">
                            <input type="text" id="inputSearchQuery" class="form-control form-control-lg input-search-custom" 
                                   placeholder="Clave de material (ej. 0111484) o ID del QR..." required>
                            <button class="btn btn-primary btn-search-custom" type="submit">
                                <i class="fa-solid fa-magnifying-glass me-2"></i> Buscar
                            </button>
                            <button class="btn btn-info text-white btn-search-custom ms-2" type="button" id="btnToggleQR">
                                <i class="fa-solid fa-camera me-2"></i> Cámara QR
                            </button>
                        </div>
                    </form>

                    <!-- Lector QR (cámara) -->
                    <div id="qr-reader-container" style="display: none;">
                        <div class="d-flex justify-content-between align-items-center mb-2 px-2">
                            <span class="fw-semibold text-secondary"><i class="fa-solid fa-video me-1"></i> Lector Activo</span>
                            <button class="btn btn-danger btn-sm rounded-pill px-3" id="btnStopQR">
                                <i class="fa-solid fa-stop me-1"></i> Detener
                            </button>
                        </div>
                        <div id="qr-reader"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Panel de Resultados (Oculto al inicio) -->
    <div id="resultsPanel" style="display: none;">
        
        <!-- Alerta de QR ID Encontrado -->
        <div class="alert alert-success d-none mb-4 shadow-sm" id="qrSuccessAlert" role="alert">
            <div class="d-flex align-items-center">
                <i class="fa-solid fa-circle-check fa-lg me-3"></i>
                <div>
                    <strong>Código QR Escaneado Correctamente:</strong> 
                    Activo Fijo encontrado con ID <span id="lblScannedId" class="fw-bold"></span> 
                    y Serie <span id="lblScannedSerie" class="fw-bold"></span>.
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Datos Generales -->
            <div class="col-md-8">
                <div class="card info-card p-2">
                    <div class="card-header-custom">
                        <span><i class="fa-solid fa-circle-info text-primary me-2"></i> Datos Generales</span>
                        <span class="badge bg-secondary text-white py-1 px-2 font-monospace" id="lblProductKey"></span>
                    </div>
                    <div class="card-body-custom">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="text-muted text-2 mb-1">Descripción del Producto</label>
                                <h4 class="fw-bold text-dark mt-0 mb-0" id="lblProductDescription">---</h4>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted text-2 mb-1">Línea de Producto</label>
                                <p class="fw-semibold text-secondary text-4 mb-0" id="lblProductLine">---</p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted text-2 mb-1">Clave de Material</label>
                                <p class="fw-semibold text-secondary text-4 mb-0" id="lblProductCode">---</p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted text-2 mb-1">N° Serie</label>
                                <p class="fw-semibold text-secondary text-4 mb-0" id="lblSerie">---</p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted text-2 mb-1">Modelo</label>
                                <p class="fw-semibold text-secondary text-4 mb-0" id="lblModelo">---</p>
                            </div>
                            <div class="col-12">
                                <label class="text-muted text-2 mb-1">Proveedor</label>
                                <p class="fw-semibold text-secondary text-4 mb-0" id="lblProveedor">---</p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted text-2 mb-1">Ubicación</label>
                                <p class="fw-semibold text-secondary text-4 mb-0" id="lblUbicacion">---</p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted text-2 mb-1">Departamento Responsable</label>
                                <p class="fw-semibold text-secondary text-4 mb-0" id="lblDepartamento">---</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Foto del Producto -->
            <div class="col-md-4">
                <div class="card info-card p-2">
                    <div class="card-header-custom">
                        <span><i class="fa-solid fa-image text-primary me-2"></i> Foto del Producto</span>
                    </div>
                    <div class="card-body-custom text-center">
                        <input type="file" id="inputAssetPhoto" accept="image/*" style="display: none;">
                        <div class="product-photo-container" id="photoFrame">
                            <!-- Image will load dynamically -->
                        </div>
                        <div class="mt-2" id="photoActions">
                            <button type="button" class="btn btn-outline-primary btn-sm w-100 fw-semibold" id="btnUploadPhoto" disabled>
                                <i class="fa-solid fa-camera me-1"></i> <span id="lblPhotoBtn">Registrar Foto</span>
                            </button>
                        </div>
                        <div id="photoUploadingSpinner" class="mt-2 text-primary text-2 fw-semibold" style="display: none;">
                            <i class="fa-solid fa-spinner fa-spin me-1"></i> Reduciendo y guardando imagen...
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Ubicación Actual e Instancias -->
            <div class="col-md-6">
                <div class="card info-card p-2">
                    <div class="card-header-custom">
                        <span><i class="fa-solid fa-location-dot text-primary me-2"></i> Ubicación Actual / Series</span>
                    </div>
                    <div class="card-body-custom">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped text-3 w-100" id="tableLocations">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>N° Serie</th>
                                        <th>Piso</th>
                                        <th>Área</th>
                                        <th>Servicio</th>
                                        <th>Departamento</th>
                                    </tr>
                                </thead>
                                <tbody id="tbodyLocations">
                                    <!-- Locations will load dynamically -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Datos de Compra / Entrada -->
            <div class="col-md-6">
                <div class="card info-card p-2">
                    <div class="card-header-custom">
                        <span><i class="fa-solid fa-file-invoice-dollar text-primary me-2"></i> Datos de Compra / Entrada</span>
                    </div>
                    <div class="card-body-custom p-0">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped mb-0 text-3">
                                <thead class="table-light">
                                    <tr>
                                        <th>Fecha Entrada</th>
                                        <th>Folio Recibo</th>
                                        <th>Factura</th>
                                        <th>Costo Unit.</th>
                                        <th>Cant.</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody id="tbodyPurchases">
                                    <!-- Purchase records will load dynamically -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Servicios de Mantenimiento -->
        <div class="row">
            <div class="col-12">
                <div class="card info-card p-2">
                    <div class="card-header-custom">
                        <span><i class="fa-solid fa-screwdriver-wrench text-primary me-2"></i> Servicios de Mantenimiento</span>
                    </div>
                    <div class="card-body-custom p-0">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped mb-0 text-3" id="tableServices">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 15%;">Folio</th>
                                        <th style="width: 20%;">Fecha Registro</th>
                                        <th style="width: 65%;">Seguimiento</th>
                                    </tr>
                                </thead>
                                <tbody id="tbodyServices">
                                    <!-- Services will load dynamically -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Movimientos de Almacén -->
        <div class="row">
            <div class="col-12">
                <div class="card info-card p-2">
                    <div class="card-header-custom">
                        <span><i class="fa-solid fa-arrow-right-arrow-left text-primary me-2"></i> Movimientos de Almacén (0023)</span>
                    </div>
                    <div class="card-body-custom">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped text-3 w-100" id="tableMovements">
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Tipo</th>
                                        <th>Cantidad</th>
                                        <th>Existencia</th>
                                        <th>Procedencia / Destino</th>
                                        <th>Descripción</th>
                                        <th>N° Recibo</th>
                                        <th>N° Nota Salida</th>
                                    </tr>
                                </thead>
                                <tbody id="tbodyMovements">
                                    <!-- Movements will load dynamically -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<?php require_once("Template/footer_01.php"); ?>
<?php require_once("Template/footer_02.php"); ?>
