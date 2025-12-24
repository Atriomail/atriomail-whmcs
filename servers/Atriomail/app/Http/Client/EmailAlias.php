<?php

namespace ModulesGarden\Servers\Atriomail\App\Http\Client;

use ModulesGarden\Servers\Atriomail\Core\Helper;
use ModulesGarden\Servers\Atriomail\Core\UI\Traits\WhmcsParams;
use ModulesGarden\Servers\Atriomail\Core\Http\AbstractClientController;
use ModulesGarden\Servers\Atriomail\App\UI\Client\EmailAlias\Pages\EmailAliasDescription;


class EmailAlias extends AbstractClientController
{
    use WhmcsParams;

    public function index()
    {
        return Helper\view()
            ->addElement(EmailAliasDescription::class)
            ->addElement(\ModulesGarden\Servers\Atriomail\App\UI\Client\EmailAlias\Pages\EmailAlias::class);
    }
}
