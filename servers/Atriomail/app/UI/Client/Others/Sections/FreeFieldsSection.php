<?php

namespace ModulesGarden\Servers\Atriomail\App\UI\Client\Others\Sections;

use ModulesGarden\Servers\Atriomail\Core\UI\Interfaces\AdminArea;
use ModulesGarden\Servers\Atriomail\Core\UI\Interfaces\ClientArea;
use ModulesGarden\Servers\Atriomail\Core\UI\Widget\Forms\Sections\BaseSection;

/**
 * Class FreeFieldsSection
 * User: Nessandro
 * Date: 2019-09-20
 * Time: 12:44
 */
class FreeFieldsSection extends BaseSection implements ClientArea, AdminArea
{
    protected $id = 'freeFieldsSection';
    protected $name = 'freeFieldsSection';
}
