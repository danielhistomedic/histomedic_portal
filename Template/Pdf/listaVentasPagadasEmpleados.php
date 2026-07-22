<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recibo de Cobro</title>

    <!-- BOOTSTRAP CSS -->
    <!-- <link href="http://localhost/amores/Assets/plugins/bootstrap-5.1.3-dist/css/bootstrap.min.css" rel="stylesheet" /> -->

    <!-- MDB -->
    <!-- <link href="http://localhost/amores/Assets/plugins/MDB5-3.9.0/css/mdb.min.css" rel="stylesheet" /> -->

    <!-- STYLE CSS -->
    <!-- <link href="http://localhost/amores/Assets/css/style.css" rel="stylesheet" /> -->

    <style>
        .border {
            border: solid 1px #ccc;
        }

        .border-bottom {
            border-bottom: 1px solid #ccc;
        }

        .pos-r {
            position: relative;
        }

        table {
            width: 100%;
        }

        table td,
        table th {
            font-size: 10px;
        }

        h4 {
            margin: 0;
        }

        h3 {
            margin: 0;
        }

        h5 {
            margin: 0;
        }

        h6 {
            margin: 0;
        }

        p {
            margin: 0;
        }

        .m-0 {
            margin: 0;
        }

        .text-start {
            text-align: left;
        }

        .text-end {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }


        .text-lowercase {
            text-transform: lowercase;
        }

        .text-uppercase {
            text-transform: uppercase;
        }

        .text-capitalize {
            text-transform: capitalize;
        }

        .text-color-primary {
            color: #7e002e;
        }

        .text-color-secondary {
            color: #1baba2;
        }

        .text-color-orange {
            color: #fb6b25;
        }

        .text-color-red {
            color: #d80024;
        }

        .text-color-success {
            color: #09ad95;
        }

        .tbl-base {
            border: .5px solid #c7c7c7;
            border-radius: 5px;
            padding: 5px;
        }

        .tbl-base-totales {
            border: .5px solid #c7c7c7;
            padding: 5px;
            border-radius: 0 5px;
        }

        .border-titulo {
            border-bottom: 1px solid #7e002e;
        }

        .border {
            border: 1px solid #f8f9fa;
        }

        .bg-light {
            background-color: #f8f9fa;
        }

        .bg-green {
            background-color: #09ad95;
        }

        .head-center {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .tbl-detalle-ingresos {
            border-collapse: collapse;
            border-radius: 5px;
            border: .5px solid #c7c7c7;

        }

        .tbl-detalle-ingresos thead th {
            padding: 5px;
            background-color: #7e002e;
            color: #fff;

        }

        .tbl-detalle-ingresos tbody td {
            padding: 5px;
            border-bottom: 0.5px solid #c7c7c7;
        }

        .tbl-detalle-anteriores {
            border-collapse: collapse;
            border-radius: 5px;
            border: .5px solid #c7c7c7;

        }

        .tbl-detalle-anteriores thead th {
            padding: 5px;
            background-color: #6259ca;
            color: #fff;

        }

        .tbl-detalle-anteriores tbody td {
            padding: 5px;
            border-bottom: 0.5px solid #c7c7c7;
        }



        .align-baseline {
            vertical-align: baseline;
        }

        .align-top {
            vertical-align: top;
        }

        .align-middle {
            vertical-align: middle;
        }

        .align-bottom {
            vertical-align: bottom;
        }

        .align-text-bottom {
            vertical-align: text-bottom;
        }

        .m-auto {
            margin: auto;
        }

        .mt-auto,
        .my-auto {
            margin-top: auto;
        }

        .me-auto,
        .mx-auto {
            margin-right: auto;
        }

        .mb-auto,
        .my-auto {
            margin-bottom: auto;
        }

        .ms-auto,
        .mx-auto {
            margin-left: auto;
        }

        .fw-light {
            font-weight: 300;
        }

        .fw-normal {
            font-weight: 400;
        }

        .fw-600 {
            font-weight: 600;
        }

        .fw-semibold {
            font-weight: 500;
        }

        .fw-bold {
            font-weight: 700;
        }

        .font-italic {
            font-style: italic;
        }

        .wdMain {
            width: 93%;
        }

        .wd100 {
            width: 100%;
        }

        .wd95 {
            width: 95%;
        }

        .wd90 {
            width: 90%;
        }

        .wd80 {
            width: 80%;
        }

        .wd70 {
            width: 70%;
        }

        .wd65 {
            width: 65%;
        }

        .wd60 {
            width: 60%;
        }

        .wd55 {
            width: 55%;
        }

        .wd50 {
            width: 50%;
        }

        .wd45 {
            width: 45%;
        }

        .wd40 {
            width: 40%;
        }

        .wd34 {
            width: 34%;
        }

        .wd30 {
            width: 30%;
        }

        .wd25 {
            width: 25%;
        }

        .wd20 {
            width: 20%;
        }

        .wd16 {
            width: 16%;
        }

        .wd15 {
            width: 15%;
        }

        .wd12 {
            width: 12%;
        }


        .wd10 {
            width: 10%;
        }

        .wd8 {
            width: 8%;
        }

        .fs-8 {
            font-size: 8px;
        }

        .fs-9 {
            font-size: 9px;
        }

        .fs-10 {
            font-size: 10px;
        }

        .fs-11 {
            font-size: 11px;
        }

        .fs-12 {
            font-size: 12px;
        }

        .fs-13 {
            font-size: 13px;
        }

        .fs-14 {
            font-size: 14px;
        }

        .fs-15 {
            font-size: 15px;
        }

        .fs-16 {
            font-size: 16px;
        }

        .fs-17 {
            font-size: 17px;
        }

        .fs-18 {
            font-size: 18px;
        }

        .fs-19 {
            font-size: 19px;
        }

        .fs-20 {
            font-size: 20px;
        }

        .text-bold {
            font-weight: bold;
        }



        .mt-0 {
            margin-top: 0;
        }

        .mt-1 {
            margin-top: 4px;
        }

        .mt-2 {
            margin-top: 8px;
        }

        .mt-3 {
            margin-top: 16px;
        }

        .mt-4 {
            margin-top: 24px;
        }

        .mt-5 {
            margin-top: 48px;
        }


        .ms-0 {
            margin-left: 0;
        }

        .ms-1 {
            margin-left: 4px;
        }

        .ms-2 {
            margin-left: 8px;
        }

        .ms-3 {
            margin-left: 16px;
        }

        .ms-4 {
            margin-left: 24px;
        }

        .ms-5 {
            margin-left: 48px;
        }


        .me-0 {
            margin-right: 0;
        }

        .me-1 {
            margin-right: 4px;
        }

        .me-2 {
            margin-right: 8px;
        }

        .me-3 {
            margin-right: 16px;
        }

        .me-4 {
            margin-right: 24px;
        }

        .me-5 {
            margin-right: 48px;
        }


        .mb-0 {
            margin-bottom: 0;
        }

        .mb-1 {
            margin-bottom: 4px;
        }

        .mb-2 {
            margin-bottom: 8px;
        }

        .mb-3 {
            margin-bottom: 16px;
        }

        .mb-4 {
            margin-bottom: 24px;
        }

        .mb-5 {
            margin-bottom: 48px;
        }


        .pt-0 {
            padding-top: 0;
        }

        .pt-1 {
            padding-top: 4px;
        }

        .pt-2 {
            padding-top: 8px;
        }

        .pt-3 {
            padding-top: 16px;
        }

        .pt-4 {
            padding-top: 24px;
        }

        .pt-5 {
            padding-top: 48px;
        }

        .pe-0 {
            padding-right: 0;
        }

        .pe-1 {
            padding-right: 4px;
        }

        .pe-2 {
            padding-right: 8px;
        }

        .pe-3 {
            padding-right: 16px;
        }

        .pe-4 {
            padding-right: 24px;
        }

        .pe-5 {
            padding-right: 48px;
        }

        .pe-6 {
            padding-right: 96px;
        }

        .pe-7 {
            padding-right: 192px;
        }

        .pe-8 {
            padding-right: 384px;
        }

        .pb-0 {
            padding-bottom: 0;
        }

        .pb-1 {
            padding-bottom: 4px;
        }

        .pb-2 {
            padding-bottom: 8px;
        }

        .pb-3 {
            padding-bottom: 16px;
        }

        .pb-4 {
            padding-bottom: 24px;
        }

        .pb-5 {
            padding-bottom: 48px;
        }

        .ps-0 {
            padding-left: 0;
        }

        .ps-1 {
            padding-left: 4px;
        }

        .ps-2 {
            padding-left: 8px;
        }

        .ps-3 {
            padding-left: 16px;
        }

        .ps-4 {
            padding-left: 24px;
        }

        .ps-5 {
            padding-left: 48px;

        }

        .badge {
            padding: 2px 4px;
            border: 1px solid #000;
        }

        .badge-success {
            background-color: #c7f5d9;
            color: #0b4121
        }

        .badge-warning {
            background-color: #ffebc2;
            color: #453008;
        }
    </style>


    <style>
        #footer {
            padding-top: 5px 0;
            border-top: .5px solid #ffc109;
            width: 100%;
        }

        #footer .fila td {
            text-align: center;
            width: 100%;
        }

        #footer .fila td span {
            font-size: 10px;
            /* color: #f5a; */
        }
    </style>




