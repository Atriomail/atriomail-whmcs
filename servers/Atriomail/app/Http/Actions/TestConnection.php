<?php

namespace ModulesGarden\Servers\Atriomail\App\Http\Actions;

use ModulesGarden\Servers\Atriomail\App\Libs\API\AtriomailApi;
use ModulesGarden\Servers\Atriomail\Core\App\Controllers\Instances\AddonController;


class TestConnection extends AddonController
{
    public function execute($params = null)
    {
        try {
            $api = new AtriomailApi($params['serveraccesshash'], $params['serverhostname']);

            $api->testConnection();
        } catch (\Exception $ex) {
            return ['error' => $ex->getMessage()];
        }

        return ['success' => true];

    }
}
