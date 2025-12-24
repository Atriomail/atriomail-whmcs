<?php

namespace ModulesGarden\Servers\Atriomail\Core\UI\ResponseTemplates;

use \ModulesGarden\Servers\Atriomail\Core\UI\Interfaces\ResponseInterface;

/**
 *  Ajax Html Data Response
 */
class HtmlDataJsonResponse extends Response implements ResponseInterface
{
    protected $dataType = 'htmlData';
}
