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

                <div class="p-4 card-body loading-panel-showing">

                    <div class="loading-panel">
                        <div class="bounce-loader">
                            <div class="bounce1"></div>
                            <div class="bounce2"></div>
                            <div class="bounce3"></div>
                        </div>
                    </div>

                    <!-- <div class="row mb-3">
                        <div class="col-12">
                            <form class="theme-form needs-validation position-relative" name="formProducto" id="formProducto" novalidate="">

                                <div class="input-group">
                                    <input type="text" class="form-control" name="tutorial_filtro" id="tutorial_filtro" placeholder="Busqueda ..." required>
                                    <button type="submit" class="input-group-text btn btn-primary rounded-end"><i class="fa fa-search" aria-hidden="true"></i></button>
                                    <div class="invalid-feedback">Valor requerido.</div>
                                </div>
                            </form>

                        </div>
                    </div> -->


                    <div class="row mb-3">


                        <div class="col-12">


                            <div class="accordion accordion-lg shadow-sm" id="accordion5">

                                <div class="card card-default border">

                                    <div class="card-header">
                                        <h4 class="card-title m-0">
                                            <a class="accordion-toggle" data-bs-toggle="collapse" data-bs-parent="#accordion5" data-bs-target="#collapse5One">
                                                <i class="fa-solid fa-sliders fa-fw text-secondary me-1"></i> Opciones de Filtro
                                            </a>
                                        </h4>
                                    </div>

                                    <div id="collapse5One" class="collapse show" data-bs-parent="#accordion5">

                                        <div class="card-body">

                                            <div class="row mt-3">

                                                <div class="form-group col-12 col-md-4 ">
                                                    <label class="control-label" for="comboMenus">Descripcion:</label>
                                                    <form class="theme-form needs-validation position-relative" name="formProducto" id="formProducto" novalidate="">
                                                        <div class="input-group">
                                                            <input type="text" class="form-control" name="tutorial_filtro" id="tutorial_filtro" placeholder="Busqueda ..." required>
                                                            <button type="submit" class="input-group-text btn btn-primary rounded-end"><i class="fa fa-search" aria-hidden="true"></i></button>
                                                            <div class="invalid-feedback">Valor requerido.</div>
                                                        </div>
                                                    </form>
                                                </div>

                                                <div class="form-group col-12 col-md-4 pt-0">
                                                    <label class="control-label" for="comboMenus">Menu:</label>
                                                    <div class="d-flex" style="position:relative;">
                                                        <select data-plugin-selectTwo class="form-control populate  custom-select" id="comboMenus" name="comboMenus" style="width: 100%" data-plugin-options='{ "language": "es", "placeholder": "Seleccione una opción" }' required="">
                                                        </select>
                                                        <!-- <div class="invalid-feedback">Valor requerido.</div> -->
                                                        <button class="ms-1 btn btn-outline-primary btn-filtro m0-auto" type="button" id="btnAplicarFiltro_Menu">
                                                            <i class="fa-regular fa-filter fa-lg fa-fw"></i>
                                                        </button>
                                                    </div>
                                                </div>

                                                <div class="form-group col-12 col-md-4 pt-0">
                                                    <label class="control-label" for="comboMenus">Submenu:</label>
                                                    <div class="d-flex" style="position:relative;">
                                                        <select data-plugin-selectTwo class="form-control populate  custom-select" id="comboSubmenus" name="comboSubmenus" style="width: 100%" data-plugin-options='{ "language": "es", "placeholder": "Seleccione una opción" }' required="">
                                                        </select>
                                                        <button class="ms-1 btn btn-outline-primary btn-filtro m0-auto" type="button" id="btnAplicarFiltro_Submenu">
                                                            <i class="fa-regular fa-filter fa-lg fa-fw"></i>
                                                        </button>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>


                    <div class="row">

                        <div class="col-12">

                            <section class="card card-featured card-featured-secondary mb-4 shadow border">
                                <header class="card-header">
                                    <!-- <div class="card-actions">
                                        <a href="#" class="card-action card-action-toggle" data-card-toggle=""></a>
                                        <a href="#" class="card-action card-action-dismiss" data-card-dismiss=""></a>
                                    </div> -->
                                    <h2 class="card-title">Resultados de Busqueda</h2>
                                </header>
                                <div class="card-body">
                                    <div class="col-12" id="contents">

                                    </div>
                                </div>
                            </section>


                        </div>


                    </div>




                </div>

            </section>
        </div>
    </div>

</section>
<!-- FIN CONTENIDO VISTA -->


<!-- Footer Admin 01 -->
<?php require_once("Template/footer_01.php"); ?>

<!-- Footer Admin 02 -->
<?php require_once("Template/footer_02.php"); ?>