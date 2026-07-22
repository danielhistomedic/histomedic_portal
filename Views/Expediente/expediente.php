<!-- Header Admin 01 -->
<?php require_once("Template/header_01.php"); ?>

<!-- Theme Custom CSS -->
<link rel="stylesheet" type="text/css" href="<?= assets() ?>/app/css/chart.css?v=<?= version(); ?>">

<!-- <style>
    .tableBalanceGeneral td:nth-child(odd) {
        background-color: #f2f2f2;
    }

    .tableBalanceGeneral td:nth-child(even) {
        background-color: #ffffff;
    }
</style> -->

<style type="text/css">
    table.tableBalanceGeneral thead {
        position: sticky;
        top: 0;
        z-index: 10;
        background-color: #e2e2e2ff;

    }

    table.tableBalanceGeneral tbody tr {
        cursor: pointer;
    }

    .tableBalanceGeneral-table {
        height: 400px;
        overflow: scroll;
    }

    .tableBalanceGeneral>tbody>tr:nth-of-type(odd)>* {
        background-color: var(--bs-table-striped-bg);
        color: var(--bs-table-striped-color);
    }

    .table-active {
        --bs-table-accent-bg: #f5f79282 !important;
        color: var(--bs-table-active-color);
    }

    table.tableBalanceGeneralResumen thead {
        position: sticky;
        top: 0;
        z-index: 10;
        background-color: #e2e2e2ff;

    }

    table.tableBalanceGeneralResumen tbody tr {
        cursor: pointer;
    }

    .tableBalanceGeneralResumen>tbody>tr:nth-of-type(odd)>* {
        background-color: var(--bs-table-striped-bg);
        color: var(--bs-table-striped-color);
    }
