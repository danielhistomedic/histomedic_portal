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
                    <h2 class="card-title"><?= $data['page_card_title']; ?> <i title="Info" style="cursor:pointer;" class="text-primary fa-light fa-circle-question" data-bs-toggle="collapse" data-bs-target="#collapseInfo" aria-expanded="false" aria-controls="collapseInfo"></i></h2>
                    <div class="collapse mt-1" id="collapseInfo">
                        <span class=" text-tertiary fw-normal"><?= $data['page_card_description']; ?></span>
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

                    <div class="btn-group flex-wrap" role="group" aria-label="Basic example">
                        <button style="" class="btn btn-outline-primary  <?= $disabled = ($data['permisosMod']['c']) ? '' : 'disabled'; ?>" type="button" id="btnCreate" data-animation="fadeInDown" title="Nuevo Registro"><i class="fa-regular fa-user-plus fa-lg"></i> Nuevo</button>
                        <button style="" class="btn btn-outline-primary  active btnReturnList " type="button" id="btnHistorial" data-animation="fadeInRight" title="Historial de Registros."><i class="fa-regular fa-bars-staggered fa-lg"></i> Historial</button>
                    </div>

                    <!-- Lista -->
                    <div class="" id="panel_lista_registros">

                        <div class="row">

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
                                                <th class="border-bottom-0 fw-semibold text-center">Fecha</th>
                                                <th class="border-bottom-0 fw-semibold text-center">Cliente</th>
                                                <th class="border-bottom-0 fw-semibold text-center">CLUES</th>
                                                <th class="border-bottom-0 fw-semibold text-center">Estatus Licencia</th>
                                                <th class="border-bottom-0 fw-semibold text-center">Tipo Licencia</th>
                                                <th class="border-bottom-0 fw-semibold text-center">Clave Licencia</th>
                                                <th class="border-bottom-0 fw-semibold text-center">Datos Fiscales</th>
                                                <th class="border-bottom-0 fw-semibold text-center">Datos Contacto</th>
                                                <th class="border-bottom-0 fw-semibold text-center">WA Activado</th>
                                                <th class="border-bottom-0 fw-semibold text-center">WA Url Imagen</th>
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
                                        <p class="mb-0 fw-600 text-primary fw-semibold"><i class="fa-regular fa-pencil text-secondary text-4"></i> Datos a Registrar/Editar.</p>
                                    </div>
                                </div>
                                <!-- Fin Subtitulos Editar Datos -->


                                <!-- <div class="form-group col-12 col-sm-6 col-xl-4">
                                    <label class="control-label">Sucursal:</label>
                                    <div class="">
                                        <select data-plugin-selectTwo class="form-control populate select2 custom-select" id="comboSucursal" name="sucursal_id" style="width: 100%" data-plugin-options='{ "language": "es", "placeholder": "Seleccione una opción", "minimumResultsForSearch": "Infinity" }' required="">
                                        </select>
                                        <div class="invalid-feedback">Valor requerido.</div>
                                    </div>
                                </div> -->

                                <div class="form-group  col-12 col-sm-6 col-xl-4">
                                    <label for="nombre_cliente" class="control-label">Nombre Cliente:</label>
                                    <input class="form-control btn-square" id="nombre_cliente" name="nombre_cliente" type="text" placeholder="Ingrese Nombre Cliente" required="">
                                    <div class="invalid-feedback">Valor requerido.</div>
                                </div>

                                <div class="form-group  col-12 col-sm-6 col-xl-4">
                                    <label for="clues" class="control-label">Nombre CLUES:</label>
                                    <input class="form-control btn-square" id="clues" name="clues" type="text" placeholder="Ingrese CLUES" required="">
                                    <div class="invalid-feedback">Valor requerido.</div>
                                </div>

                                <div class="form-group  col-12 col-sm-6 col-xl-4">
                                    <label for="clave_licencia" class="control-label">Clave Licencia:</label>
                                    <input class="form-control btn-square" id="clave_licencia" name="clave_licencia" type="text" placeholder="Indique Clave de Licencia" required="">
                                    <div class="invalid-feedback">Valor requerido.</div>
                                </div>

                                <div class="form-group  col-12 col-sm-6 col-xl-4">
                                    <label for="estatus_licencia" class="control-label">Estatus Licencia:</label>
                                    <input class="form-control btn-square" id="estatus_licencia" name="estatus_licencia" type="text" placeholder="Activo/Suspendido" required="">
                                    <div class="invalid-feedback">Valor requerido.</div>
                                </div>

                                <div class="form-group col-12 col-sm-6 col-xl-4">
                                    <label class="control-label" for="combo_tipo_licencia">Tipo Licencia:</label>
                                    <div class="">
                                        <select data-plugin-selectTwo class="form-control populate select2 custom-select" id="combo_tipo_licencia" name="tipo_licencia" style="width: 100%" data-plugin-options='{ "language": "es", "placeholder": "Seleccione una opción", "minimumResultsForSearch": "Infinity" }' required="">
                                            <option value="" selected="selected" disabled>Seleccione una opcion</option>
                                            <option value="Starter">Starter</option>
                                            <option value="Growth">Growth</option>
                                            <option value="Pro">Pro</option>
                                            <option value="Diamond">Diamond</option>
                                            <option value="Enterprise">Enterprise</option>
                                            <option value="Ultimate">Ultimate</option>
                                            <option value="Master">Master</option>
                                        </select>
                                        <div class="invalid-feedback">Valor requerido.</div>
                                    </div>
                                </div>

                                <div class="form-group col-12 ">
                                    <hr class="mt-2 mb-2">
                                </div>

                                <div class="form-group  col-12 col-sm-6">
                                    <label for="datos_fiscales" class="control-label">Datos Fiscales:</label>
                                    <textarea class="form-control btn-square" id="datos_fiscales" name="datos_fiscales" placeholder="Ingrese Datos Fiscales" required=""></textarea>
                                    <div class="invalid-feedback">Valor requerido.</div>
                                </div>

                                <div class="form-group  col-12 col-sm-6">
                                    <label for="datos_contacto" class="control-label">Datos de Contacto:</label>
                                    <textarea class="form-control btn-square" id="datos_contacto" name="datos_contacto" placeholder="Ingrese Datos de Contacto" required=""></textarea>
                                    <div class="invalid-feedback">Valor requerido.</div>
                                </div>

                                <div class="form-group col-12 ">
                                    <hr class="mt-2 mb-2">
                                </div>

                                <div class="form-group  col-12 col-sm-6 col-xl-4">
                                    <label for="permite_uso_WA" class="control-label">Estatus Uso de WhatsApp:</label>
                                    <input class="form-control btn-square" id="permite_uso_WA" name="permite_uso_WA" type="text" placeholder="Activo/Suspendido" required="">
                                    <div class="invalid-feedback">Valor requerido.</div>
                                </div>

                                <div class="form-group  col-12 col-sm-6 col-xl-4">
                                    <label for="url_imagen_WA" class="control-label">Url Imagen de WhatApp:</label>
                                    <input class="form-control btn-square" id="url_imagen_WA" name="url_imagen_WA" type="text" placeholder="Indique Url Imagen de WhatApp" required="">
                                    <div class="invalid-feedback">Valor requerido.</div>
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

                                    <div class="form-group col-12 col-sm-6 col-lg-4 col-xxl-3 pt-3">
                                        <label class="control-label ">Nombre Cliente:</label>
                                        <p class="mt-0 text-secondary" id="nombre_cliente_read"><i class="fa-light fa-brake-warning"></i> No Registrado</p>
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-lg-4 col-xxl-3 pt-3">
                                        <label class="control-label ">CLUES:</label>
                                        <p class="mt-0 text-secondary" id="clues_read"><i class="fa-light fa-brake-warning"></i> No Registrado</p>
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-lg-4 col-xxl-3 pt-3">
                                        <label class="control-label ">Estatus Licencia:</label>
                                        <p class="mt-0 text-secondary" id="estatus_licencia_read"><i class="fa-light fa-brake-warning"></i> No Registrado</p>
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-lg-4 col-xxl-3 pt-3">
                                        <label class="control-label ">Tipo Licencia:</label>
                                        <p class="mt-0 text-secondary" id="tipo_licencia_read"><i class="fa-light fa-brake-warning"></i> No Registrado</p>
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-lg-4 col-xxl-3 pt-3">
                                        <label class="control-label ">Clave Licencia:</label>
                                        <p class="mt-0 text-secondary" id="clave_licencia_read"><i class="fa-light fa-brake-warning"></i> No Registrado</p>
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-lg-4 col-xxl-3 pt-3">
                                        <label class="control-label ">Datos Fiscales:</label>
                                        <p class="mt-0 text-secondary" id="datos_fiscales_read"><i class="fa-light fa-brake-warning"></i> No Registrado</p>
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-lg-4 col-xxl-3 pt-3">
                                        <label class="control-label ">Datos Contacto:</label>
                                        <p class="mt-0 text-secondary" id="datos_contacto_read"><i class="fa-light fa-brake-warning"></i> No Registrado</p>
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-lg-4 col-xxl-3 pt-3">
                                        <label class="control-label ">Url Imagen WA:</label>
                                        <p class="mt-0 text-secondary" id="url_imagen_WA_read"><i class="fa-light fa-brake-warning"></i> No Registrado</p>
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-lg-4 col-xxl-3 pt-3">
                                        <label class="control-label ">Permite Uso de WA:</label>
                                        <p class="mt-0 text-secondary" id="permite_uso_WA_read"><i class="fa-light fa-brake-warning"></i> No Registrado</p>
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

                                        <div class="form-group col-12 col-sm-6 col-lg-3 col-xxl-2 pt-3">
                                            <label class="control-label ">Fecha de Registro:</label>
                                            <p class="mt-0 text-secondary" id="fechaRegistro_read"><i class="fa-light fa-brake-warning"></i> No Registrado</p>
                                        </div>

                                        <div class="form-group col-12 col-sm-6 col-lg-3 col-xxl-2">
                                            <label class="control-label ">Usuario Registró:</label>
                                            <p class="mt-0 text-secondary" id="usuarioRegistro_read"><i class="fa-light fa-brake-warning"></i> No Registrado</p>
                                        </div>

                                    </div>

                                </div>

                            </div>
                            <!-- Fin Datos Generales y de Contacto -->

                            <div class="form-group col-12 mb-0">
                                <div class="d-flex justify-content-start align-items-center d-flex-pacientes-inicio">
                                    <button class="btn btn-secondary hvr-float-shadow <?= $disabled = ($data['permisosMod']['u']) ? '' : 'disabled'; ?>" type="submit" id="btnEditar">
                                        <i class="fa-regular fa-floppy-disk-pen fa-fw fa-lg me-1"></i>Editar
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>
                    <!-- Fin Vista de Datos -->


                </div>
            </section>
        </div>


    </div>


    <!-- end: page -->
</section>
<!-- FIN CONTENIDO VISTA -->


<!-- Footer Admin 01 -->
<?php require_once("Template/footer_01.php"); ?>

<!-- Theme Custom -->


<!-- Footer Admin 02 -->
<?php require_once("Template/footer_02.php"); ?>