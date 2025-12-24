<?php

namespace ModulesGarden\Servers\Atriomail\App\UI\Client\EmailAlias\Pages;

use ModulesGarden\Servers\Atriomail\Core\ServiceLocator;
use ModulesGarden\Servers\Atriomail\Core\UI\Builder\BaseContainer;
use ModulesGarden\Servers\Atriomail\Core\UI\Interfaces\ClientArea;

class EmailAliasDescription extends BaseContainer implements ClientArea
{
    protected $id = 'emailAliasDescription';
    protected $name = 'emailAliasDescription';
    protected $title = null;

    /**
     * load buttons
     */
    public function initContent()
    {
        $lang                                              = ServiceLocator::call('lang');
        $this->customTplVars['emailAliasDescriptionTitle'] = $lang->T('emailAliasDescription');
    }
}
