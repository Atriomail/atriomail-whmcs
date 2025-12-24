<?php

namespace ModulesGarden\Servers\Atriomail\App\Http\Client;

use ModulesGarden\Servers\Atriomail\App\Helpers\Repositories\CustomFieldRepository;
use ModulesGarden\Servers\Atriomail\App\Libs\API\AtriomailApi;
use ModulesGarden\Servers\Atriomail\App\Service\CustomFields\CustomFields;
use ModulesGarden\Servers\Atriomail\App\UI\Client\Home\Pages\Dashboard;
use ModulesGarden\Servers\Atriomail\App\UI\Client\Home\Pages\ValidateDomain;
use ModulesGarden\Servers\Atriomail\Core\Http\AbstractClientController;
use ModulesGarden\Servers\Atriomail\Core\Helper;
use ModulesGarden\Servers\Atriomail\Core\Models\Whmcs\CustomField;
use ModulesGarden\Servers\Atriomail\Core\Models\Whmcs\CustomFieldValue;
use ModulesGarden\Servers\Atriomail\Core\UI\Traits\WhmcsParams;

/**
 *
 * Created by PhpStorm.
 * User: Tomasz Bielecki ( tomasz.bi@modulesgarden.com )
 * Date: 10.09.19
 * Time: 10:13
 * Class Home
 */
class Home extends AbstractClientController
{
    use WhmcsParams;

    public function index()
    {
        if ($this->getWhmcsParamByKey('status') === 'Active') {

            $view = Helper\view();

            $serviceId = $this->request->get('id');

            $isValid = CustomFieldRepository::getCustomFieldValueByServiceId($serviceId, CustomFieldRepository::QBOXMAIL_DOMAIN_CHECKED);

            if ($isValid) {
                $view->addElement(Dashboard::class);
            } else {
                $view->addElement(ValidateDomain::class);
            }

            return $view;
        }
    }

    public function verifyDomain()
    {
        try {
            $id  = $this->request->get('id');
            $api = new AtriomailApi();
            $api->validateDnsOwnership($id);

            header("Location: clientarea.php?action=productdetails&id=$id&modop=custom&mg-action=index&mg-page=Home&status=unverified");
            die;
        } catch (\Exception $e) {
            //VALID DOMAIN
            if ($e->getCode() == 404) {
                CustomFieldRepository::updateCustomFieldValueByServiceID($id, CustomFieldRepository::QBOXMAIL_DOMAIN_CHECKED, 'on');
            }

            header("Location: clientarea.php?action=productdetails&id=$id&modop=custom&mg-action=index&mg-page=Home&status=success");
            die;
        }


    }

}
