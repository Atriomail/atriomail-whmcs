<?php

namespace ModulesGarden\Servers\Atriomail\App\Http\Client;

use ModulesGarden\Servers\Atriomail\Core\Http\AbstractClientController;
use ModulesGarden\Servers\Atriomail\Core\Helper;

class Webmail extends AbstractClientController
{
    public function index()
    {
        $link = (new \ModulesGarden\Servers\Atriomail\Core\Configuration\Data)->webmailUrl;

        return Helper\redirectByUrl($link, []);
    }

}