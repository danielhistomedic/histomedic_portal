<?php

require_once('vendor/autoload.php');

//==================================================================
// [ Zona Horaria ]
date_default_timezone_set('America/Mexico_City');

//==================================================================
// [ Entorno y Detección Automática ]
$_host = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? '';
// Normalizar: quitar puerto si lo hay (ej. localhost:8080)
$_hostClean = explode(':', $_host)[0];

$isLocalhost = in_array($_hostClean, ['localhost', '127.0.0.1']);
$isProduccion = !$isLocalhost;

// Protocolo real del request
$_scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
// URL base dinámica = protocolo + host exacto que usó el navegador
$_baseUrlDynamic = $_scheme . '://' . $_host;

if ($isLocalhost) {
    // -------------------------------------------------------
    // Entorno: DESARROLLO (Local)
    // -------------------------------------------------------
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    define('BASE_URL', 'http://localhost/histomedic_portal');
    define('DB_HOST', 'histomedic.mx');

    // Conexion Admin
    define('DB_HOST_ADMIN', 'histomedic.mx');
    define('DB_NAME_ADMIN', 'mirtheda_admin');
    define('DB_PORT_ADMIN', '3306');
    define('DB_USER_ADMIN', 'mirtheda_root');
    define('DB_PASSWORD_ADMIN', 'Bsapmd2cKb*5');

    define('DB_PORT', '3306');
    define('ENVIRONMENT', 'development');

} else {
    // -------------------------------------------------------
    // Entorno: PRODUCCIÓN — portal.histomedic.mx
    // -------------------------------------------------------
    ini_set('display_errors', 0);
    ini_set('display_startup_errors', 0);
    error_reporting(0);

    define('BASE_URL', $_baseUrlDynamic);
    define('DB_HOST', 'localhost');

    // Conexion Admin
    define('DB_HOST_ADMIN', 'localhost');
    define('DB_NAME_ADMIN', 'mirtheda_admin');
    define('DB_PORT_ADMIN', '3306');
    define('DB_USER_ADMIN', 'mirtheda_root');
    define('DB_PASSWORD_ADMIN', 'Bsapmd2cKb*5');

    define('DB_PORT', '3306');
    define('ENVIRONMENT', 'production');
}

const URL_SITIO = "https://histomedic.mx";
const DB_CHARSET = "charset=utf8";

//==================================================================
// [ Delimitadores decimal y millar Ej. 24,1989.00 ]
const SPD = ".";
const SPM = ",";
const SMONEY = "$";

//==================================================================
// [ LOGGER ]
const LOG_CHANNEL = "histomedic";
const LOG_PATH = "Log";

//==================================================================
// [ Datos envio de correo ]
const NOMBRE_REMITENTE = "HISTOMEDIC";
const EMAIL_REMITENTE = "notificaciones@histomedic.mx";

const NOMBRE_EMPRESA = "HISTOMEDIC";
const DOMICILIO_EMPRESA = "";
const DOMICILIO_EMPRESA_2 = "";

const WEB_EMPRESA = "https://histomedic.mx";
const NOMBRE_SISTEMA = "Sistema de Gestión Hospitalaria HistoMedic 1.0";
define('WEB_LOGIN', BASE_URL . "/login");

const TELEMPRESA = "7714145162";
const EMAIL_EMPRESA = "contacto@histomedic.mx";

//==================================================================
// [ Otras Constantes ]
// PREFIJO_SESSION es diferente por entorno para evitar que cookies/sesiones
// de producción se filtren a desarrollo y provoquen redirecciones cruzadas.
define('PREFIJO_SESSION', $isLocalhost ? 'HI_PORT_DEV_141836' : 'HI_PORT_141836');

//==================================================================
// [ ssl ]
const KEY_TOKEN_USER = "&14/Gistro*18)==";
const KEY_TOKEN = "&14/Tistro*18)==";
const KEY_LOGIN = "&25/Nistro*46)==";
const KEY_LOGIN_REGISTRO = "&25/Tistro*46)==";
const KEY = "&25/Bistro*46)==";
const METHODENCRIPT = "AES-128-ECB";
