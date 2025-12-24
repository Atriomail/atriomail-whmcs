<?php
namespace ModulesGarden\Servers\Atriomail\App\Enums;


class Atriomail
{
    //for api
    const MAX_EMAIL_ACCOUNTS = 'max_email_accounts';
    const MAX_EMAIL_ACCOUNTS_25GB = 'max_email_accounts_25gb';
    const MAX_EMAIL_ACCOUNTS_50GB = 'max_email_accounts_50gb';
    const MAX_EMAIL_ACCOUNTS_100GB = 'max_email_accounts_100gb';

    //for configurable options
    const ADDITIONAL_STORAGE = 'additional_storage'; // Each unit = 5GB

    const MAX_EMAIL_QUOTA = 'max_email_quota';
    const PLAN = 'plan';

    const BASIC = 'basic';
    const PROFESSIONAL = 'professional';
    const ENTERPRISE = 'enterprise';


    const OPTIONS = [
        self::ADDITIONAL_STORAGE,
    ];

    /**
     * labels for statuses
     */
    const STATUS_LABEL = [
        'enabled'  => 'success',
        'disabled' => 'warning',
        'failure'  => 'danger',
        'updating' => 'info',
        'default'  => 'default',
    ];

}