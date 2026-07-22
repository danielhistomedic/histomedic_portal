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

<style>
    /* Estilos CSS para la cama */
    .cama-hospital {
        height: 100px;
        border: 1px solid var(--bs-gray-500);
        position: relative;
        margin: 16px 0 6px 0;
    }

    .cabecera,
    .piecera {
        width: 100%;
        height: 20px;
        background-color: lightgray;
        position: absolute;
        left: 0;
    }

    .cabecera {
        top: 0;
    }

    .piecera {
        bottom: 0;
    }

    .barandal {
        width: 5px;
        height: 80px;
        background-color: gray;
        position: absolute;
        top: 20px;
    }

    .barandal-izquierdo {
        left: 0;
    }

    .barandal-derecho {
        right: 0;
    }

    .colchon {
        background-color: beige;
    }

    .asignacion-cama {
        position: absolute;
        z-index: 999;
        top: 20px;
        left: 12px;
        margin: 0;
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


                    <!-- Lista -->
                    <div class="" id="panel_lista_registros">

                        <div class="row ">

                            <?php

                            $arrServicios = $data['servicios_camas'];
                            for ($i = 0; $i < count($arrServicios); $i++) { ?>

                                <!-- Subtitulos Lista de Roles Registrados -->
                                <div class="form-group col-12 mt-4">
                                    <div class="border-bottom subtitulos_panel">
                                        <p class="mb-0 fw-600 text-primary fw-semibold text-shadow"><i class="fa-regular fa-bed-pulse text-secondary text-4"></i> SERVICIO DE <?= $arrServicios[$i]['cdscservicio']; ?>.</p>
                                    </div>
                                </div>
                                <!-- Fin Lista de Roles Registrados -->

                                <div class="row">

                                    <?php
                                    $arrCamas = $data['camas'];
                                    for ($j = 0; $j < count($arrCamas); $j++) {
                                        $ocupado = false;
                                    ?>

                                        <?php if ($arrServicios[$i]['cdscservicio'] == $arrCamas[$j]['cdscservicio']) { ?>

                                            <?php
                                            $ccveusuario = $data['ccveusuario'];
                                            $rol_id = $data['rol_id'];
                                            $arrIngresos = $data['ingresos'];
                                            for ($k = 0; $k < count($arrIngresos); $k++) {

                                                if ($arrIngresos[$k]['icvecama'] == $arrCamas[$j]['icvecama']) {
                                                    $ocupado = true; ?>

                                                    <div class="col-12 col-sm-4 col-xl-3 ">
                                                        <div class="cama-hospital colchon bg-danger">
                                                            <p class="asignacion-cama text-white">Ocupada</p>
                                                            <div class="cabecera ps-1 text-secondary"><?= $arrCamas[$j]['cdsccama']; ?></div>
                                                            <div class="piecera"></div>
                                                            <div class="barandal barandal-izquierdo"></div>
                                                            <div class="barandal barandal-derecho"></div>
                                                        </div>

                                                        <?php
                                                        $d_none = '';
                                                        if ($rol_id == 2) {
                                                            if ($arrIngresos[$k]['ccveMedicoGuardia'] != $ccveusuario) {
                                                                $d_none = 'd-none';
                                                            }
                                                        }   ?>

                                                        <!-- <i class="fa-regular fa-arrow-right-to-arc"></i> ccveusuario ccveMedicoGuardia -->
                                                        <p class="text-start m-0  text-secondary <?= $d_none ?>"><i class="fa-duotone fa-regular fa-user fa-lg fa-fw me-2 text-primary"></i> <span><?= $arrIngresos[$k]['paciente']; ?></span></p>
                                                        <p class="text-start m-0  text-secondary <?= $d_none ?>"><i class="fa-duotone fa-regular fa-user-doctor fa-lg fa-fw me-2 text-primary"></i> <?= $arrIngresos[$k]['medico_ingresa']; ?></p>
                                                        <p class="text-start m-0  text-secondary <?= $d_none ?>"><i class="fa-duotone fa-regular fa-arrow-right-to-arc fa-lg fa-fw me-2 text-primary"></i> <strong>Servicio:</strong> <?= formatDateHms($arrIngresos[$k]['fchHoraRecepcion']); ?></p>
                                                        <p class="text-start m-0  text-secondary <?= $d_none ?>"><i class="fa-duotone fa-regular fa-hourglass-end fa-lg fa-fw me-2 text-primary"></i> <strong>Servicio:</strong> <?= $arrIngresos[$k]['tiempo_ingresado']; ?></p>

                                                        <p class="text-start m-0  text-primary <?= $d_none ?>"><i class="fa-duotone fa-regular fa-arrow-right-to-arc fa-lg fa-fw me-2 text-primary"></i> <strong>Hosp./Clin.:</strong> <?= formatDateHms($arrIngresos[$k]['fchHoraRecepcion']); ?></p>
                                                        <p class="text-start m-0  text-primary <?= $d_none ?>"><i class="fa-duotone fa-regular fa-hourglass-end fa-lg fa-fw me-2 text-primary"></i> <strong>Hosp./Clin.:</strong> <?= $arrIngresos[$k]['tiempo_total_ingresado']; ?></p>

                                                        <div class="form-group mt-2 d-none">
                                                            <div class="d-flex justify-content-start align-items-center">
                                                                <button class="btn btn-secondary hvr-float-shadow text-2" type="submit">
                                                                    <i class="fa-regular fa-id-card-clip fa-fw fa-lg me-1"></i>Abrir Expediente
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>

                                                <?php break;
                                                }  ?>
                                            <?php

                                            } ?>

                                            <?php if ($ocupado == false) { ?>

                                                <div class="col-12 col-sm-4 col-xl-3 ">
                                                    <div class="cama-hospital colchon">
                                                        <p class="asignacion-cama text-success">Disponible</p>
                                                        <div class="cabecera ps-1 text-secondary"><?= $arrCamas[$j]['cdsccama']; ?></div>
                                                        <div class="piecera"></div>
                                                        <div class="barandal barandal-izquierdo"></div>
                                                        <div class="barandal barandal-derecho"></div>
                                                    </div>
                                                </div>

                                            <?php   }  ?>



                                        <?php } ?>

                                    <?php  }  ?>

                                </div>

                            <?php  }  ?>


                            <!-- Subtitulos Lista de Roles Registrados -->
                            <!-- <div class="form-group col-12 mt-4">
                                <div class="border-bottom subtitulos_panel">
                                    <p class="mb-0 fw-600 text-primary fw-semibold text-shadow"><i class="fa-regular fa-bed-pulse text-secondary text-4"></i> SERVICIO DE HOSPITALIZACION.</p>
                                </div>
                            </div> -->
                            <!-- Fin Lista de Roles Registrados -->

                            <!-- <div class="row">

                                <div class="col-12 col-sm-4 col-xl-3 ">
                                    <div class="cama-hospital colchon bg-danger">
                                        <p class="asignacion-cama text-white">Ocupada</p>
                                        <div class="cabecera ps-1 text-secondary">Habitación 201</div>
                                        <div class="piecera"></div>
                                        <div class="barandal barandal-izquierdo"></div>
                                        <div class="barandal barandal-derecho"></div>
                                    </div>
                                    <p class="text-start m-0  text-secondary"><i class="fa-duotone fa-regular fa-user fa-lg fa-fw me-2 text-primary"></i> <span>MARTHA ROBLES DE LA TORRE</span></p>
                                    <p class="text-start m-0  text-secondary"><i class="fa-duotone fa-regular fa-hourglass-end fa-lg fa-fw me-2 text-primary"></i> 2 dias 5 horas 23 min</p>
                                    <p class="text-start m-0  text-secondary"><i class="fa-duotone fa-regular fa-user-doctor fa-lg fa-fw me-2 text-primary"></i> DR. MISAEL ELEAZAR MARTINEZ GUERRERO</p>

                                    <div class="form-group mt-2">
                                        <div class="d-flex justify-content-start align-items-center">
                                            <button class="btn btn-secondary hvr-float-shadow text-2" type="submit">
                                                <i class="fa-regular fa-id-card-clip fa-fw fa-lg me-1"></i>Abrir Expediente
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-sm-4 col-xl-3 ">
                                    <div class="cama-hospital colchon">
                                        <p class="asignacion-cama text-success">Disponible</p>
                                        <div class="cabecera ps-1 text-secondary">Habitación 203</div>
                                        <div class="piecera"></div>
                                        <div class="barandal barandal-izquierdo"></div>
                                        <div class="barandal barandal-derecho"></div>
                                    </div>
                                </div>

                            </div> -->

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