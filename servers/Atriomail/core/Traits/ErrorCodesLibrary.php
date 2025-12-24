<?php

namespace ModulesGarden\Servers\Atriomail\Core\Traits;

use \ModulesGarden\Servers\Atriomail\Core\HandlerError\ErrorCodes\ErrorCodesLib;
use \ModulesGarden\Servers\Atriomail\Core\HandlerError\ErrorCodes\ErrorCodes;

trait ErrorCodesLibrary
{
    /**
     * @var ErrorCodesLib
     */
    protected $errorCodesCoreHandler = null;

    /**
     * @var ErrorCodesLib
     */
    protected $errorCodesAppHandler = null;

    public function loadErrorCodes()
    {
        if ($this->errorCodesCoreHandler === null) {
            $this->errorCodesCoreHandler = new ErrorCodesLib();
        }

        if ($this->errorCodesAppHandler === null) {
            $this->errorCodesAppHandler = new \ModulesGarden\Servers\Atriomail\App\Helpers\ErrorCodesLib();
        }
    }

    public function genErrorCode($code = null)
    {
        $this->loadErrorCodes();
        //todo check
        if(is_string($code))
        {
            return $code;
        }

        if ($this->errorCodesAppHandler->errorCodeExists($code[ErrorCodes::CODE])) {
            return $this->errorCodesAppHandler->getErrorMessageByCode($code[ErrorCodes::CODE]);
        }

        return $this->errorCodesCoreHandler->getErrorMessageByCode($code[ErrorCodes::CODE]);
    }
}
