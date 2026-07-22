<!-- Head Libs -->
<script src="<?= assets(); ?>/vendor/modernizr/modernizr.js"></script>

</head>

<body class="loading-active">
    <!-- HistoMedic Preloader -->
    <div id="preloader" class="preloader">
        <div class="preloader-content">
            <div class="preloader-logo-container">
                <img src="<?= assets(); ?>/img/logo_ni.png" alt="HistoMedic Logo" class="preloader-logo">
            </div>
            <div class="preloader-pulse">
                <svg class="ecg-svg" viewBox="0 0 100 30">
                    <path class="ecg-path" d="M0,15 L20,15 L25,5 L30,25 L35,10 L40,15 L60,15 L65,5 L70,25 L75,10 L80,15 L100,15" fill="none" stroke="var(--preloader-primary)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div>
            <span class="preloader-text">Cargando...</span>
        </div>
    </div>

    <section class="body">

        <!-- Header -->
        <?php require_once("Template/app_Header.php"); ?>

        <div class="inner-wrapper">

            <!-- Header Admin 01 -->
            <?php require_once("Template/aside.php"); ?>