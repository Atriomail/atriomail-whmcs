<?php

namespace ModulesGarden\Servers\Atriomail\App\UI\Client\EmailAccount\Modals;


use ModulesGarden\Servers\Atriomail\App\UI\Client\Others\Modals\ModalExtendedTabsEdit;
use ModulesGarden\Servers\Atriomail\App\UI\Client\EmailAccount\Forms\AddAccountForm;
use ModulesGarden\Servers\Atriomail\App\UI\Client\EmailAccount\Forms\EditAccountForm;
use ModulesGarden\Servers\Atriomail\Core\UI\Interfaces\ClientArea;
use ModulesGarden\Servers\Atriomail\Core\UI\Widget\Modals\BaseEditModal;

/**
 *
 * Created by PhpStorm.
 * User: Tomasz Bielecki ( tomasz.bi@modulesgarden.com )
 * Date: 18.09.19
 * Time: 09:30
 * Class EditAccountModal
 */
class EditAccountModal extends ModalExtendedTabsEdit implements ClientArea
{
    protected $id = 'editAccountModal';
    protected $name = 'editAccountModal';
    protected $title = 'editAccountModal';

    public function initContent()
    {
        $this->addForm(new EditAccountForm());
    }
}