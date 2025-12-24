<?php

namespace ModulesGarden\Servers\Atriomail\Core\UI\ResponseTemplates;

use \ModulesGarden\Servers\Atriomail\Core\UI\Interfaces\ResponseInterface;

/**
 * Ajax Raw Data Json Response
 */
class RawDataJsonResponse extends Response implements ResponseInterface
{
    protected $dataType = 'rawData';
}
