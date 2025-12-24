<?php

namespace ModulesGarden\Servers\Atriomail\Core\UI\ResponseTemplates;

use \ModulesGarden\Servers\Atriomail\Core\UI\Interfaces\ResponseInterface;

/**
 *  Ajax Json Data Response
 */
class DataJsonResponse extends Response implements ResponseInterface
{
    protected $dataType = 'data';
}
