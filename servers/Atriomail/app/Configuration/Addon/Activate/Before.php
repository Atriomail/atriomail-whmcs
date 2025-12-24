<?php

namespace ModulesGarden\Servers\Atriomail\App\Configuration\Addon\Activate;

/**
 * Runs before module activation actions
 *
 * @author Rafał Ossowski <rafal.os@modulesgarden.com>
 */
class Before extends \ModulesGarden\Servers\Atriomail\Core\Configuration\Addon\Activate\Before
{

    /**
     * @param  array  $params
     *
     * @return array
     */
    public function execute(array $params = [])
    {
        $return = parent::execute($params);

        return $return;
    }
}