</head>

<body>

    <!-- <page> -->


    <!-- <page_header>
          $data['detalle'] = $arrListaCuentas;
            $data['filtro'] = $filtro;
    </page_header> -->

    <table class="tbl-header" style="padding-bottom:12px;">
        <tbody>
            <tr>
                <td class="align-middle text-center" style="width:15%;">
                    <img src="<?= assets(); ?>/images/brand/logo_main-2.png" alt="Logo" style="width: 80px;">
                </td>
                <td class="align-middle text-start" style="width:85%;margin-bottom:10px;">
                    <h1 class="mb-0 fs-18"><?= NOMBRE_EMPRESA; ?></h1>
                    <h3 class="mb-0 fs-16">DISTRIBUIDOR AUTORIZADO</h3>
                </td>
            </tr>
        </tbody>
    </table>

    <div class="wd100 border-titulo"></div>
    <div class="text-center wd100" style="padding-bottom:12px;">

        <h3 class="fs-16">REPORTE DE VENTAS INSTALADAS</h3>
        <h4 class="fs-13">COMISIONISTAS / SUBDISTRIBUIDORES </h4>

    </div>
    <div class="wd100 border-titulo"></div>

    <table class="mt-2 tbl-base bg-light" style="">
        <tbody>
            <tr>
                <td class=" fs-12 text-color-primary" style="width:20%; padding-left:6px; padding-bottom:6px; padding-top:6px;"><strong>PERIODO DE CORTE:</strong> </td>
                <td class="fs-12" style="width:80%; padding-left:6px; padding-bottom:6px; padding-top:6px;">DEL <strong><?= formatDate($data['filtro']['fecha_ini']);  ?></strong> AL <strong><?= formatDate($data['filtro']['fecha_final']); ?></strong></td>
            </tr>
        </tbody>
    </table>

    <table class="mt-2 tbl-base bg-light" style="">
        <tbody>
            <tr>
                <td class=" fs-12 text-color-primary" style="width:20%; padding-left:6px; padding-bottom:6px; padding-top:6px;"><strong>TOTAL COMISIONES:</strong> </td>
                <td class="fs-12" style="width:80%; padding-left:6px; padding-bottom:6px; padding-top:6px;"><strong><?= formatMoney($data['filtro']['pagado_vivp']); ?></strong> </td>
            </tr>
        </tbody>
    </table>

    <table class="mt-2 tbl-base bg-light">
        <tbody>
            <tr>
                <td class="wd100 text-start " style="padding-left:6px;padding-bottom:6px; padding-top:6px;">
                    <h4 class="fs-15 mb-2 text-color-primary"> <span class="text-uppercase"><strong>RESUMEN</strong></span></h4>
                    <table>
                        <tbody>

                            <table style="width:100%">
                                <tr>
                                    <td style="width:30%">
                                        <p class="fs-12 mb-2"><span><strong>NOMBRE:</strong></span></p>
                                    </td>
                                    <td colspan="3" style="width:70%">
                                        <p class="fs-12 mb-2" style="margin-top:2px;"><span><?= $data['filtro']['empleado']; ?></span></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width:30%">
                                        <p class="fs-12 mb-2"><span><strong>VENTAS GENERADAS:</strong></span></p>
                                    </td>
                                    <td style="width:20%">
                                        <p class="fs-12 mb-2" style="margin-top:2px;"><span><?= $data['estadistica'][0]['total_ventas_generadas']; ?></span></p>
                                    </td>

                                    <td tyle="width:30%">
                                        <p class="fs-12 mb-2"><span><strong>RGU GENERADOS:</strong></span></p>
                                    </td>
                                    <td tyle="width:20%">
                                        <p class="fs-12 mb-2" style="margin-top:2px;"><span><?= $data['estadistica'][0]['total_rgu_generados']; ?></span></p>
                                    </td>

                                </tr>
                                <tr>

                                    <td style="width:30%">
                                        <p class="fs-12 mb-2"><span><strong>VENTAS COMPLETADAS:</strong></span></p>
                                    </td>

                                    <td style="width:20%">
                                        <p class="fs-12 mb-2" style="margin-top:2px;"><span><?= $data['estadistica'][0]['total_ventas_completadas']; ?></span></p>
                                    </td>

                                    <td tyle="width:30%">
                                        <p class="fs-12 mb-2"><span><strong>RGU COMPLETADOS:</strong></span></p>
                                    </td>
                                    <td tyle="width:20%">
                                        <p class="fs-12 mb-2" style="margin-top:2px;"><span><?= $data['estadistica'][0]['total_rgu_completados']; ?></span></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width:30%">
                                        <p class="fs-12 mb-2"><span><strong>% EFICACIA:</strong></span></p>
                                    </td>
                                    <td colspan="3" style="width:70%">
                                        <p class="fs-12 mb-2" style="margin-top:2px;"><span><?= $data['estadistica'][0]['eficacia']; ?></span></p>
                                    </td>
                                </tr>
                            </table>




                        </tbody>
                    </table>

                </td>
            </tr>
        </tbody>
    </table>





    <div class="mt-3 text-left wd100">
        <h4 class="fs-13">DETALLE DE VENTAS INSTALADAS</h4>
    </div>

    <table class="tbl-detalle-ingresos mt-2">

        <thead>
            <tr>
                <th class="align-middle text-center fs-11" style="width: 12%; border-radius: 0 0 0 0;">CUENTA</th>
                <th class="align-middle text-center fs-11" style="width: 12%; border-radius: 0 0 0 0;">FECHA VENTA</th>
                <th class="align-middle text-center fs-11" style="width: 12%; border-radius: 0 0 0 0;">CIUDAD</th>
                <th class="align-middle text-center fs-11" style="width: 12%; border-radius: 0 0 0 0;">FECHA INSTALACION</th>
                <th class="align-middle text-center fs-11" style="width: 20%; border-radius: 0 0 0 0;">PRODUCTO</th>
                <th class="align-middle text-center fs-11" style="width: 8%; border-radius: 0 0 0 0;">RGU</th>
                <th class="align-middle text-center fs-11" style="width: 12%; border-radius: 0 0 0 0;">RENTA</th>
                <th class="align-middle text-center fs-11" style="width: 12%; border-radius: 0 0 0 0;">COMISION</th>
            </tr>
        </thead>
        <tbody>

            <?php
            $itera = $data['detalle'];
            for ($i = 0; $i < count($itera); $i++) { ?>

                <tr>
                    <td class="align-middle text-center fs-11" style="width: 12%; border-radius: 0 0 0 0;"><?= $itera[$i]['cuenta']; ?></td>
                    <td class="align-middle text-center fs-11" style="width: 12%; border-radius: 0 0 0 0;"><?= $itera[$i]['fecha_venta']; ?></td>
                    <td class="align-middle text-center fs-11" style="width: 12%; border-radius: 0 0 0 0;"><?= $itera[$i]['ciudad']; ?></td>
                    <td class="align-middle text-center fs-11" style="width: 12%; border-radius: 0 0 0 0;"><?= $itera[$i]['fecha_instalacion']; ?></td>
                    <td class="align-middle text-center fs-11" style="width: 20%; border-radius: 0 0 0 0;"><?= $itera[$i]['producto']; ?></td>
                    <td class="align-middle text-center fs-11" style="width: 8%; border-radius: 0 0 0 0;"><?= $itera[$i]['rgu']; ?></td>
                    <td class="align-middle text-end fs-11 me-2" style="width: 12%; border-radius: 0 0 0 0;"><?= formatMoney($itera[$i]['renta']); ?></td>
                    <td class="align-middle text-end fs-11 me-2" style="width: 12%; border-radius: 0 0 0 0;"><?= formatMoney($itera[$i]['comision_primer_pago']); ?></td>

                </tr>


            <?php } ?>

        </tbody>
    </table>





    <page_footer>
        <table id="footer">
            <tr class="fila">
                <td style="width: 100%;">
                    <p class="text-color-primary">Información Confidencial - MEGACOM</p>
                    <p class="m-0">Este reporte es de carácter informativo para Comisionistas y/o Subdistribuidores</p>
                    <p class="m-0">Se expide para fines de control complementario al control personal que lleva cada Comisionista y/o Subdistribuidor</p>
                </td>
            </tr>
        </table>
    </page_footer>

    <!-- </page> -->
</body>

</html>