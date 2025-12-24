<?php

namespace ModulesGarden\Servers\Atriomail\Core\Api;

use \ModulesGarden\Servers\Atriomail\Core\Api\AbstractApi\Curl\Request;
use \ModulesGarden\Servers\Atriomail\Core\DependencyInjection;

/**
 * Description of AbstractApi
 *
 * @author Rafał Ossowski <rafal.os@modulesgarden.com>
 */
class AbstractApi
{
    protected $token;
    protected $code;

    /**
     * @return Request
     */
    protected function getNewRequest()
    {
        return DependencyInjection::create(Request::class);
    }
}
