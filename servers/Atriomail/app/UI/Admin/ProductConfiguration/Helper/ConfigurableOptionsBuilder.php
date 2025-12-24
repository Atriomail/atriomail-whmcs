<?php

namespace ModulesGarden\Servers\Atriomail\App\UI\Admin\ProductConfiguration\Helper;

use ModulesGarden\Servers\Atriomail\App\Enums\Atriomail;
use ModulesGarden\Servers\Atriomail\App\Service\ConfigurableOptions\ConfigurableOptions;
use ModulesGarden\Servers\Atriomail\App\Service\ConfigurableOptions\Helper\TypeConstans;
use ModulesGarden\Servers\Atriomail\App\Service\ConfigurableOptions\Models\Option;
use ModulesGarden\Servers\Atriomail\App\Service\ConfigurableOptions\Models\SubOption;
use ModulesGarden\Servers\Atriomail\App\UI\Admin\ProductConfiguration\Providers\ProductConfigurationDataProvider;

class ConfigurableOptionsBuilder
{

    public static function build(ConfigurableOptions $configurableOptions, $fieldsStatus = [])
    {
        foreach ($fieldsStatus as $key => $field) {
            if ($field == "on") {
                $configurableOptions->addOption(self::$key());
            }
        }

        return $configurableOptions;
    }

    public static function buildAll(ConfigurableOptions $configurableOptions)
    {
        $configurableOptions
            ->addOption(self::additional_storage());

        return $configurableOptions;
    }

    /**
     * Additional Storage in 5GB increments
     * Base product includes 15GB
     * Each unit = 5GB additional storage
     * 
     * Examples:
     * - 0 units = 15GB (base)
     * - 1 unit = 20GB (15GB + 5GB)
     * - 2 units = 25GB (15GB + 10GB)
     * - 5 units = 40GB (15GB + 25GB)
     */
    private static function additional_storage()
    {
        $option = new Option(Atriomail::ADDITIONAL_STORAGE, 'Additional Storage (5GB increments)', TypeConstans::QUANTITY);
        
        // Define pricing tiers for additional storage
        // WHMCS admin can set pricing per unit in Configurable Options
        for ($i = 0; $i <= 20; $i++) { // 0 to 20 units (0GB to +100GB)
            $totalGB = 15 + ($i * 5);
            $additionalGB = $i * 5;
            if ($i === 0) {
                $option->addSubOption(new SubOption('0', sprintf('15GB (Base - No Additional Storage)')));
            } else {
                $option->addSubOption(new SubOption((string)$i, sprintf('+%dGB (Total: %dGB)', $additionalGB, $totalGB)));
            }
        }
        // Add unlimited option
        $option->addSubOption(new SubOption('999', 'Unlimited Storage'));

        return $option;
    }
}
