<?php

namespace ModulesGarden\Servers\Atriomail\Core\UI\Widget\Others;

use ModulesGarden\Servers\Atriomail\Core\UI\Builder\BaseContainer;

/**
 * ModuleDescription
 *
 * @author Sławomir Miśkowicz <slawomir@modulesgarden.com>
 */
class ModuleDescription extends BaseContainer
{
    use \ModulesGarden\Servers\Atriomail\Core\UI\Traits\Description;

    protected $name = 'moduleDescription';
    protected $id = 'moduleDescription';
    protected $title = 'moduleDescription';
    protected $class = ['info'];
}
