<?php

namespace ModulesGarden\Servers\Atriomail\Core\Traits;

use ModulesGarden\Servers\Atriomail\Core\ServiceLocator;

trait Lang
{
    /**
     * @var null|\ModulesGarden\Servers\Atriomail\Core\Lang\Lang
     */
    protected $lang = null;

    public function loadLang()
    {
        if ($this->lang === null) {
            $this->lang = ServiceLocator::call('lang');
        }
    }
}