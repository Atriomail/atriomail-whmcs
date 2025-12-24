<?php

namespace ModulesGarden\Servers\Atriomail\Core\Http;

/**
 * Description of AbstractController
 *
 * @author Rafał Ossowski <rafal.os@modulesgarden.com>
 */
class AbstractController
{
    use \ModulesGarden\Servers\Atriomail\Core\Traits\OutputBuffer;
    use \ModulesGarden\Servers\Atriomail\Core\Traits\IsAdmin;
    use \ModulesGarden\Servers\Atriomail\Core\UI\Traits\RequestObjectHandler;

    public function __construct()
    {
        $this->loadRequestObj();
    }
}
