<?php

namespace ModulesGarden\Servers\Atriomail\App\UI\Client\EmailAccount\Pages;

use ModulesGarden\Servers\Atriomail\App\Enums\Atriomail;
use ModulesGarden\Servers\Atriomail\App\Libs\API\AtriomailApi;
use ModulesGarden\Servers\Atriomail\Core\UI\Interfaces\ClientArea;
use ModulesGarden\Servers\Atriomail\Core\UI\Widget\DataTable\Column;
use ModulesGarden\Servers\Atriomail\Core\UI\Widget\DataTable\DataTable;
use ModulesGarden\Servers\Atriomail\App\UI\Client\Others\Fields\EnabledField;
use ModulesGarden\Servers\Atriomail\App\UI\Client\EmailAccount\Buttons\AddAccountButton;
use ModulesGarden\Servers\Atriomail\App\UI\Client\EmailAccount\Buttons\EditAccountButton;
use ModulesGarden\Servers\Atriomail\App\UI\Client\EmailAccount\Buttons\DeleteAccountButton;
use ModulesGarden\Servers\Atriomail\Core\UI\Widget\DataTable\DataProviders\Providers\ArrayDataProvider;
use function ModulesGarden\Servers\Atriomail\Core\Helper\di;

class EmailAccount extends DataTable implements ClientArea
{
    protected $id = 'accounts';
    protected $name = 'accounts';
    protected $title = null;


    /**
     * load columns
     */
    protected function loadHtml()
    {
        $this
            ->addColumn((new Column('fullName'))
                ->setOrderable()
                ->setSearchable(true))
            ->addColumn((new Column('email'))
                ->setOrderable()
                ->setSearchable(true))
            ->addColumn((new Column('usedQuota'))
                ->setOrderable()
                ->setSearchable(true))
            ->addColumn((new Column('maxQuota'))
                ->setOrderable()
                ->setSearchable(true))
            ->addColumn((new Column('creationDate'))
                            ->setOrderable()
                            ->setSearchable(true))
            ->addColumn((new Column('status'))
                ->setOrderable()
                ->setSearchable(true));
    }

    /**
     * load buttons
     */
    public function initContent()
    {
        $this->addButton(new AddAccountButton());
        $this->addActionButton(new EditAccountButton());
        $this->addActionButton(new DeleteAccountButton());
    }

    /**
     * load data
     */
    public function loadData()
    {
        $data = [];

        $api = new AtriomailApi();

        $result = new \stdClass();
        try {
            $result = $api->getEmails($_REQUEST['id']);
        } catch (\Exception $e) {
            $result->resources = [];
        }


        foreach ($result->resources as $key => $email) {

            $explode      = explode("T", $email->created_at);
            $creationDate = $explode[0];

            $tmp = [
                'id'        => $email->code,
                'email'     => $email->email_address,
                'fullName'  => "$email->firstname $email->lastname",
                'maxQuota'  => $this->bytesToGib($email->max_email_quota),
                'usedQuota' => $this->bytesToGib($email->quota, true),
                'creationDate' => $creationDate,
                'status'    => $email->status,
            ];

            $data[] = $tmp;
        }

        $dataProv = new ArrayDataProvider();
        $dataProv->setDefaultSorting('mailbox', 'ASC')->setData($data);
        $this->setDataProvider($dataProv);
    }

    public function replaceFieldStatus($key, $row)
    {
        $status = Atriomail::STATUS_LABEL[$row[$key]] ?: Atriomail::STATUS_LABEL['default'];
        $label  = di('lang')->absoluteT('account', 'status', $row[$key]);

        $field = new EnabledField();
        $field->setRawType($status);
        $field->setRawTitle($label);

        return $field->getHtml();

    }

    public function replaceFieldUsedQuota($key, $row)
    {

        if (empty($row['usedQuota'])) {
            $row['usedQuota'] = 0;
        }

        return $row['usedQuota'] . ' GB';
    }

    public function replaceFieldMaxQuota($key, $row)
    {

        if ($row['maxQuota'] == '-1') {
            return 'Unlimited';
        }

        return $row['maxQuota'] . ' GB';
    }


    private function bytesToGib($bytes, $round = false)
    {
        if ($round) {
            return round($bytes / 1024 / 1024 / 1024, 2);
        }

        return floor($bytes / 1024 / 1024 / 1024);
    }
}
