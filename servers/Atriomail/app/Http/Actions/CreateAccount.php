<?php

namespace ModulesGarden\Servers\Atriomail\App\Http\Actions;

use Exception;
use ModulesGarden\Servers\Atriomail\App\Enums\Atriomail;
use ModulesGarden\Servers\Atriomail\App\Libs\API\AtriomailApi;
use ModulesGarden\Servers\Atriomail\App\Libs\Product\ProductHelper;
use ModulesGarden\Servers\Atriomail\App\Models\ProductConfiguration;
use ModulesGarden\Servers\Atriomail\App\Helpers\Repositories\CustomFieldRepository;
use ModulesGarden\Servers\Atriomail\Core\App\Controllers\Instances\AddonController;

/**
 *
 * Created by PhpStorm.
 * User: Tomasz Bielecki ( tomasz.bi@modulesgarden.com )
 * Date: 09.09.19
 * Time: 15:14
 * Class CreateAccount
 */
class CreateAccount extends AddonController
{

    public function execute($params = null)
    {
        try {
            $data          = [];
            $configOptions = $params['configoptions'];
            $productId     = $params['packageid'];
            $serviceId     = $params['serviceid'];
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

            // Get email username from custom field
            $emailUsername = CustomFieldRepository::getCustomFieldValueByServiceId($serviceId, CustomFieldRepository::QBOXMAIL_EMAIL_USERNAME);
            
            if (empty($emailUsername)) {
                return 'Error: First email address is required. Please set the "email_username|First Email Address" custom field for this product and ensure customers provide an email username when ordering.';
            }
            
            // Get password from custom field
            $password = CustomFieldRepository::getCustomFieldValueByServiceId($serviceId, CustomFieldRepository::QBOXMAIL_PASSWORD);
            
            if (empty($password)) {
                return 'Error: Email password is required. Please set the "password|Email Password" custom field for this product and ensure customers provide a password when ordering.';
            }
            
            $password = decrypt($password);

            // Get domain - try multiple sources for compatibility
            $domain = '';
            
            // Try 1: Direct param
            if (!empty($params['domain'])) {
                $domain = $params['domain'];
            }
            
            // Try 2: From service record in database
            if (empty($domain) && !empty($serviceId)) {
                try {
                    $service = \WHMCS\Database\Capsule::table('tblhosting')
                        ->where('id', $serviceId)
                        ->first();
                    if ($service && !empty($service->domain)) {
                        $domain = $service->domain;
                    }
                } catch (\Exception $e) {
                    // Continue to next method
                }
            }
            
            // Try 3: From model
            if (empty($domain) && !empty($params['model']->domain ?? '')) {
                $domain = $params['model']->domain;
            }
            
            // Try 4: From custom fields
            if (empty($domain) && !empty($params['customfields']['domain'])) {
                $domain = $params['customfields']['domain'];
            }
            
            // Validate domain is provided
            if (empty($domain)) {
                return 'Error: Domain is required but not found. Please ensure: 1) The product has "Domain" enabled in Details tab, 2) Customer entered a domain during order. Service ID: ' . $serviceId;
            }

            $data['domain_name']                      = $domain;
            $data['postmaster_username']              = $emailUsername;  // Customer's chosen username
            $data['postmaster_password']              = $password;
            $data['postmaster_password_confirmation'] = $password;
            $api                                      = new AtriomailApi();
            $res                                      = $api->addDomain($data);

            CustomFieldRepository::saveCustomFieldValue($serviceId, $productId, $res->resource_code, CustomFieldRepository::QBOXMAIL_DOMAIN_ID);
            CustomFieldRepository::saveCustomFieldValue($serviceId, $productId, '', CustomFieldRepository::QBOXMAIL_DOMAIN_CHECKED);
        } catch (Exception $ex) {
            /**
             * return some crit error
             */
            return $ex->getMessage();
        }

        return 'success';

    }
}
