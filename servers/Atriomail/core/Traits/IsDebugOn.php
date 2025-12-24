<?php

namespace ModulesGarden\Servers\Atriomail\Core\Traits;

use ModulesGarden\Servers\Atriomail\Core\App\Controllers\Instances\Addon\Config;
use ModulesGarden\Servers\Atriomail\Core\ServiceLocator;

/**
 * Description of IsDebugOn
 *
 * @author INBSX-37H
 */
trait IsDebugOn
{
    protected $isDebug = null;

    public function isDebugOn()
    {
        if ($this->isDebug === null) {
            $addon = ServiceLocator::call(Config::class);

            $this->isDebug = (bool)((int)$addon->getConfigValue('debug', "0"));
        }

        return $this->isDebug;
    }
}
