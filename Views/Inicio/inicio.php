<!-- Header Admin 01 -->
<?php require_once("Template/header_01.php"); ?>

<!-- Theme Custom CSS -->


<!-- Header Admin 01 -->
<?php require_once("Template/header_02.php"); ?>


<!-- CONTENIDO DE VISTA -->
<section role="main" class="content-body fondo-inicio">
    <header class="page-header">
        <h2 class="text-3"><?= $data['page_form_title']; ?></h2>

        <div class="right-wrapper text-end">
            <ol class="breadcrumbs">
                <li>
                    <a href="<?= base_url() ?>/inicio">
                        <i class="bx bx-home-alt"></i>
                    </a>
                </li>

                <li>
                    <a href="<?= base_url() ?>/inicio">
                        <a href="<?= base_url() ?>/inicio">
                            <span>Inicio</span>
                        </a>
                    </a>
                </li>

                <li><span><?= $data['page_breadcrumb']; ?></span></li>

            </ol>
            <div class="sidebar-right-toggle" style="cursor: default;"> </div>
            <!-- <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fas fa-chevron-left"></i></a> -->
        </div>
    </header>


    <div class="row d-none">
        <div style="height: calc(100vh - 183px);" class="d-flex flex-column justify-content-center align-items-center">
            <div class="logo-wrapper logo-wrapper-custom text-center">
                <!-- filter: grayscale(35%);opacity: 0.85; -->
                <a href="#" class="logo_main"><img style="width: 95%;" class="img-fluid" src="<?= $data['url_logo'] ?>" alt=""></a>
            </div>
            <!-- <h2 class="mt-4 mb-1 text-center text-secondary" style="font-size: 18px; font-weight: 600;">CRM HISTOMEDIC</h2> -->
            <!-- <h5 class="text-center text-secondary fst-italic" style="font-size: 14px; font-weight: 300;">Versión <?= version(); ?> </h5> -->
        </div>
    </div>


    <!-- start: page -->
    <div class=" row">

        <div class="col-sm-12 col-md-6 col-lg-6 col-xl-3 mb-3">
            <?php if (
                ($data['permisos'][MOD_CENSO]['r'] ?? false)
            ) { ?>
                <a href="<?= base_url(); ?>/censo" class=" card-inicio">
                    <div class="card card-inicio ">
                        <div class="card-body text-center  btn-inicio p-3 rounded border">
                            <i class="fa-regular fa-bed-pulse text-primary fa-3x"></i>
                            <h6 class="fw-semibold text-4">Pacientes Ingresados</h6>
                            <p class="mb-0 text-secondary text-2">Consulta de Pacientes Ingresados (Censo).</p>
                        </div>
                    </div>
                </a>
            <?php }  ?>
        </div>
        <!-- <i class="fa-regular fa-file-invoice-dollar"></i> -->

        <div class="col-sm-12 col-md-6 col-lg-6 col-xl-3 mb-3">
            <?php if (
                ($data['permisos'][MOD_CIRUGIAS]['r'] ?? false)
            ) { ?>
                <a href="<?= base_url(); ?>/cirugias" class=" card-inicio">
                    <div class="card card-inicio ">
                        <div class="card-body text-center  btn-inicio p-3 rounded border">
                            <i class="fa-regular fa-calendar-clock text-primary fa-3x"></i>
                            <h6 class="fw-semibold text-4">Programación de Cirugias</h6>
                            <p class="mb-0 text-secondary text-2">Consulta y Registro de Programación de Cirugías.</p>
                        </div>
                    </div>
                </a>
            <?php }  ?>
        </div>


        <div class="col-sm-12 col-md-6 col-lg-6 col-xl-3 mb-3">
            <?php if (
                ($data['permisos'][MOD_EXPEDIENTE]['r'] ?? false)
            ) { ?>
                <a href="<?= base_url(); ?>/expediente" class=" card-inicio">
                    <div class="card card-inicio ">
                        <div class="card-body text-center  btn-inicio p-3 rounded border">
                            <i class="fa-regular fa-files-medical text-primary fa-3x"></i>
                            <h6 class="fw-semibold text-4">Expediente Clínico</h6>
                            <p class="mb-0 text-secondary text-2">Seguimiento de Expediente Clinico Pacientes Ingresados.</p>
                        </div>
                    </div>
                </a>
            <?php }  ?>
        </div>

        <!-- <i class="fa-regular fa-files-medical"></i> -->
        <div class="col-sm-12 col-md-6 col-lg-6 col-xl-3 mb-3">
            <?php if (
                ($data['permisos'][MOD_CUENTAS]['r'] ?? false)
            ) { ?>
                <a href="<?= base_url(); ?>/cuentas" class=" card-inicio">
                    <div class="card card-inicio ">
                        <div class="card-body text-center  btn-inicio p-3 rounded border">
                            <i class="fa-regular fa-file-invoice-dollar text-primary fa-3x"></i>
                            <h6 class="fw-semibold text-4">Estados de Cuenta</h6>
                            <p class="mb-0 text-secondary text-2">Consulta de Estados de Cuenta Pacientes Ingresados.</p>
                        </div>
                    </div>
                </a>
            <?php }  ?>
        </div>



    </div>


    <!-- end: page -->
</section>
<!-- FIN CONTENIDO VISTA -->


<!-- Footer Admin 01 -->
<?php require_once("Template/footer_01.php"); ?>

<!-- Theme Custom -->
<script src="<?= assets(); ?>/js/examples/examples.dashboard.js"></script>


<!-- Footer Admin 02 -->
<?php require_once("Template/footer_02.php"); ?>