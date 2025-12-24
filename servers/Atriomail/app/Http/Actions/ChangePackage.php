<?php

namespace ModulesGarden\Servers\Atriomail\App\Http\Actions;

use ModulesGarden\Servers\Atriomail\App\Enums\Atriomail;
use ModulesGarden\Servers\Atriomail\App\Helpers\Helper;
use ModulesGarden\Servers\Atriomail\App\Helpers\Repositories\CustomFieldRepository;
use ModulesGarden\Servers\Atriomail\App\Libs\API\AtriomailApi;
use ModulesGarden\Servers\Atriomail\App\Libs\Product\ProductHelper;
use ModulesGarden\Servers\Atriomail\App\Models\ProductConfiguration;
use ModulesGarden\Servers\Atriomail\Core\App\Controllers\Instances\AddonController;
use Exception;

/**
 *
 * Created by PhpStorm.
 * User: Tomasz Bielecki ( tomasz.bi@modulesgarden.com )
 * Date: 09.09.19
 * Time: 15:14
 * Class CreateAccount
 */
class ChangePackage extends AddonController
{

    /**
     * create domain in zimbra
     *
     * @param  null  $params
     *
     * @return string
     */
    public function execute($params = null)
    {
        try {
            $data          = [];
            $configOptions = $params['configoptions'];
            $productId     = $params['packageid'];
            $serviceId     = $params['serviceid'];
            $domainId      = CustomFieldRepository::getCustomFieldValueByServiceId($serviceId, CustomFieldRepository::QBOXMAIL_DOMAIN_ID);
            $config        = ProductConfiguration::config($productId);

            // Get additional storage units from configurable options
            // Each unit = 5GB additional storage
            // Base storage = 15GB (always included)
            $additionalStorageUnits = isset($configOptions[Atriomail::ADDITIONAL_STORAGE]) 
                ? (int)$configOptions[Atriomail::ADDITIONAL_STORAGE] 
                : 0;

            // Calculate total storage quota
            // 15GB base + (units × 5GB per unit)
            if ($additionalStorageUnits === 999) {
                // Unlimited storage
                $totalStorageGB = 0; // 0 = unlimited in API
            } else {
                $totalStorageGB = 15 + ($additionalStorageUnits * 5);
            }

            // Set max email quota (convert GB to bytes)
            if ($totalStorageGB === 0) {
                $data[Atriomail::MAX_EMAIL_QUOTA] = 0; // Unlimited
            } else {
                $data[Atriomail::MAX_EMAIL_QUOTA] = ProductHelper::GibToBytes($totalStorageGB);
            }

            // For now, allow unlimited email accounts
            // You can make this configurable later if needed
            $data[Atriomail::MAX_EMAIL_ACCOUNTS] = 0; // 0 = unlimited accounts

            // Set plan (always "standard" now)
            $data[Atriomail::PLAN] = $config[Atriomail::PLAN];

            $api = new AtriomailApi();

            $api->editDomain($serviceId, $data);
        } catch (Exception $ex) {
            /**
             * return some crit error
             */
            return $ex->getMessage();
        }

        return 'success';

    }
}
