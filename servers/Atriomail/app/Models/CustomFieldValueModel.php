<?php

namespace ModulesGarden\Servers\Atriomail\App\Models;

use WHMCS\CustomField\CustomFieldValue;

class CustomFieldValueModel extends CustomFieldValue
{
    protected $fillable = ['fieldid', 'relid', 'value'];
}
