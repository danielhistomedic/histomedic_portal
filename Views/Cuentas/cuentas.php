<!-- Header Admin 01 -->
<?php require_once("Template/header_01.php"); ?>

<!-- Theme Custom CSS -->


<!-- Header Admin 01 -->
<?php require_once("Template/header_02.php"); ?>


<!-- CONTENIDO DE VISTA -->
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

                <li><a href="<?= base_url() ?>/inicio">
                        <span>Inicio</span>
                    </a></li>

                <li><span><?= $data['page_breadcrumb']; ?></span></li>

            </ol>
            <div class="sidebar-right-toggle" style="cursor: default;"> </div>
            <!-- <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fas fa-chevron-left"></i></a> -->
        </div>

    </header>

    <!-- start: page -->
    <div class="row">

        <div class="col-12">

            <section class="card card-featured shadow-sm mb-4">

                <header class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="card-title"><?= $data['page_card_title']; ?> <i title="Info" style="cursor:pointer;" class="text-primary fa-light fa-circle-question" data-bs-toggle="collapse" data-bs-target="#collapseInfo" aria-expanded="false" aria-controls="collapseInfo"></i></h2>
                            <div class="collapse mt-1" id="collapseInfo">
                                <span class=" text-tertiary fw-normal"><?= $data['page_card_description']; ?></span>
                            </div>
                        </div>
                        <h2 class="card-title text-3 fecha-actualizacion"> Última Actualización: <?= $data['fecha_act_data']; ?> </h2>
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


                    <!-- Lista -->
                    <div class="" id="lista_ingresados_activos">

                        <div class="row ">

                            <!-- <i class="fa-regular fa-bed-pulse"></i> -->
                            <!-- Subtitulos Lista de Roles Registrados -->
                            <div class="form-group col-12 mt-0">
                                <div class="border-bottom subtitulos_panel">
                                    <p class="mb-0 fw-600 text-primary fw-semibold"><i class="fa-regular fa-bed-pulse text-secondary text-4"></i> Lista de Pacientes Ingresados Activos.</p>
                                </div>
                            </div>
                            <!-- Fin Lista de Roles Registrados -->

                            <div class="form-group col-12 mb-0">

                                <!-- Tabla de Registros -->
                                <div class="table-responsive export-table">
                                    <table id="tableRecords" class="table table-bordered text-nowrap table-striped table-hover key-buttons border-bottom w-100">
                                        <thead>
                                            <tr>
                                                <th class="border-bottom-0 fw-semibold text-center">Opciones</th>
                                                <th class="border-bottom-0 fw-semibold text-center">Fecha-Hora Ingreso</th>
                                                <th class="border-bottom-0 fw-semibold text-center">Tiempo Ingresado</th>
                                                <th class="border-bottom-0 fw-semibold text-center">Cama</th>
                                                <th class="border-bottom-0 fw-semibold text-center">Nombre</th>
                                                <th class="border-bottom-0 fw-semibold text-center">Num. Exp.</th>
                                                <th class="border-bottom-0 fw-semibold text-center">Procedimiento</th>
                                                <th class="border-bottom-0 fw-semibold text-center">Medico Ingresa</th>
                                                <th class="border-bottom-0 fw-semibold text-center">Servicio</th>
                                                <th class="border-bottom-0 fw-semibold text-center">Deudor</th>
                                                <th class="border-bottom-0 fw-semibold text-center">Documento</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                                <!-- Fin Tabla de Registros -->

                            </div>




                            <div class="form-group col-12 mb-0 mt-3">


                                <div class="row">

                                    <!-- <i class="fa-regular fa-file-lines"></i> -->
                                    <!-- Subtitulos Lista de Roles Registrados -->
                                    <div class="form-group col-12 mt-0 mb-3">
                                        <div class="border-bottom subtitulos_panel">
                                            <p class="mb-0 fw-600 text-primary fw-semibold"><i class="fa-regular fa-file-lines text-secondary text-4"></i> Detalle de Cuenta Seleccionada.</p>
                                        </div>
                                    </div>
                                    <!-- Fin Lista de Roles Registrados -->

                                    <!-- <i class="fa-regular fa-file-circle-info"></i> -->
                                    <div class="form-group col-12 col-sm-10 col-lg-8 col-xxl-6 mt-0 mb-3">
                                        <section class="card card-featured-left card-featured-primary mb-4">
                                            <div class="card-body shadow border">
                                                <div class="widget-summary widget-summary-sm">
                                                    <div class="widget-summary-col widget-summary-col-icon">
                                                        <div class="summary-icon bg-primary">
                                                            <i class="fa-regular fa-file-circle-info"></i>
                                                        </div>
                                                    </div>
                                                    <div class="widget-summary-col">
                                                        <div class="summary">
                                                            <div class="row">
                                                                <div class="col-12 col-lg-4">
                                                                    <h4 class="title text-secondary">Num Cuenta:</h4>
                                                                    <div class="info">
                                                                        <strong class="amount" id="num_cuenta"> ---------- </strong>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12 col-lg-4">
                                                                    <h4 class="title text-secondary">Saldo:</h4>
                                                                    <div class="info">
                                                                        <strong class="amount" id="saldo_cuenta"> $------</strong>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12 col-lg-4">
                                                                    <h4 class="title text-danger">Ultima Consulta:</h4>
                                                                    <div class="info">
                                                                        <strong class="amount text-danger" id="fecha_consulta"> ---------- </strong>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                        <div class="summary-footer">
                                                            <a class="text-muted text-uppercase">(view all)</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </section>
                                    </div>

                                    <!-- Tabla de Registros -->
                                    <div class="table-responsive export-table">
                                        <table id="tableDetalleCuenta" class="table table-bordered text-nowrap table-striped table-hover key-buttons border-bottom w-100">
                                            <thead>
                                                <tr>
                                                    <th class="border-bottom-0 fw-semibold text-center">Opciones</th>
                                                    <th class="border-bottom-0 fw-semibold text-center">Fecha-Hora Ingreso</th>
                                                    <th class="border-bottom-0 fw-semibold text-center">Clave</th>
                                                    <th class="border-bottom-0 fw-semibold text-center">Cantidad</th>
                                                    <th class="border-bottom-0 fw-semibold text-center">Descripcion</th>
                                                    <th class="border-bottom-0 fw-semibold text-center">Unidad</th>
                                                    <th class="border-bottom-0 fw-semibold text-center">Precio Unitario</th>
                                                    <th class="border-bottom-0 fw-semibold text-center">Importe</th>
                                                    <th class="border-bottom-0 fw-semibold text-center">Linea de Producto</th>
                                                    <th class="border-bottom-0 fw-semibold text-center">Documento</th>
                                                    <th class="border-bottom-0 fw-semibold text-center">Servicio</th>
                                                    <th class="border-bottom-0 fw-semibold text-center">Registró</th>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                    <!-- Fin Tabla de Registros -->

                                </div>


                            </div>




                        </div>

                    </div>


                </div>
                <!-- Fin Lista -->


        </div>

</section>

</div>
</div>

</section>
<!-- FIN CONTENIDO VISTA -->


<!-- Footer Admin 01 -->
<?php require_once("Template/footer_01.php"); ?>

<!-- Theme Custom -->
<div id="loadModalPermisos"></div>

<!-- Footer Admin 02 -->
<?php require_once("Template/footer_02.php"); ?>