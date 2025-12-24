<?php

namespace ModulesGarden\Servers\Atriomail\Core\UI\Widget;

use ModulesGarden\Servers\Atriomail\Core\UI\Builder\BaseContainer;

class HookAdapter extends BaseContainer
{
    protected $name = 'hookAdapter';
    protected $data = [];
    protected $adaptId = '';

    public function adapt()
    {
        return $this->adaptId;
    }
}