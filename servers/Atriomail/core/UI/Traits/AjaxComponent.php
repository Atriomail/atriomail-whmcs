<?php

namespace ModulesGarden\Servers\Atriomail\Core\UI\Traits;

/**
 * Ajax Components related functions
 *
 * @author Sławomir Miśkowicz <slawomir@modulesgarden.com>
 */
trait AjaxComponent
{
    public function isAjaxComponent()
    {
        return $this instanceof \ModulesGarden\Servers\Atriomail\Core\UI\Interfaces\AjaxElementInterface;
    }
}
