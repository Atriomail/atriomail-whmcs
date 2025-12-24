<?php

namespace ModulesGarden\Servers\Atriomail\App\Http\Client;

use ModulesGarden\Servers\Atriomail\Core\Helper;
use ModulesGarden\Servers\Atriomail\Core\UI\Traits\WhmcsParams;
use ModulesGarden\Servers\Atriomail\Core\Http\AbstractClientController;
use ModulesGarden\Servers\Atriomail\App\UI\Client\EmailAccount\Pages\EmailAccount as EmailAccountPage;
use ModulesGarden\Servers\Atriomail\App\UI\Client\EmailAccount\Pages\EmailAccountDescription;

class EmailAccount extends AbstractClientController
{
    use WhmcsParams;

    public function index()
    {
        return Helper\view()
            ->addElement(EmailAccountDescription::class)
            ->addElement(EmailAccountPage::class);
    }
}
