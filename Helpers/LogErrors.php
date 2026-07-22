<?php

/**
 * Funcion para instanciar la clase \Monolog\Logger para llevar el control de errores del sistema.
 * 
 */
function getLoggerSystem()
{
    static $loggerInstance = null;

    if ($loggerInstance !== null) {
        return $loggerInstance;
    }

    try {
        $loggerInstance = new \Monolog\Logger(LOG_CHANNEL);
        $path = LOG_PATH . "/" . date('Ymd') . '.log';
        $loggerInstance->pushHandler(new \Monolog\Handler\StreamHandler($path, \Monolog\Logger::DEBUG));
        $loggerInstance->pushHandler(new \Monolog\Handler\FirePHPHandler());
        return $loggerInstance;
    } catch (\Throwable $th) {
    }
}
