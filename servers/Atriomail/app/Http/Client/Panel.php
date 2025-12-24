<?php

namespace ModulesGarden\Servers\Atriomail\App\Http\Client;

use ModulesGarden\Servers\Atriomail\App\Libs\API\AtriomailApi;
use ModulesGarden\Servers\Atriomail\Core\Http\AbstractClientController;
use ModulesGarden\Servers\Atriomail\Core\Helper;

class Panel extends AbstractClientController
{
    public function index()
    {
        $serviceId = $this->request->get('id');
        $api       = new AtriomailApi();

        $response = $api->postmasterSSO($serviceId);

        return Helper\redirectByUrl($response->url, []);
    }

}