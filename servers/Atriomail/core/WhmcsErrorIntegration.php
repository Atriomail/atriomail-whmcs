<?php

if ( ! class_exists('\ModulesGarden\Servers\Atriomail\Core\HandlerError\WhmcsErrorManagerWrapper')) {
    require_once __DIR__ . DIRECTORY_SEPARATOR . 'HandlerError' . DIRECTORY_SEPARATOR . 'WhmcsErrorManagerWrapper.php';
}

\ModulesGarden\Servers\Atriomail\Core\HandlerError\WhmcsErrorManagerWrapper::setErrorManager($errMgmt);
