<?php

namespace ModulesGarden\Servers\Atriomail\App\Http\Actions;

use ModulesGarden\Servers\Atriomail\App\Helpers\Repositories\CustomFieldRepository;
use ModulesGarden\Servers\Atriomail\App\Libs\API\AtriomailApi;
use ModulesGarden\Servers\Atriomail\Core\App\Controllers\Instances\AddonController;
use ModulesGarden\Servers\Atriomail\Core\HandlerError\Exceptions\Exception;

/**
 *
 * Created by PhpStorm.
 * User: Tomasz Bielecki ( tomasz.bi@modulesgarden.com )
 * Date: 09.09.19
 * Time: 15:14
 * Class SuspendAccount
 */
class UnsuspendAccount extends AddonController
{

    public function execute($params = null)
    {
        $serviceId = $params['serviceid'];
        try {
            $api = new AtriomailApi();
            $api->enableDomain($serviceId);
        } catch (\Exception $ex) {
            /**
             * return some crit error
             */
            return $ex->getMessage();
        }

        return 'success';

    }
}
