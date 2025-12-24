<?php

namespace ModulesGarden\Servers\Atriomail\App\Http\Actions;

use \ModulesGarden\Servers\Atriomail\Core\App\Controllers\Instances\AddonController;

/**
 * Class MetaData
 *
 * @author <slawomir@modulesgarden.com>
 */
class MetaData extends AddonController
{
    public function execute($params = null)
    {
        return [
            'DisplayName'    => 'Atriomail',
            'RequiresServer' => true,
        ];
    }
}
