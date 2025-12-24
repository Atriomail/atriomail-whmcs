<?php

namespace ModulesGarden\Servers\Atriomail\Core\UI\Widget\Forms;

use ModulesGarden\Servers\Atriomail\Core\UI\Interfaces\AjaxElementInterface;
use ModulesGarden\Servers\Atriomail\Core\UI\Interfaces\FormInterface;

/**
 * BaseForm controler
 *
 * @author Sławomir Miśkowicz <slawomir@modulesgarden.com>
 */
class BaseAutoSaveFormExtSections extends BaseStandaloneForm implements AjaxElementInterface, FormInterface
{
    protected $id = 'baseAutoSaveFormExtSections';
    protected $name = 'baseAutoSaveFormExtSections';

}
