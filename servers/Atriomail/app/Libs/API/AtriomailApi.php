<?php

namespace ModulesGarden\Servers\Atriomail\App\Libs\API;


use ModulesGarden\Servers\Atriomail\App\Helpers\Repositories\CustomFieldRepository;
use ModulesGarden\Servers\Atriomail\Core\Models\Whmcs\Hosting;

class AtriomailApi extends BaseAtriomailApi
{
    const GET = 'GET';
    const POST = 'POST';
    const PUT = 'PUT';
    const DELETE = 'DELETE';

    const DOMAIN_ENABLED = 'enabled';
    const DOMAIN_DISABLED = 'disabled';

    public function __construct($apiToken = null, $hostname = null)
    {
        parent::__construct($apiToken, $hostname);
    }

    public function testConnection()
    {
        return $this->request('domains', self::GET);
    }

    public function addDomain($data = [])
    {
        return $this->request('domains', self::POST, $data);
    }

    public function getDomain($serviceId)
    {
        return $this->request("domains/{$this->getDomainCode($serviceId)}", self::GET);
    }

    public function editDomain($serviceId, $data)
    {
        return $this->request("domains/{$this->getDomainCode($serviceId)}", self::PUT, $data);
    }

    public function deleteDomain($serviceId)
    {
        return $this->request("domains/{$this->getDomainCode($serviceId)}", self::DELETE);
    }

    public function enableDomain($serviceId)
    {
        // No-op for Atriomail - domain status management not supported
        return (object) ['success' => true, 'message' => 'Domain status management not required for Atriomail'];
    }

    public function disableDomain($serviceId)
    {
        // No-op for Atriomail - domain status management not supported
        return (object) ['success' => true, 'message' => 'Domain status management not required for Atriomail'];
    }

    public function validateDnsOwnership($serviceId)
    {
        // No-op for Atriomail - DNS ownership validation not required
        return (object) ['success' => true, 'message' => 'DNS ownership validation not required for Atriomail'];
    }

    public function getEmails($serviceId)
    {
        // Map to our mailboxes endpoint - filter by domain
        $domainId = $this->getDomainCode($serviceId);
        return $this->request("mailboxes?domain_id=$domainId", self::GET);
    }

    public function getEmail($serviceId, $emailCode)
    {
        return $this->request("mailboxes/$emailCode", self::GET);
    }

    public function createEmail($serviceId, $data)
    {
        // Add domain_id to the data for our API
        $data['domain_id'] = $this->getDomainCode($serviceId);
        return $this->request("mailboxes", self::POST, $data);
    }

    public function editEmail($serviceId, $emailCode, $data)
    {
        return $this->request("mailboxes/$emailCode", self::PUT, $data);
    }

    public function editEmailStatus($serviceId, $emailCode, $status)
    {
        // Map status change to our mailbox update
        return $this->request("mailboxes/$emailCode", self::PUT, ['status' => $status]);
    }

    public function deleteEmail($serviceId, $emailCode)
    {
        return $this->request("mailboxes/$emailCode", self::DELETE);
    }

    public function getEmailAliases($serviceId)
    {
        // Map to our forwarders endpoint - filter by domain
        $domainId = $this->getDomainCode($serviceId);
        return $this->request("forwarders?domain_id=$domainId", self::GET);
    }

    public function getEmailAlias($serviceId, $aliasCode)
    {
        return $this->request("forwarders/$aliasCode", self::GET);
    }

    public function addEmailAlias($serviceId, $data)
    {
        // Add domain_id to the data for our API
        $data['domain_id'] = $this->getDomainCode($serviceId);
        return $this->request("forwarders", self::POST, $data);
    }

    public function editEmailAlias($serviceId, $aliasCode, $data)
    {
        return $this->request("forwarders/$aliasCode", self::PUT, $data);
    }

    public function deleteEmailAlias($serviceId, $aliasCode)
    {
        return $this->request("forwarders/$aliasCode", self::DELETE);
    }

    public function postmasterSSO($serviceId)
    {
        // SSO not supported in Atriomail - return not implemented
        throw new \Exception('SSO functionality not implemented in Atriomail', 501);
    }

    // Add catch-all functionality
    public function getCatchAlls($serviceId)
    {
        $domainId = $this->getDomainCode($serviceId);
        return $this->request("catch-all?domain_id=$domainId", self::GET);
    }

    public function getCatchAll($serviceId, $catchAllCode)
    {
        return $this->request("catch-all/$catchAllCode", self::GET);
    }

    public function createCatchAll($serviceId, $data)
    {
        $data['domain_id'] = $this->getDomainCode($serviceId);
        return $this->request("catch-all", self::POST, $data);
    }

    public function editCatchAll($serviceId, $catchAllCode, $data)
    {
        return $this->request("catch-all/$catchAllCode", self::PUT, $data);
    }

    public function deleteCatchAll($serviceId, $catchAllCode)
    {
        return $this->request("catch-all/$catchAllCode", self::DELETE);
    }

    // Add quota management
    public function getMailboxQuota($mailboxId)
    {
        return $this->request("mailboxes/$mailboxId/quota", self::GET);
    }

    public function increaseMailboxQuota($mailboxId, $amount = 5)
    {
        return $this->request("mailboxes/$mailboxId/quota/increase", self::POST, ['amount' => $amount]);
    }

    public function decreaseMailboxQuota($mailboxId, $amount = 5)
    {
        return $this->request("mailboxes/$mailboxId/quota/decrease", self::POST, ['amount' => $amount]);
    }

    private function getDomainCode($serviceId)
    {
        $this->checkServiceId($serviceId);

        return CustomFieldRepository::getCustomFieldValueByServiceId($serviceId, CustomFieldRepository::QBOXMAIL_DOMAIN_ID);
    }

    private function checkServiceId($serviceId)
    {
        if (defined("CLIENTAREA")) {
            $service = Hosting::find($serviceId);

            // Use WHMCS Session class instead of direct $_SESSION
            $userId = \WHMCS\Session::get('uid');
            if ($service->userid != $userId) {
                throw new \Exception('Invalid Service ID');
            }
        }
    }
}