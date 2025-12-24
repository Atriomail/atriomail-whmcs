<?php

namespace ModulesGarden\Servers\Atriomail\App\UI\Client\Home\Pages;

use ModulesGarden\Servers\Atriomail\App\Helpers\Helper;
use ModulesGarden\Servers\Atriomail\App\Helpers\Repositories\CustomFieldRepository;
use ModulesGarden\Servers\Atriomail\App\Service\ConfigurableOptions\ConfigurableOptions;
use ModulesGarden\Servers\Atriomail\App\UI\Client\Home\Buttons\VerifyDomainButton;
use ModulesGarden\Servers\Atriomail\Core\Models\Whmcs\Hosting;
use ModulesGarden\Servers\Atriomail\Core\UI\Builder\BaseContainer;
use ModulesGarden\Servers\Atriomail\Core\UI\Interfaces\ClientArea;
use ModulesGarden\Servers\Atriomail\Core\UI\Widget\Modals\ModalConfirmSuccess;


class ValidateDomain extends BaseContainer implements ClientArea
{
    protected $id = 'validateDomain';
    protected $name = 'validateDomain';
    protected $title = null;

    /**
     * load buttons
     */
    public function initContent()
    {
        $this->initButton();
    }

    public function initButton()
    {
        $this->addElement(new ModalConfirmSuccess('success'));
        $verifyDomainButton = new VerifyDomainButton();
        $this->addButton($verifyDomainButton);
    }

    public function getHostingId()
    {
        return $this->request->get('id');
    }

    public function getIp()
    {
        return (new \ModulesGarden\Servers\Atriomail\Core\Configuration\Data)->ipAddress;
    }

    public function getDomain()
    {
        $id      = $this->request->get('id');
        $service = Hosting::where('id', $id)->first();

        $code = CustomFieldRepository::getCustomFieldValueByServiceId($id, CustomFieldRepository::QBOXMAIL_DOMAIN_ID);

        return "$code.$service->domain";
    }

}

