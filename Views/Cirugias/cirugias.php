<!-- Header Admin 01 -->
<?php require_once("Template/header_01.php"); ?>

<!-- Theme Custom CSS -->


<!-- Header Admin 01 -->
<?php require_once("Template/header_02.php"); ?>



<style>
    #calendar {
        margin: 0 auto;
    }
</style>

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

                    <!-- <?= $disabled = ($data['permisosMod']['c']) ? '' : 'disabled'; ?> -->
                    <div class="btn-group flex-wrap" role="group" aria-label="Basic example">
                        <button style="" class="btn btn-outline-primary  " type="button" id="btnCreate" data-animation="fadeInDown" title="Nuevo Registro"><i class="fa-regular fa-circle-plus fa-lg"></i> Ver Calendario /Programar Cirugía</button>
                        <button style="" class="btn btn-outline-primary  active btnReturnList " type="button" id="btnHistorial" data-animation="fadeInRight" title="Historial de Registros."><i class="fa-regular fa-bars-staggered fa-lg"></i> Historial</button>
                    </div>

                    <!-- Lista -->
                    <div class="" id="panel_lista_registros">

                        <div class="row ">

                            <!-- Subtitulos Lista de Roles Registrados -->
                            <div class="form-group col-12 mt-4">
                                <div class="border-bottom subtitulos_panel">
                                    <p class="mb-0 fw-600 text-primary fw-semibold"><i class="fa-regular fa-bars-staggered text-secondary text-4"></i> Lista de Registros.</p>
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
                                                <th class="border-bottom-0 fw-semibold text-center">Estatus</th>
                                                <th class="border-bottom-0 fw-semibold text-center">Folio O.I.</th>
                                                <th class="border-bottom-0 fw-semibold text-center">Quirofano</th>
                                                <th class="border-bottom-0 fw-semibold text-center">Fecha/Hora</th>
                                                <th class="border-bottom-0 fw-semibold text-center">Duracion Est.</th>
                                                <th class="border-bottom-0 fw-semibold text-center">Cirugia/Procedimiento</th>
                                                <th class="border-bottom-0 fw-semibold text-center">Cirujano Programado</th>
                                                <th class="border-bottom-0 fw-semibold text-center">Paciente</th>
                                                <th class="border-bottom-0 fw-semibold text-center">Requerimientos Especiales</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                                <!-- Fin Tabla de Registros -->



                            </div>

                        </div>

                    </div>
                    <!-- Fin Lista -->

                    <!-- Crear/Editar Datos -->
                    <div class="" id="panel_crear_editar" style="display: none;">

                        <form class="theme-form needs-validation position-relative" id="formRecords" novalidate="">

                            <div class="row m-t-10">

                                <!-- Subtitulos Editar Datos -->
                                <div class="form-group col-12 mt-4">
                                    <div class="border-bottom subtitulos_panel">
                                        <p class="mb-0 fw-600 text-primary fw-semibold"><i class="fa-regular fa-pencil text-secondary text-4"></i> Calendario de Cirugías Programadas.</p>
                                    </div>
                                </div>
                                <!-- Fin Subtitulos Editar Datos -->


                                <!-- Calendario -->
                                <div class="form-group col-12 mt-0">
                                    <input type="hidden" name="quirofano_id" id="quirofano_id" value="">
                                    <label class="control-label text-secondary" for="quirofano_id">Seleccione Día y Hora de las disponibles:</label>
                                    <section class="card">
                                        <div class="card-body border p-0">
                                            <div class="row">
                                                <div class="col">
                                                    <div id="calendar"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </section>
                                </div>

                            </div>


                            <div id="registrar_cirugia" class="row m-t-10 <?= $disabled = ($data['permisosMod']['c']) ? '' : 'd-none'; ?>">

                                <!-- Subtitulos Editar Datos -->
                                <div class="form-group col-12 mt-4">
                                    <div class="border-bottom subtitulos_panel">
                                        <p class="mb-0 fw-600 text-primary fw-semibold"><i class="fa-regular fa-pencil text-secondary text-4"></i> Datos a Registrar/Editar.</p>
                                    </div>
                                </div>
                                <!-- Fin Subtitulos Editar Datos -->


                                <div class="form-group col-12 col-sm-4 col-xl-3">
                                    <label class="control-label text-secondary" for="fecha_cirugia">Fecha:</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fa-light fa-calendar-alt fa-lg fa-fw"></i>
                                        </span>
                                        <input type="text" id="fecha_cirugia" name="fecha_cirugia" placeholder="99/99/9999" class="form-control inputDateMask disabled " required="" readonly>
                                        <div class="invalid-feedback">Valor requerido.</div>
                                    </div>
                                </div>

                                <div class="form-group col-12 col-sm-4 col-xl-3">
                                    <label class="control-label text-secondary" for="fecha_cirugia_hora_ini">Hora Inicia:</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fa-light fa-clock fa-lg fa-fw"></i>
                                        </span>
                                        <input type="text" id="fecha_cirugia_hora_ini" name="fecha_cirugia_hora_ini" class="form-control inputDateMaskTime disabled" placeholder="99:99" required="" readonly>
                                        <div class="invalid-feedback">Valor requerido.</div>
                                    </div>
                                </div>

                                <div class="form-group col-12 col-sm-4 col-xl-3">
                                    <label class="control-label text-secondary" for="fecha_cirugia_hora_fin">Hora Termina:</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fa-light fa-clock fa-lg fa-fw"></i>
                                        </span>
                                        <input type="text" id="fecha_cirugia_hora_fin" name="fecha_cirugia_hora_fin" class="form-control inputDateMaskTime disabled" placeholder="99:99" required="" readonly>
                                        <div class="invalid-feedback">Valor requerido.</div>
                                    </div>
                                </div>

                                <!-- <i class="fa-solid fa-hourglass-clock"></i> -->
                                <div class="form-group col-12 col-sm-4 col-xl-3">
                                    <label class="control-label text-secondary" for="duracion_cirugia">Duración: </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fa-light fa-hourglass-clock fa-lg fa-fw"></i>
                                        </span>
                                        <input type="text" id="duracion_cirugia" name="duracion_cirugia" class="form-control disabled" placeholder="" required="" readonly>
                                        <div class="invalid-feedback">Valor requerido.</div>
                                    </div>
                                </div>


                                <div class="form-group col-12 col-sm-6 col-xl-4 ">
                                    <label class="control-label text-secondary" for="comboQuirofanos">Seleccione Quirófano:</label>
                                    <div class="">
                                        <select data-plugin-selectTwo class="form-control populate select2 custom-select " id="comboQuirofanos" name="icvequirofano" style="width: 100%" data-plugin-options='{ "language": "es", "placeholder": "Seleccione una opción",  "disabled": true }' required="">
                                        </select>
                                        <div class="invalid-feedback">Valor requerido.</div>
                                    </div>
                                </div>

                                <div class="form-group col-12 col-sm-6 col-xl-8">
                                    <label class="control-label text-secondary" for="cirugia">Nombre del Procedimiento: </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fa-light fa-scalpel-line-dashed fa-lg fa-fw"></i>
                                        </span>
                                        <input type="text" id="cirugia" name="cirugia" class="form-control" placeholder="" required="">
                                        <div class="invalid-feedback">Valor requerido.</div>
                                    </div>
                                </div>


                                <!-- <i class="fa-regular fa-scalpel-line-dashed"></i> -->

                                <div class="form-group col-12 ">
                                    <hr class="mt-2 mb-2">
                                </div>


                                <div class="form-group col-12 " id="accordion">

                                    <div class="row">

                                        <div class="form-group mb-1 col-12 col-lg-6 position-relative">

                                            <input type="hidden" name="paciente_id" id="paciente_id" value="">
                                            <label class="control-label text-secondary" for="fecha">Seleccione Paciente:</label>
                                            <div class="input-group">
                                                <span class="input-group-text">
                                                    <i class="fa-regular fa-clipboard-user fa-lg fa-fw"></i>
                                                </span>
                                                <input type="text" name="paciente" id="paciente" class="form-control" placeholder="Ingrese Nombre de Paciente" required="">
                                                <button type="button" class="toggle m-0 btn btn-danger ms-2 hvr-shadow 
                                            hvr-shutter-out-horizontal hvr-shutter-out-horizontal-danger" id="btnLimpiarPaciente" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Quitar Paciente Seleccionado."><i class="fa-sharp fa-solid fa-broom-wide fa-fw fa-lg"></i> </button>
                                                <button type="button" class="toggle m-0 btn btn-info ms-2 hvr-shadow 
                                            hvr-shutter-out-horizontal hvr-shutter-out-horizontal-secondary" id="btnAgregarPaciente" data-bs-toggle="collapse" data-bs-parent="#accordion" data-bs-target="#collapse1One" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Agregar Paciente."><i class="icon-collapse-plus fa-sharp fa-solid fa-plus fa-fw fa-lg"></i> <i class="icon-collapse-minus fa-regular fa-minus fa-fw fa-lg d-none"></i> </button>
                                                <div class="invalid-feedback">Valor requerido.</div>
                                                <div class="w-100" id="datos-paciente-seleccionado">
                                                    <!-- <div class="mb-0 w-100 alert alert-info alert-dismissible fade show d-flex flex-column justify-content-center align-items-start" role="alert">
                                                    <span>Nombre: <strong>DANILU PEREZ MORLET</strong></span>
                                                    <span>Fecha Nac.: <strong>13/02/20005</strong></span>
                                                    <span>Edad: <strong>19 años y3 meses</strong></span>
                                                    <span>Expediente: <strong>00-00005</strong></span>
                                                    <button type="button" class="btn-close btnLimpiarPaciente" data-bs-dismiss="alert" aria-hidden="true" aria-label="Close"></button>
                                                </div> -->
                                                </div>
                                            </div>

                                            <div id="resultados-busqueda-paciente">

                                                <!-- <div class="table-responsive flex-fill p-2 position-absolute buscador-agenda border shadow">

                                                <button type="button" class="p-0 m-0 mb-1 btn btn-xs fs-12 cancelarBusqueda"> <i class="fs-12 fa-sharp fa-solid fa-xmark"></i> Cerrar</button>
                                                <table class="table table-responsive-md table-sm mb-0 table-striped table-hover cursor-pointer">
                                                    <tbody>
                                                        <tr class="">
                                                            <td class="text-center min-wd-150">
                                                                <button type="button" class="btn btn-xs btn-primary seleccionar-paciente" data-id="56"><i class="fa-sharp fa-solid fa-check"></i> Seleccionar</button>
                                                            </td>
                                                            <td class="min-wd-220 text-start fw-semibold">
                                                                MARTHA DANIELA PEREZ FLORES
                                                            </td>

                                                            <td class="text-center fw-semibold">13/01/2024</td>
                                                            <td class="text-center min-wd-150 text-center fw-semibold">10 años 6 meses</td>
                                                            <td class="text-center min-wd-100 text-center fw-semibold"> 001-00001</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-center min-wd-150">
                                                                <button type="button" class="btn btn-xs btn-primary seleccionar-paciente" data-id="57"><i class="fa-sharp fa-solid fa-check"></i> Seleccionar</button>
                                                            </td>
                                                            <td class="min-wd-220 text-start fw-semibold">
                                                                LUADANI PEREZ MORLET
                                                            </td>


                                                            <td class="text-center fw-semibold">13/01/2024</td>
                                                            <td class="text-center min-wd-150 text-center fw-semibold">20 años 2 meses</td>
                                                            <td class="text-center min-wd-100 text-center fw-semibold">001-00002</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-center min-wd-150 fw-semibold">
                                                                <button type="button" class="btn btn-xs btn-primary seleccionar-paciente" data-id="58"><i class="fa-sharp fa-solid fa-check"></i> Seleccionar</button>
                                                            </td>
                                                            <td class="min-wd-220 text-start fw-semibold">
                                                                DANILU PEREZ MORLET
                                                            </td>

                                                            <td class="text-center fw-semibold">13/01/2024</td>
                                                            <td class="text-center min-wd-150 text-center fw-semibold">18 años 1 meses</td>
                                                            <td class="text-center min-wd-100 text-center fw-semibold">001-00003</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div> -->
                                            </div>


                                        </div>

                                        <div id="collapse1One" class="collapse pt-2 ms-1 row" data-bs-parent="#accordion" id="nuevo-paciente">

                                            <div class="form-group ms-1 col-10 col-lg-5 col-xl-4 ">
                                                <label class="control-label text-info fs-12 fst-italic" for="nombre">Nombre:</label>
                                                <input class="form-control form-control-sm btn-square border-paciente-express form-data-paciente init_focus" id="nombre" name="nombre" type="text" placeholder="Ingrese Nombre">
                                                <div class="invalid-feedback mt-0">Valor requerido.</div>
                                            </div>

                                            <div class="form-group ms-1 col-10 col-lg-5 col-xl-4 pt-0">
                                                <label class="control-label text-info fs-12 fst-italic" for="paterno">Paterno:</label>
                                                <input class="form-control form-control-sm btn-square border-paciente-express form-data-paciente" id="paterno" name="paterno" type="text" placeholder="Ingrese Apellido Paterno">
                                                <div class="invalid-feedback mt-0">Valor requerido.</div>
                                            </div>

                                            <div class="form-group ms-1 col-10 col-lg-5 col-xl-4 pt-2">
                                                <label class="control-label text-info fs-12 fst-italic" for="materno">Materno:</label>
                                                <input class="form-control form-control-sm btn-square border-paciente-express form-data-paciente" id="materno" name="materno" type="text" placeholder="Ingrese Apellido Materno">
                                                <div class="invalid-feedback mt-0">Valor requerido.</div>
                                            </div>

                                            <div class="form-group ms-1 col-10 col-lg-5 col-xl-4 pt-2">
                                                <label for="fecha_nacimiento" class="control-label text-info fs-12 fst-italic">Fecha de Nacimiento:</label>
                                                <input autocomplete="off" class="form-control form-control-sm btn-square border-paciente-express form-data-paciente" type="date" id="fecha_nacimiento" placeholder="Ingrese Fecha de Nacimiento" name="fecha_nacimiento" placeholder="dd/mm/aaaa" value="">
                                                <div class="invalid-feedback mt-0">Valor requerido.</div>
                                            </div>

                                            <div class="form-group ms-1 col-10 col-lg-5 col-xl-4 pt-2 border-parent-custom-select">
                                                <label class="control-label text-info fs-12 fst-italic" for="sexo_id">Sexo:</label>
                                                <div class="">
                                                    <select data-plugin-selectTwo class="form-control form-control-sm populate select2 custom-select border-paciente-express-select2 form-data-paciente" id="comboSexo" name="sexo_id" style="width: 100%" data-plugin-options='{ "language": "es", "placeholder": "Seleccione una opción", "minimumResultsForSearch": "Infinity" }'>
                                                        <option value="" selected="selected" disabled>Seleccione una opcion</option>
                                                        <option value="2">FEMENINO</option>
                                                        <option value="1">MASCULINO</option>
                                                    </select>
                                                    <div class="invalid-feedback mt-0">Valor requerido.</div>
                                                </div>
                                            </div>

                                            <div class="form-group col-12 ">
                                                <hr class="mt-2 mb-2">
                                            </div>

                                        </div>

                                        <div class="form-group mb-1 col-12 col-lg-6 pt-2">
                                            <label class="control-label text-secondary" for="doctor_id">Medico:</label>
                                            <div class="">
                                                <select data-plugin-selectTwo class="form-control populate select2 custom-select" id="comboDoctores" name="doctor_id" style="width: 100%" data-plugin-options='{ "language": "es", "placeholder": "Seleccione una opción" }' required="">
                                                </select>
                                                <div class="invalid-feedback">Valor requerido.</div>
                                            </div>
                                        </div>

                                        <div class="form-group col-12 ">

                                        </div>

                                        <div class="form-group  mb-1 col-12 col-lg-6 pt-2">
                                            <label for="requerimientos_especiales" class="control-label text-secondary">Requerimientos Especiales:</label>
                                            <textarea class="form-control btn-square" id="requerimientos_especiales" name="requerimientos_especiales" placeholder="Torre, Ligasure, Guantes de Nitrilo, etc."></textarea>
                                            <div class="invalid-feedback">Valor requerido.</div>
                                        </div>

                                        <div class="form-group  mb-1 col-12 col-lg-6 pt-2">
                                            <label for="indicaciones_paciente" class="control-label text-secondary">Indicaciones para paciente:</label>
                                            <textarea class="form-control btn-square" id="indicaciones_paciente" name="indicaciones_paciente" placeholder="Ayuno, tiempo presentarse antes de la cirugía, etc. "></textarea>
                                            <div class="invalid-feedback">Valor requerido.</div>
                                        </div>

                                        <div class="form-group col-12 ">

                                        </div>

                                        <div class="form-group  mb-1 col-12 col-lg-6 pt-2">
                                            <label for="indicaciones_enfermeria" class="control-label text-secondary">Indicaciones de Ingreso para Enfermería (Llenado solo por Médico):</label>
                                            <textarea class="form-control btn-square" id="indicaciones_enfermeria" name="indicaciones_enfermeria" rows="6" placeholder="Soluciones, Medicamentos, Cuidados, etc."></textarea>
                                            <div class="invalid-feedback">Valor requerido.</div>
                                        </div>


                                    </div>
                                </div>


                                <div class="form-group col-12 ">
                                    <hr class="mt-2 mb-2">
                                </div>

                                <div class="form-group col-12 mb-0">
                                    <input type="hidden" name="id" id="record_id" value="">
                                    <button class="btn btn-secondary hvr-float-shadow <?php
                                                                                        if ($data['permisosMod']['c'] == 0 && $data['permisosMod']['u'] == 0) {
                                                                                            echo 'disabled';
                                                                                        } ?>" type="submit" id="btnGuardar">
                                        <i class="fa-regular fa-floppy-disk-pen fa-fw fa-lg me-1"></i>Guardar
                                    </button>
                                </div>

                            </div>

                        </form>

                        <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br>
                        <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br>


                    </div>
                    <!-- Fin Editar Datos -->


                    <!-- Vista de Datos -->
                    <div class="p-1" id="panel_vista_datos" style="display: none;">

                        <div class="row">

                            <!-- Datos de Registro -->
                            <div class="col-12 mb-3">

                                <!-- Subtitulos Editar Datos -->
                                <div class="form-group col-12 mt-4">
                                    <div class="border-bottom subtitulos_panel">
                                        <p class="mb-0 fw-600 text-primary fw-semibold"><i class="fa-regular fa-file-lines text-secondary text-4"></i> Datos de Registro Seleccionado.</p>
                                    </div>
                                </div>
                                <!-- Fin Subtitulos Editar Datos -->

                                <div class="row">

                                    <div class="form-group col-12 col-sm-6 col-lg-3 col-xxl-3 pt-3 ">
                                        <label class="control-label ">Estatus:</label>
                                        <p class="mt-0 text-secondary" id="cEstatus_read"><i class="fa-light fa-brake-warning"></i> No Registrado</p>
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-lg-3 col-xxl-3 ">
                                        <label class="control-label ">Folio O.I.: </label>
                                        <p class="mt-0 text-secondary" id="Id_read"><i class="fa-light fa-brake-warning"></i> No Registrado</p>
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-lg-6 col-xxl-6 ">
                                        <label class="control-label ">Quirófano: </label>
                                        <p class="mt-0 text-secondary" id="cdscquirofano_read"><i class="fa-light fa-brake-warning"></i> No Registrado</p>
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-lg-6 col-xxl-6 ">
                                        <label class="control-label ">Fecha/Hora: </label>
                                        <p class="mt-0 text-secondary" id="fchCita_read"><i class="fa-light fa-brake-warning"></i> No Registrado</p>
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-lg-6 col-xxl-6 ">
                                        <label class="control-label ">Duración Estimada (Hrs): </label>
                                        <p class="mt-0 text-secondary" id="duracion_read"><i class="fa-light fa-brake-warning"></i> No Registrado</p>
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-lg-6 col-xxl-6 ">
                                        <label class="control-label ">Cirugía/Procedimiento: </label>
                                        <p class="mt-0 text-secondary" id="cTipoIntervencion_read"><i class="fa-light fa-brake-warning"></i> No Registrado</p>
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-lg-6 col-xxl-6 ">
                                        <label class="control-label ">Medico Programado: </label>
                                        <p class="mt-0 text-secondary" id="Medico_Programado_read"><i class="fa-light fa-brake-warning"></i> No Registrado</p>
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-lg-6 col-xxl-6 ">
                                        <label class="control-label ">Paciente: </label>
                                        <p class="mt-0 text-secondary" id="Paciente_read"><i class="fa-light fa-brake-warning"></i> No Registrado</p>
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-lg-6 col-xxl-6 ">
                                        <label class="control-label ">Requerimientos Especiales: </label>
                                        <p class="mt-0 text-secondary" id="cRequerimientosAdicionales_read"><i class="fa-light fa-brake-warning"></i> No Registrado</p>
                                    </div>


                                    <div class="form-group pt-0 col-12 ">
                                        <hr class="mt-2 mb-2" style="height: 5px;">
                                    </div>

                                    <a class="form-group mostrar_mas_menos" style="text-decoration: underline;" data-bs-toggle="collapse" href="#collapseMostrarMasMenos" role="button" aria-expanded="false" aria-controls="collapseExample">
                                        <div id="mostrar_mas" class="">
                                            <span>Mostrar más</span><i class="ms-1 fa-light fa-angle-down"></i>
                                        </div>
                                        <div id="mostrar_menos" class="d-none">
                                            <span>Mostrar menos</span><i class="ms-1 fa-light fa-angle-up"></i>
                                        </div>
                                    </a>

                                    <div class="collapse row" id="collapseMostrarMasMenos">

                                        <div class="form-group col-12 col-sm-6 col-lg-4 col-xxl-3  pt-3">
                                            <label class="control-label ">Fecha de Registro:</label>
                                            <p class="mt-0 text-secondary" id="fechaRegistro_read"><i class="fa-light fa-brake-warning"></i> No Registrado</p>
                                        </div>

                                        <div class="form-group col-12 col-sm-6 col-lg-4 col-xxl-3 ">
                                            <label class="control-label ">Usuario Registró:</label>
                                            <p class="mt-0 text-secondary" id="usuarioRegistro_read"><i class="fa-light fa-brake-warning"></i> No Registrado</p>
                                        </div>

                                    </div>

                                </div>

                            </div>
                            <!-- Fin Datos Generales y de Contacto -->

                            <!-- <div class="form-group col-12 mb-0">
                                <div class="d-flex justify-content-start align-items-center d-flex-pacientes-inicio">
                                    <button class="btn btn-secondary hvr-float-shadow <?= $disabled = ($data['permisosMod']['u']) ? '' : 'disabled'; ?>" type="submit" id="btnEditar">
                                        <i class="fa-regular fa-floppy-disk-pen fa-fw fa-lg me-1"></i>Editar
                                    </button>
                                </div>
                            </div> -->

                        </div>
                    </div>
                    <!-- Fin Vista de Datos -->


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
<script>
    let ccvemedico_js = "<?= $data['usuario']['ccvemedico']; ?>";
    let rol_id_js = "<?= $data['usuario']['rol_id']; ?>";
</script>

<!-- Footer Admin 02 -->
<?php require_once("Template/footer_02.php"); ?>