</style>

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

            <section class="card card-featured shadow-sm mb-4" style="min-height: 600px;">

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

                            <!-- Subtitulos Lista de Roles Registrados -->
                            <div class="form-group col-12 mt-0">
                                <div class="border-bottom subtitulos_panel">
                                    <p class="mb-0 fw-600 text-primary fw-semibold"><i class="fa-regular fa-bed-pulse text-secondary text-4"></i> Consultar Expediente de Pacientes.</p>
                                </div>
                            </div>
                            <!-- Fin Lista de Roles Registrados -->

                            <div class="form-group mb-1 col-12 col-lg-6 position-relative">

                                <input type="hidden" name="paciente_id" id="paciente_id" value="">
                                <label class="control-label text-secondary" for="fecha">Seleccione Paciente:</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fa-regular fa-clipboard-user fa-lg fa-fw"></i>
                                    </span>
                                    <input type="text" name="paciente" id="paciente" class="form-control" placeholder="Ingrese Nombre de Paciente" required="">

                                    <button type="button" class="toggle m-0 btn btn-success ms-2 hvr-shadow 
                                            hvr-shutter-out-horizontal hvr-shutter-out-horizontal-success" id="btnActualizarExpediente" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Refrescar Datos de Expediente Seleccionado."><i class="fa-sharp fa-regular fa-arrows-rotate fa-fw fa-lg"></i> </button>

                                    <button type="button" class="toggle m-0 btn btn-danger ms-2 hvr-shadow 
                                            hvr-shutter-out-horizontal hvr-shutter-out-horizontal-danger" id="btnLimpiarPaciente" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Quitar Paciente Seleccionado."><i class="fa-sharp fa-regular fa-broom-wide fa-fw fa-lg"></i> </button>

                                    <div class="invalid-feedback">Valor requerido.</div>
                                    <div class="w-100" id="datos-paciente-seleccionado">

                                    </div>

                                </div>

                                <div id="resultados-busqueda-paciente">

                                </div>

                            </div>

                            <div class="form-group col-12 m-0 p-0">
                            </div>

                            <div class="form-group col-12 col-lg-6 mb-2">
                                <label class="control-label text-secondary" for="comboPacientesIngresados">Lista de Pacientes Ingresados:</label>

                                <div class="d-flex justify-content-start align-items-center">

                                    <div class="w-100">
                                        <select class="form-control populate select2 custom-select " id="comboPacientesIngresados" name="icvequirofano" style="width: 100%" required="">
                                        </select>
                                        <div class="invalid-feedback">Valor requerido.</div>
                                    </div>
                                    <button type="button" class="toggle m-0 btn btn-success ms-2 hvr-shadow 
                                            hvr-shutter-out-horizontal hvr-shutter-out-horizontal-success" id="btnActualizarExpedienteIngresados" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Refrescar Datos de Expediente Seleccionado."><i class="fa-sharp fa-regular fa-arrows-rotate fa-fw fa-lg"></i> </button>

                                    <button type="button" class="toggle m-0 btn btn-danger ms-2 hvr-shadow 
                                            hvr-shutter-out-horizontal hvr-shutter-out-horizontal-danger" id="btnLimpiarPacienteIngresados" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Quitar Paciente Seleccionado."><i class="fa-sharp fa-regular fa-broom-wide fa-fw fa-lg"></i> </button>


                                </div>


                            </div>

                            <div class="form-group col-12 m-0 p-0">
                            </div>

                            <div class="form-group col-12 col-xxl-6 mb-0">
                                <input type="hidden" class="form-control form-control-modern" id="ccvepaciente" name="ccvepaciente" value="" required="">
                                <input type="hidden" class="form-control form-control-modern" id="recepcion_id" name="recepcion_id" value="">
                                <section id="paciente_ficha_identificacion" class="card card-modern card-big-info d-none">

                                </section>
                            </div>

                            <div class="form-group col-12 mb-0 ">

                                <section id="paciente_detalle_expediente" class="card card-modern card-big-info d-none">

                                    <div class="col-12">

                                        <div class="tabs tabs-primary">

                                            <ul class="nav nav-tabs" role="tablist">
                                                <li class="nav-item active" role="presentation">
                                                    <a class="nav-link active" data-bs-target="#enfemeria" href="#enfemeria" data-bs-toggle="tab" aria-selected="true" role="tab"><i class="fa-regular fa-user-nurse fa-lg fa-fw me-2"></i> <span>Enf. Signos</span></a>
                                                </li>
                                                <li class="nav-item " role="presentation">
                                                    <a class="nav-link " data-bs-target="#enfemeria_med" href="#enfemeria_med" data-bs-toggle="tab" aria-selected="false" tabindex="-1" role="tab"><i class="fa-regular fa-user-nurse fa-lg fa-fw me-2"></i> <span>Enf. Medicamentos</span></a>
                                                </li>
                                                <li class="nav-item " role="presentation">
                                                    <a class="nav-link " data-bs-target="#enfemeria_balance" href="#enfemeria_balance" data-bs-toggle="tab" aria-selected="false" tabindex="-1" role="tab"><i class="fa-regular fa-user-nurse fa-lg fa-fw me-2"></i> <span>Enf. Balance Liquidos</span></a>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <a class="nav-link" id="adjustdatatable_historiaclinica" data-bs-target="#historiaclinica" href="#historiaclinica" data-bs-toggle="tab" aria-selected="false" tabindex="-1" role="tab"><i class="fa-regular fa-files-medical fa-lg fa-fw me-2"></i> <span>Historia Clinica</span></a>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <a class="nav-link" id="adjustdatatable_notas" data-bs-target="#notas" href="#notas" data-bs-toggle="tab" aria-selected="false" tabindex="-1" role="tab"><i class="fa-regular fa-files-medical fa-lg fa-fw me-2"></i> <span>Notas Evolución</span></a>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <a class="nav-link" id="adjustdatatable_indicaciones" data-bs-target="#indicaciones" href="#indicaciones" data-bs-toggle="tab" aria-selected="false" tabindex="-1" role="tab"><i class="fa-regular fa-pills fa-lg fa-fw"></i> <i class="fa-regular fa-syringe fa-lg fa-fw me-2"></i> <span>Indicaciones Médicas</span></a>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <a class="nav-link" id="adjustdatatable_pacs" data-bs-target="#pacs" href="#pacs" data-bs-toggle="tab" aria-selected="false" tabindex="-1" role="tab"><i class="fa-regular fa-x-ray fa-lg fa-fw me-2"></i> <span>Imagenes PACS</span></a>
                                                </li>
                                            </ul>

                                            <div class="tab-content">

                                                <!-- TAB ENFEMERIA  -->
                                                <div id="enfemeria" class="tab-pane active" role="tabpanel">

                                                    <div class="form-group row">

                                                        <div class="form-group col-12 ">
                                                            <h2 class="card-title text-3 fecha-actualizacion"> Última Actualización de Datos: <?= $data['fecha_act_data']; ?> </h2>
                                                        </div>

                                                        <!-- Subtitulos Signos Vitales -->
                                                        <div class="form-group col-12 mt-2 ">
                                                            <div class="border-bottom subtitulos_panel">
                                                                <p class="mb-0 fw-600 text-primary fw-semibold text-shadow"><i class="fa-regular fa-stethoscope text-secondary text-4 "></i> Signos Vitales.</p>
                                                            </div>
                                                        </div>

                                                        <div class="form-group col-12 ">
                                                            <div class="table-responsive export-table border shadow-sm">
                                                                <div id="chart_signos" class="chartsh" style="height:30rem; min-width:835.59px;"></div>
                                                            </div>
                                                        </div>

                                                    </div>

                                                </div>

                                                <!-- TAB ENFEMERIA MEDICAMENTOS  -->
                                                <div id="enfemeria_med" class="tab-pane " role="tabpanel">

                                                    <div class="form-group row">

                                                        <div class="form-group col-12 ">
                                                            <h2 class="card-title text-3 fecha-actualizacion"> Última Actualización de Datos: <?= $data['fecha_act_data']; ?> </h2>
                                                        </div>


                                                        <div class="form-group col-12 mt-2 ">

                                                            <div class="row mx-md-5">

                                                                <!-- Subtitulos Opcione de Filtros -->
                                                                <div class="form-group col-12 mb-0 opciones_filtro_med_title collapse-icon" style="cursor: pointer;" data-bs-toggle="collapse" data-bs-target="#opciones_filtro_med" aria-expanded="true" aria-controls="opciones_filtro_med">
                                                                    <div class="border-bottom border-info subtitulos_panel">
                                                                        <p class="mb-0 fw-500 fs-12 fst-italic text-danger fw-semibold text-shadow"><i class="fa-regular fa-filter text-danger  fa-lg fa-fw"></i> Opciones de Filtro <i class="collapse-down fa-regular fa-angles-down"></i></p>
                                                                    </div>
                                                                </div>

                                                                <!-- loading end -->
                                                                <form action="" class="formFiltroMed" id="formFiltroMed" novalidate="">

                                                                    <div class="row px-5 collapse" id="opciones_filtro_med" style="">

                                                                        <div class="form-group ms-1 col-12 col-lg-5 col-xl-4 pt-2">
                                                                            <label for="fecha_ini" class="control-label text-info fs-12 fst-italic text-shadow" style="font-weight: 400!important;font-family: system-ui;">Fecha Inicial:</label>
                                                                            <input autocomplete="off" class="form-control form-control-sm btn-square border-paciente-express form-data-paciente" type="date" id="fecha_ini_med" placeholder="Ingrese Fecha Inicial" name="filtro_med[fecha_ini]" value="" required="">
                                                                            <div class="invalid-feedback mt-0">Valor requerido.</div>
                                                                        </div>

                                                                        <div class="form-group ms-1 col-12 col-lg-5 col-xl-4 pt-2">
                                                                            <label class="control-label text-info fs-12 fst-italic text-shadow" for="hora_ini">Hora Inicial:</label>
                                                                            <input autocomplete="off" class="form-control form-control-sm btn-square border-paciente-express form-data-paciente inputDateMaskTime" id="hora_ini_med" name="filtro_med[hora_ini]" value="08:00" type="text" placeholder="HH:mm" required="" maxlength="5">
                                                                            <div class="invalid-feedback mt-0">Valor requerido.</div>
                                                                        </div>

                                                                        <div class="form-group ms-1 col-12 col-lg-5 col-xl-4 pt-2">
                                                                            <label for="fecha_fin" class="control-label text-info fs-12 fst-italic text-shadow" style="font-weight: 400!important;font-family: system-ui;">Fecha Final:</label>
                                                                            <input autocomplete="off" class="form-control form-control-sm btn-square border-paciente-express form-data-paciente" type="date" id="fecha_fin_med" placeholder="Ingrese Fecha Inicial" name="filtro_med[fecha_fin]" value="" required="">
                                                                            <div class="invalid-feedback mt-0">Valor requerido.</div>
                                                                        </div>

                                                                        <div class="form-group ms-1 col-12 col-lg-5 col-xl-4 pt-2">
                                                                            <label class="control-label text-info fs-12 fst-italic text-shadow" for="hora_fin">Hora Final:</label>
                                                                            <input autocomplete="off" class="form-control form-control-sm btn-square border-paciente-express form-data-paciente inputDateMaskTime" id="hora_fin_med" name="filtro_med[hora_fin]" value="07:59" type="text" placeholder="HH:mm" required="" maxlength="5">
                                                                            <div class="invalid-feedback mt-0">Valor requerido.</div>
                                                                        </div>

                                                                        <div class="form-group ms-1 col-12 col-lg-5 col-xl-4 pt-2">
                                                                            <label class="control-label text-info fs-12 fst-italic text-shadow" for="texto_med">Medicamento:</label>
                                                                            <input autocomplete="off" class="form-control form-control-sm btn-square border-paciente-express form-data-paciente" id="texto_med" name="filtro_med[texto]" value="" type="text" placeholder="Indique medicamento">
                                                                            <div class="invalid-feedback mt-0">Valor requerido.</div>
                                                                        </div>

                                                                        <div class="form-group col-12 mb-0 d-flex align-items-center">

                                                                            <button class="btn btn-sm btn-info hvr-float-shadow" type="submit" id="btnAplicarFiltroMed">
                                                                                <i class="fa-regular fa-filter fa-fw fa-lg me-1"></i> Aplicar Filtro
                                                                            </button>
                                                                            <!-- <i class="fa-solid fa-eraser"></i> -->
                                                                            <button class="ms-1 btn btn-sm btn-danger hvr-float-shadow" type="button" id="btnRemoverFiltroMed">
                                                                                <i class="fa-regular fa-eraser fa-fw fa-lg me-1"></i> Remover Filtro
                                                                            </button>

                                                                            <div class="ms-1 checkbox-custom checkbox-info">
                                                                                <input type="checkbox" checked="" id="setfiltro_periodo">
                                                                                <label for="setfiltro_periodo">Incluir Periodo</label>
                                                                            </div>
                                                                        </div>

                                                                    </div>

                                                                </form>

                                                            </div>

                                                        </div>

                                                        <!-- Subtitulos Medicamentos -->
                                                        <!-- <i class="fa-regular fa-pills"></i>  <i class="fa-regular fa-syringe"></i> <i class="fa-regular fa-water"></i>-->
                                                        <div class="form-group col-12 ">
                                                            <div class="border-bottom subtitulos_panel">
                                                                <p class="mb-0 fw-600 text-primary fw-semibold text-shadow"><i class="fa-regular fa-pills fa-fw text-secondary text-4"></i><i class="fa-regular fa-syringe fa-fw text-secondary text-4"></i> Medicamentos.</p>
                                                            </div>
                                                        </div>

                                                        <div class="form-group col-12 ">

                                                            <div class="card-body">
                                                                <div class="timeline timeline-simple mt-0 mb-3">
                                                                    <div class="tm-body pt-2">
                                                                        <div class="tm-title ">
                                                                            <div class="d-flex justify-content-start align-items-center">
                                                                                <h5 class="m-0 p-2 text-dark font-weight-semibold text-uppercase">Registro de Medicamentos Aplicados </h5>
                                                                                <span class="ms-3 text-2 text-danger fw-semibold fst-italic d-inline" id="filtro-aplicado_med">... <i class="fa-sharp fa-regular fa-filter fa-beat-fade" style="--fa-animation-duration: 2s;--fa-animation-iteration-count: 5;"></i> <span id="filtro-aplicado-detalle_med">Filtro: Todos los registros. (Ultimos 200)</span> </span>
                                                                            </div>
                                                                        </div>
                                                                        <ol class="tm-items" id="lista_medicamentos">

                                                                        </ol>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- <div class="form-group col-12 ">
                                                            <div class="table-responsive export-table">
                                                                <table id="tableMedicamentos" class="table table-bordered text-nowrap table-striped table-hover key-buttons border-bottom w-100">
                                                                    <thead>
                                                                        <tr>
                                                                            <th class="border-bottom-0 fw-semibold text-center">Medicamentos Aplicados</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center">Fecha Registro</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center">Usuario Registró</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center">Indicaciones Médicas</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center">Reacción Adversa</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center">Medicamentos</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center">Descripción Reacción</th>
                                                                        </tr>
                                                                    </thead>
                                                                </table>
                                                            </div>
                                                        </div> -->

                                                    </div>

                                                </div>

                                                <!-- TAB ENFEMERIA BALANCE GENERAL  -->
                                                <div id="enfemeria_balance" class="tab-pane " role="tabpanel">

                                                    <div class="form-group row">

                                                        <div class="form-group col-12 ">
                                                            <h2 class="card-title text-3 fecha-actualizacion"> Última Actualización de Datos: <?= $data['fecha_act_data']; ?> </h2>
                                                        </div>

                                                        <!-- Filtros -->
                                                        <div class="form-group col-12 mt-2 ">

                                                            <div class="row mx-md-5">

                                                                <!-- Subtitulos Opcione de Filtros -->
                                                                <div class="form-group col-12 mb-0 opciones_filtro_title collapse-icon" style="cursor: pointer;" data-bs-toggle="collapse" data-bs-target="#opciones_filtro" aria-expanded="false" aria-controls="opciones_filtro">
                                                                    <div class="border-bottom border-info subtitulos_panel">
                                                                        <p class="mb-0 fw-500 fs-12 fst-italic text-danger fw-semibold text-shadow"><i class="fa-regular fa-filter text-danger  fa-lg fa-fw"></i> Opciones de Filtro <i class="collapse-down fa-regular fa-angles-down"></i></p>
                                                                    </div>
                                                                </div>

                                                                <!-- loading end -->
                                                                <form action="" class="formFiltroBalance" id="formFiltroBalance" novalidate="">

                                                                    <div class="row px-5 collapse" id="opciones_filtro">

                                                                        <div class="form-group ms-1 col-12 col-lg-5 col-xl-4 pt-2">
                                                                            <label for="fecha_ini" class="control-label text-info fs-12 fst-italic text-shadow" style="font-weight: 400!important;font-family: system-ui;">Fecha Inicial:</label>
                                                                            <input autocomplete="off" class="form-control form-control-sm btn-square border-paciente-express form-data-paciente" type="date" id="fecha_ini" placeholder="Ingrese Fecha Inicial" name="filtro[fecha_ini]" placeholder="dd/mm/aaaa" value="" required="">
                                                                            <div class="invalid-feedback mt-0">Valor requerido.</div>
                                                                        </div>

                                                                        <div class="form-group ms-1 col-12 col-lg-5 col-xl-4 pt-2">
                                                                            <label class="control-label text-info fs-12 fst-italic text-shadow" for="hora_ini">Hora Inicial:</label>
                                                                            <input autocomplete="off" class="form-control form-control-sm btn-square border-paciente-express form-data-paciente inputDateMaskTime" id="hora_ini" name="filtro[hora_ini]" value="08:00" type="text" placeholder="HH:mm" required="">
                                                                            <div class="invalid-feedback mt-0">Valor requerido.</div>
                                                                        </div>

                                                                        <div class="form-group ms-1 col-12 col-lg-5 col-xl-4 pt-2">
                                                                            <label for="fecha_fin" class="control-label text-info fs-12 fst-italic text-shadow" style="font-weight: 400!important;font-family: system-ui;">Fecha Final:</label>
                                                                            <input autocomplete="off" class="form-control form-control-sm btn-square border-paciente-express form-data-paciente" type="date" id="fecha_fin" placeholder="Ingrese Fecha Inicial" name="filtro[fecha_fin]" placeholder="dd/mm/aaaa" value="" required="">
                                                                            <div class="invalid-feedback mt-0">Valor requerido.</div>
                                                                        </div>

                                                                        <div class="form-group ms-1 col-12 col-lg-5 col-xl-4 pt-2">
                                                                            <label class="control-label text-info fs-12 fst-italic text-shadow" for="hora_fin">Hora Final:</label>
                                                                            <input autocomplete="off" class="form-control form-control-sm btn-square border-paciente-express form-data-paciente inputDateMaskTime" id="hora_fin" name="filtro[hora_fin]" value="07:59" type="text" placeholder="HH:mm" required="">
                                                                            <div class="invalid-feedback mt-0">Valor requerido.</div>
                                                                        </div>

                                                                        <div class="form-group col-12 mb-0 d-flex align-items-center">
                                                                            <button class="btn btn-sm btn-info hvr-float-shadow" type="submit" id="btnAplicarFiltro">
                                                                                <i class="fa-regular fa-filter fa-fw fa-lg me-1"></i> Aplicar Filtro
                                                                            </button>

                                                                            <button class="ms-1 btn btn-sm btn-danger hvr-float-shadow" type="button" id="btnRemoverFiltro">
                                                                                <i class="fa-regular fa-eraser fa-fw fa-lg me-1"></i> Remover Filtro
                                                                            </button>

                                                                            <!-- <div class="ms-1 checkbox-custom checkbox-info">
                                                                                <input type="checkbox" checked="" id="setfiltro_periodo">
                                                                                <label for="setfiltro_periodo">Incluir Periodo</label>
                                                                            </div> -->

                                                                        </div>

                                                                    </div>

                                                                </form>

                                                            </div>

                                                        </div>

                                                        <!-- Subtitulos Balance de Líquidos General <i class="fa-regular fa-filter"></i> -->
                                                        <div class="form-group col-12 mt-2 ">
                                                            <div class="border-bottom subtitulos_panel">
                                                                <p class="mb-0 fw-600 text-primary fw-semibold text-shadow"><i class="fa-regular fa-water text-secondary text-4 "></i> Balance de Líquidos General. (Resumen)
                                                                    <span class="ms-3 text-2 text-danger fw-semibold fst-italic" id="filtro-aplicado">... <i class="fa-sharp fa-regular fa-filter fa-beat-fade" style="--fa-animation-duration: 2s;--fa-animation-iteration-count: 5;"></i> <span id="filtro-aplicado-detalle">Filtro: Todos los registros del servicio activo.</span> </span>
                                                                </p>
                                                            </div>
                                                        </div>

                                                        <div class="form-group col-12 ">

                                                            <div class="row">

                                                                <div class="col-12 col-lg-3">
                                                                    <div class="row">

                                                                        <div class="col-12">
                                                                            <section class="card card-featured-left card-featured-success mb-3 ">
                                                                                <div class="card-body p-3 shadow-sm border">
                                                                                    <div class="widget-summary">
                                                                                        <div class="widget-summary-col widget-summary-col-icon">
                                                                                            <div class="summary-icon bg-success">
                                                                                                <i class="fa-regular fa-sigma"></i>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="widget-summary-col">
                                                                                            <div class="summary">
                                                                                                <h4 class="title">Total Ingresos</h4>
                                                                                                <div class="info">
                                                                                                    <strong class="amount" id="TotalIngresos">0 (ml)</strong>
                                                                                                </div>
                                                                                            </div>

                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </section>
                                                                        </div>

                                                                        <div class="col-12">
                                                                            <section class="card card-featured-left card-featured-danger mb-3">
                                                                                <div class="card-body p-3 shadow-sm border">
                                                                                    <div class="widget-summary">
                                                                                        <div class="widget-summary-col widget-summary-col-icon">
                                                                                            <div class="summary-icon bg-danger">
                                                                                                <i class="fa-regular fa-sigma"></i>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="widget-summary-col">
                                                                                            <div class="summary">
                                                                                                <h4 class="title">Total Egresos</h4>
                                                                                                <div class="info">
                                                                                                    <strong class="amount" id="TotalEgresos">0 (ml)</strong>
                                                                                                </div>
                                                                                            </div>

                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </section>
                                                                        </div>
                                                                        <!-- <i class="fa-regular fa-file-plus-minus"></i> -->
                                                                        <div class="col-12">
                                                                            <section class="card card-featured-left card-featured-warning mb-3">
                                                                                <div class="card-body p-3 shadow-sm border">
                                                                                    <div class="widget-summary">
                                                                                        <div class="widget-summary-col widget-summary-col-icon">
                                                                                            <div class="summary-icon bg-warning">
                                                                                                <i class="fa-regular fa-file-plus-minus"></i>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="widget-summary-col">
                                                                                            <div class="summary">
                                                                                                <h4 class="title">Total Diferencia</h4>
                                                                                                <div class="info">
                                                                                                    <strong class="amount" id="TotalDiferencia">0 (ml)</strong>
                                                                                                </div>
                                                                                            </div>

                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </section>
                                                                        </div>

                                                                    </div>

                                                                </div>


                                                                <div class="col-12 col-lg-9">
                                                                    <div class="table-responsive export-table tableBalanceGeneralResumen-table">
                                                                        <table id="tableBalanceGeneralResumen" class="tableBalanceGeneralResumen table table-bordered text-nowrap table-hover  key-buttons border-bottom w-100">

                                                                            <thead class="bg-primary">
                                                                                <tr>
                                                                                    <th colspan="4" class="border-bottom-0 fw-semibold text-center ">Resumen de Ingresos</th>
                                                                                    <th colspan="4" class="border-bottom-0 fw-semibold text-center ">Resumen de Egresos</th>
                                                                                </tr>
                                                                            </thead>

                                                                            <colgroup>
                                                                                <col span="4" style="background-color: #f9fff5ff">
                                                                                <col span="4" style="background-color: #ffefefff ">
                                                                            </colgroup>

                                                                            <tbody id="balance-totales">
                                                                                <tr onclick="resaltarFila(this)">
                                                                                    <td>Oral: (ml)</td>
                                                                                    <td>10</td>
                                                                                    <td>Plasma: (ml)</td>
                                                                                    <td>20</td>

                                                                                    <td>Orina: (ml)</td>
                                                                                    <td>10</td>
                                                                                    <td>Canalización: (ml)</td>
                                                                                    <td>20</td>

                                                                                </tr>
                                                                                <tr onclick="resaltarFila(this)">
                                                                                    <td>Solución I.V.: (ml)</td>
                                                                                    <td>30</td>
                                                                                    <td>Sonda: (ml)</td>
                                                                                    <td>40</td>

                                                                                    <td>Evacuación: (ml)</td>
                                                                                    <td>10</td>
                                                                                    <td>Perdidas Insensibles: (ml)</td>
                                                                                    <td>20</td>

                                                                                </tr>
                                                                                <tr onclick="resaltarFila(this)">
                                                                                    <td>Sangre: (ml)</td>
                                                                                    <td>30</td>
                                                                                    <td>Reposición: (ml)</td>
                                                                                    <td>40</td>

                                                                                    <td>Vomito: (ml)</td>
                                                                                    <td>10</td>
                                                                                    <td>Sonda orogastrica: (ml)</td>
                                                                                    <td>20</td>

                                                                                </tr>
                                                                                <tr onclick="resaltarFila(this)">
                                                                                    <td>NTP: (ml)</td>
                                                                                    <td>30</td>
                                                                                    <td>Otros: (ml)</td>
                                                                                    <td>40</td>

                                                                                    <td>Hemorragia: (ml)</td>
                                                                                    <td>10</td>
                                                                                    <td>Pen Rosse: (ml)</td>
                                                                                    <td>20</td>
                                                                                </tr>
                                                                                <tr onclick="resaltarFila(this)">
                                                                                    <td>Aminas: (ml)</td>
                                                                                    <td>30</td>
                                                                                    <td>Trat. Quimio: (ml)</td>
                                                                                    <td>40</td>

                                                                                    <td>Succión: (ml)</td>
                                                                                    <td>10</td>
                                                                                    <td>Otros: (ml)</td>
                                                                                    <td>20</td>

                                                                                </tr>
                                                                            </tbody>

                                                                        </table>

                                                                    </div>
                                                                </div>

                                                            </div>

                                                        </div>

                                                        <!-- Subtitulos Balance de Líquidos General -->
                                                        <div class="form-group col-12 mt-2 ">
                                                            <div class="border-bottom subtitulos_panel">
                                                                <p class="mb-0 fw-600 text-primary fw-semibold text-shadow"><i class="fa-regular fa-water text-secondary text-4 "></i> Balance de Líquidos General. (Detalle)
                                                                    <span class="ms-3 text-2 text-danger fw-semibold fst-italic" id="filtro-aplicado-2">... <i class="fa-sharp fa-regular fa-filter fa-beat-fade" style="--fa-animation-duration: 2s;--fa-animation-iteration-count: 5;"></i> <span id="filtro-aplicado-detalle-2">Filtro: Todos los registros del servicio activo.</span> </span>

                                                                </p>
                                                            </div>
                                                        </div>

                                                        <div class="form-group col-12 ">

                                                            <!-- Tabla de Registros -->
                                                            <div class="table-responsive export-table tableBalanceGeneral-table">
                                                                <table id="tableBalanceGeneral" class="tableBalanceGeneral table table-bordered text-nowrap table-hover  key-buttons border-bottom w-100">
                                                                    <thead class="">

                                                                        <tr>

                                                                            <th class="border-bottom-0 fw-semibold text-center ">Fecha Registro</th>

                                                                            <th colspan="11" class="border-bottom-0 fw-semibold text-center ">Ingresos</th>
                                                                            <th colspan="11" class="border-bottom-0 fw-semibold text-center ">Egresos</th>

                                                                            <th class="border-bottom-0 fw-semibold text-center ">Usuario Registró</th>


                                                                        </tr>

                                                                        <tr>

                                                                            <th class="border-bottom-0 fw-semibold text-center "></th>

                                                                            <!-- Ingresos -->
                                                                            <th class="border-bottom-0 fw-semibold text-center ">Oral (ml)</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center ">Solución I.V. (ml)</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center ">Sangre (ml)</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center ">Plasma (ml)</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center ">Sonda (ml)</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center ">Reposición (ml)</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center ">NTP (ml)</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center ">Aminas (ml)</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center ">Trat. Quimio (ml)</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center ">Otros Ingresos (ml)</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center ">Observaciones Ingresos</th>
                                                                            <!-- Egresos -->
                                                                            <th class="border-bottom-0 fw-semibold text-center ">Orina (ml)</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center ">Evacuación (gr)</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center ">Vomito(ml)</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center ">Hemorragia (ml)</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center ">Succión (ml)</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center ">Canalización (ml)</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center ">Perdidas Insensibles (ml)</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center ">Sonda Orogastrica (ml)</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center ">Pen Rosse (ml)</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center ">Otros Egresos (ml)</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center ">Observaciones Egresos</th>


                                                                            <th class="border-bottom-0 fw-semibold text-center "></th>

                                                                        </tr>



                                                                    </thead>

                                                                    <colgroup>
                                                                        <col span="1">
                                                                        <col span="11" style="background-color: #f9fff5ff">
                                                                        <col span="11" style="background-color: #ffefefff ">
                                                                        <col span="1">

                                                                    </colgroup>

                                                                    <tbody id="balance_general">


                                                                        <!-- <tr>
                                                                            <td class="border-bottom-0 fw-semibold text-center">1</td>
                                                                            <td class="border-bottom-0 fw-semibold text-center">2</td>
                                                                            <td class="border-bottom-0 fw-semibold text-center">3</td>
                                                                            <td class="border-bottom-0 fw-semibold text-center">4</td>
                                                                            <td class="border-bottom-0 fw-semibold text-center">5</td>
                                                                            <td class="border-bottom-0 fw-semibold text-center">6</td>
                                                                            <td class="border-bottom-0 fw-semibold text-center">7</td>
                                                                            <td class="border-bottom-0 fw-semibold text-center">8</td>
                                                                            <td class="border-bottom-0 fw-semibold text-center">1</td>
                                                                            <td class="border-bottom-0 fw-semibold text-center">2</td>
                                                                            <td class="border-bottom-0 fw-semibold text-center">3</td>
                                                                            <td class="border-bottom-0 fw-semibold text-center">4</td>
                                                                            <td class="border-bottom-0 fw-semibold text-center">5</td>
                                                                            <td class="border-bottom-0 fw-semibold text-center">6</td>
                                                                            <td class="border-bottom-0 fw-semibold text-center">7</td>
                                                                            <td class="border-bottom-0 fw-semibold text-center">8</td>
                                                                            <td class="border-bottom-0 fw-semibold text-center">1</td>
                                                                            <td class="border-bottom-0 fw-semibold text-center">2</td>
                                                                            <td class="border-bottom-0 fw-semibold text-center">3</td>
                                                                            <td class="border-bottom-0 fw-semibold text-center">4</td>
                                                                            <td class="border-bottom-0 fw-semibold text-center">5</td>
                                                                            <td class="border-bottom-0 fw-semibold text-center">6</td>
                                                                            <td class="border-bottom-0 fw-semibold text-center">7</td>
                                                                            <td class="border-bottom-0 fw-semibold text-center">8</td>
                                                                        </tr> -->

                                                                    </tbody>


                                                                </table>
                                                            </div>
                                                            <!-- Fin Tabla de Registros -->

                                                        </div>

                                                    </div>

                                                </div>

                                                <!-- TAB HISTORIA CLINICA  -->
                                                <div id="historiaclinica" class="tab-pane" role="tabpanel">

                                                    <div class="form-group row">

                                                        <div class="form-group col-12 ">
                                                            <h2 class="card-title text-3 fecha-actualizacion"> Última Actualización de Datos: <?= $data['fecha_act_data']; ?> </h2>
                                                        </div>

                                                        <!-- Subtitulos Historia Clínica <i class="fa-regular fa-notes-medical"></i> -->
                                                        <div class="form-group col-12 mt-2 ">
                                                            <div class="border-bottom subtitulos_panel">
                                                                <p class="mb-0 fw-600 text-primary fw-semibold text-shadow"><i class="fa-regular fa-notes-medical text-secondary text-4 "></i> Historia Clínica.</p>
                                                            </div>
                                                        </div>

                                                        <div class="form-group col-12 ">

                                                            <!-- Tabla de Registros -->
                                                            <div class="table-responsive export-table">
                                                                <table id="tableHistoriaClinica" class="table table-bordered text-nowrap table-striped table-hover key-buttons border-bottom w-100">
                                                                    <thead>
                                                                        <tr>
                                                                            <th class="border-bottom-0 fw-semibold text-center">Fecha Registro</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center">Usuario Registró</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center">Historia Clínica</th>
                                                                        </tr>
                                                                    </thead>
                                                                </table>
                                                            </div>
                                                            <!-- Fin Tabla de Registros -->

                                                        </div>

                                                    </div>

                                                </div>

                                                <!-- TAB NOTAS DE EVOLUCIÓN  -->
                                                <div id="notas" class="tab-pane" role="tabpanel">

                                                    <div class="form-group row">

                                                        <div class="form-group col-12 ">
                                                            <h2 class="card-title text-3 fecha-actualizacion"> Última Actualización de Datos: <?= $data['fecha_act_data']; ?> </h2>
                                                        </div>

                                                        <!-- Subtitulos Notas de Evolución <i class="fa-regular fa-notes-medical"></i> -->
                                                        <div class="form-group col-12 mt-2 ">
                                                            <div class="border-bottom subtitulos_panel">
                                                                <p class="mb-0 fw-600 text-primary fw-semibold text-shadow"><i class="fa-regular fa-notes-medical text-secondary text-4 "></i> Notas de Evolución.</p>
                                                            </div>
                                                        </div>

                                                        <div class="form-group col-12 ">

                                                            <!-- Tabla de Registros -->
                                                            <div class="table-responsive export-table">
                                                                <table id="tableNotas" class="table table-bordered text-nowrap table-striped table-hover key-buttons border-bottom w-100">
                                                                    <thead>
                                                                        <tr>
                                                                            <th class="border-bottom-0 fw-semibold text-center">Fecha Registro</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center">Usuario Registró</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center">Notas Médicas</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center">Diagnóstico</th>
                                                                        </tr>
                                                                    </thead>
                                                                </table>
                                                            </div>
                                                            <!-- Fin Tabla de Registros -->



                                                        </div>

                                                    </div>

                                                </div>

                                                <!-- TAB INDICACIONES MEDICAS  -->
                                                <div id="indicaciones" class="tab-pane" role="tabpanel">

                                                    <div class="form-group row">

                                                        <div class="form-group col-12 ">
                                                            <h2 class="card-title text-3 fecha-actualizacion"> Última Actualización de Datos: <?= $data['fecha_act_data']; ?> </h2>
                                                        </div>

                                                        <!-- Subtitulos Indicaciones Médicas <i class="fa-regular fa-pills fa-fw text-secondary text-4"></i>  <i class="fa-regular fa-syringe fa-fw text-secondary text-4"></i>-->
                                                        <div class="form-group col-12 mt-2 ">
                                                            <div class="border-bottom subtitulos_panel">
                                                                <p class="mb-0 fw-600 text-primary fw-semibold text-shadow"><i class="fa-regular fa-pills text-secondary text-4 "></i> <i class="fa-regular fa-syringe fa-fw text-secondary text-4"></i> Indicaciones Médicas.</p>
                                                            </div>
                                                        </div>

                                                        <div class="form-group col-12 ">

                                                            <!-- Tabla de Registros -->
                                                            <div class="table-responsive export-table">
                                                                <table id="tableIndicaciones" class="table table-bordered text-nowrap table-striped table-hover key-buttons border-bottom w-100">
                                                                    <thead>
                                                                        <tr>
                                                                            <th class="border-bottom-0 fw-semibold text-center">Fecha Registro</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center">Usuario Registró </th>
                                                                            <th class="border-bottom-0 fw-semibold text-center">Indicaciones</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center">Diagnóstico</th>
                                                                        </tr>
                                                                    </thead>
                                                                </table>
                                                            </div>
                                                            <!-- Fin Tabla de Registros -->



                                                        </div>

                                                    </div>

                                                </div>

                                                <!-- TAB PACS  -->
                                                <div id="pacs" class="tab-pane" role="tabpanel">

                                                    <div class="form-group row">

                                                        <div class="form-group col-12 ">
                                                            <h2 class="card-title text-3 fecha-actualizacion"> Última Actualización de Datos: <?= $data['fecha_act_data']; ?> </h2>
                                                        </div>

                                                        <!-- Subtitulos PACS <i class="fa-regular fa-pills fa-fw text-secondary text-4"></i>  <i class="fa-regular fa-syringe fa-fw text-secondary text-4"></i>-->
                                                        <div class="form-group col-12 mt-2 ">
                                                            <div class="border-bottom subtitulos_panel">
                                                                <p class="mb-0 fw-600 text-primary fw-semibold text-shadow"><i class="fa-regular fa-x-ray text-secondary text-4 "></i> Imagenes PACS.</p>
                                                            </div>
                                                        </div>

                                                        <div class="form-group col-12 ">

                                                            <!-- Tabla de Registros -->
                                                            <div class="table-responsive export-table">
                                                                <table id="tablePacs" class="table table-bordered text-nowrap table-striped table-hover key-buttons border-bottom w-100">
                                                                    <thead>
                                                                        <tr>
                                                                            <th class="border-bottom-0 fw-semibold text-center">Opciones</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center">Fecha Registro</th>
                                                                            <th class="border-bottom-0 fw-semibold text-center">Estudio </th>
                                                                            <th class="border-bottom-0 fw-semibold text-center">Usuario Registró </th>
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

                                    </div>
                                </section>


                            </div>

                        </div>

                    </div>


                </div>
                <!-- Fin Lista -->


            </section>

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

<!-- ECHART JS -->
<script src="<?= assets(); ?>/vendor/echarts/dist/echarts.js?v=<?= version(); ?>"></script>
<script src="<?= assets(); ?>/vendor/echarts/i18n/langES.js?v=<?= version(); ?>"></script>


<!-- Footer Admin 02 -->
<?php require_once("Template/footer_02.php"); ?>