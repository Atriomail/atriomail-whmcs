<?php

namespace ModulesGarden\Servers\Atriomail\App\UI\Client\EmailAlias\Buttons;


use ModulesGarden\Servers\Atriomail\App\UI\Client\EmailAlias\Modals\DeleteEmailAliasModal;
use ModulesGarden\Servers\Atriomail\Core\UI\Interfaces\ClientArea;
use ModulesGarden\Servers\Atriomail\Core\UI\Widget\Buttons\ButtonDataTableModalAction;

/**
 *
 * Created by PhpStorm.
 * User: Tomasz Bielecki ( tomasz.bi@modulesgarden.com )
 * Date: 18.09.19
 * Time: 12:59
 * Class DeleteEmailAliasButton
 */
class DeleteEmailAliasButton extends ButtonDataTableModalAction implements ClientArea
{
    protected $id = 'deleteEmailAliasButton';
    protected $title = 'deleteEmailAliasButton';

    public function initContent()
    {
        $this->switchToRemoveBtn();
        $this->initLoadModalAction(new DeleteEmailAliasModal());
    }

}