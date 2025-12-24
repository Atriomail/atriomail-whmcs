<?php

namespace ModulesGarden\Servers\Atriomail\App\UI\Client\EmailAccount\Providers;

use ModulesGarden\Servers\Atriomail\App\Libs\API\AtriomailApi;
use ModulesGarden\Servers\Atriomail\App\Libs\Product\ProductHelper;
use ModulesGarden\Servers\Atriomail\App\UI\Admin\ProductConfiguration\Providers\ProductConfigurationDataProvider;
use ModulesGarden\Servers\Atriomail\Core\Models\Whmcs\Hosting;
use ModulesGarden\Servers\Atriomail\Core\UI\ResponseTemplates\HtmlDataJsonResponse;
use ModulesGarden\Servers\Atriomail\Core\UI\Widget\Forms\DataProviders\BaseDataProvider;
use function ModulesGarden\Servers\Atriomail\Core\Helper\di;

/**
 *
 * Created by PhpStorm.
 * User: Tomasz Bielecki ( tomasz.bi@modulesgarden.com )
 * Date: 10.09.19
 * Time: 13:06
 * Class AccountDataProvider
 */
class AccountDataProvider extends BaseDataProvider
{
    public function read()
    {
        $hid = $this->request->get('id');

        $hosting       = Hosting::where('id', $hid)->first();
        $api           = new AtriomailApi();
        $data          = $api->getDomain($hid);
        $maxEmailQuota = ProductHelper::bytesToGib($data->resources[0]->max_email_quota);

        $this->data['domain']                   = $hosting->domain;
        $this->data['max_email_accounts']       = $hosting->max_email_accounts;
        $this->data['max_email_accounts_25gb']  = $hosting->max_email_accounts_25gb;
        $this->data['max_email_accounts_50gb']  = $hosting->max_email_accounts_50gb;
        $this->data['max_email_accounts_100gb'] = $hosting->max_email_accounts_100gb;

        //==============================================================================================================

        $service       = new \WHMCS\Service($hid);
        $configOptions = $service->getConfigurableOptions();

        foreach($configOptions as $configOptionData) {
            $result                     = \WHMCS\Database\Capsule::table("tblproductconfigoptions")->where("id", $configOptionData["id"])->get("optionname")->first();
            $explode                    = explode("|", $result->optionname);
            $optionKey                  = trim($explode[0]);
            $this->data[$optionKey]     = $configOptionData["selectedqty"];
        }

        // Calculate max quota based on additional storage
        // Base: 15GB + (additional_storage units × 5GB per unit)
        $additionalStorageUnits = isset($this->data['additional_storage']) ? (int)$this->data['additional_storage'] : 0;
        if ($additionalStorageUnits === 999) {
            // Unlimited storage
            $maxEmailQuota = 0; // 0 = unlimited
        } else {
            $maxEmailQuota = 15 + ($additionalStorageUnits * 5);
        }

        //==============================================================================================================

        foreach (ProductConfigurationDataProvider::ATRIOMAIL_QUOTA as $name => $value) {
            if ($value > $maxEmailQuota) {
                continue;
            }
            $this->availableValues['max_email_size'][$value] = $name;
        }

    }

    public function create()
    {

        try {
            $maxEmailSizeGib = $this->formData['max_email_size'];
            $serviceId       = $this->request->get('id');
            $parameters      = [
                'firstname'             => $this->formData['firstname'],
                'lastname'              => $this->formData['lastname'],
                'password'              => $this->formData['password'],
                'password_confirmation' => $this->formData['repeat_password'],
                'name'                  => $this->formData['username'],
                'max_email_quota'       => ProductHelper::GibToBytes($maxEmailSizeGib),
            ];

            $api = new AtriomailApi();
            $api->createEmail($serviceId, $parameters);

            return (new HtmlDataJsonResponse())->setMessageAndTranslate('emailAccountHasBeenCreated')->setStatusSuccess();
        } catch (\Exception $e) {
            $message = di('lang')->absoluteT('APIError', $e->getMessage());

            return (new HtmlDataJsonResponse())->setMessage($message)->setStatusError();

        }


    }

    public function update()
    {

    }

    public function delete()
    {

    }
}
