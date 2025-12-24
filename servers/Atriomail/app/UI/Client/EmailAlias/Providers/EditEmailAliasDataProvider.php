<?php
namespace ModulesGarden\Servers\Atriomail\App\UI\Client\EmailAlias\Providers;

use ModulesGarden\Servers\Atriomail\App\Helpers\Repositories\CustomFieldRepository;
use ModulesGarden\Servers\Atriomail\App\Libs\API\AtriomailApi;
use ModulesGarden\Servers\Atriomail\Core\UI\ResponseTemplates\HtmlDataJsonResponse;
use ModulesGarden\Servers\Atriomail\Core\UI\Widget\Forms\DataProviders\BaseDataProvider;
use Exception;

/**
 *
 * Created by PhpStorm.
 * User: Tomasz Bielecki ( tomasz.bi@modulesgarden.com )
 * Date: 18.09.19
 * Time: 11:50
 * Class AddEmailAliasDataProvider
 */
class EditEmailAliasDataProvider extends BaseDataProvider
{

    public function read()
    {
        $this->data['id']           = $this->actionElementId;
        $serviceId                  = $this->request->get('id');
        $api                        = new AtriomailApi();
        $result                     = $api->getEmailAlias($serviceId, $this->actionElementId);
        $this->data['destinations'] = implode(',', $result->resources[0]->destinations);
    }


    public function update()
    {
        try {
            $serviceId      = $this->getRequestValue('id');
            $emailAliasCode = $this->formData['id'];
            $api            = new AtriomailApi();

            $api->editEmailAlias($serviceId, $emailAliasCode, ['destinations' => explode(',', $this->formData['destinations'])]);


            return (new HtmlDataJsonResponse())->setMessageAndTranslate('emailAliasHasBeenEdited')->setStatusSuccess();
        } catch (Exception $e) {
            return (new HtmlDataJsonResponse())->setMessageAndTranslate('emailAliasEditError')->setStatusError();
        }


    }
}