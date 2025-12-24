<?php

namespace ModulesGarden\Servers\Atriomail\App\UI\Admin\ProductConfiguration\Providers;


use ModulesGarden\Servers\Atriomail\App\Enums\Atriomail;
use ModulesGarden\Servers\Atriomail\Core\App\Controllers\Interfaces\AdminArea;
use ModulesGarden\Servers\Atriomail\App\Models\ProductConfiguration as ProductConfigModel;
use ModulesGarden\Servers\Atriomail\Core\UI\Widget\Forms\DataProviders\BaseDataProvider;
use function ModulesGarden\Servers\Atriomail\Core\Helper\di;

/**
 *
 * Created by PhpStorm.
 * User: Tomasz Bielecki ( tomasz.bi@modulesgarden.com )
 * Date: 29.08.19
 * Time: 10:27
 * Class ProductConfigurationDataProvider
 */
class ProductConfigurationDataProvider extends BaseDataProvider implements AdminArea
{
    const FORM_DATA = [
        Atriomail::PLAN,
    ];


    const ATRIOMAIL_PLAN = [
        'Standard (15GB Base + Expandable Storage)' => 'standard',
    ];

    const ATRIOMAIL_QUOTA = [
        '15 GB (Base)' => 15,
        '20 GB'        => 20,
        '25 GB'        => 25,
        '30 GB'        => 30,
        '35 GB'        => 35,
        '40 GB'        => 40,
        '45 GB'        => 45,
        '50 GB'        => 50,
        '60 GB'        => 60,
        '70 GB'        => 70,
        '80 GB'        => 80,
        '90 GB'        => 90,
        '100 GB'       => 100,
        'Unlimited'    => 0,
    ];

    protected function catchFormData()
    {
        /**
         * catch from request
         */
        $params = self::FORM_DATA;
        foreach ($params as $name) {
            $value = $this->request->get($name);
            if ($value) {
                $this->formData[$name] = $value;
            } else {
                $this->formData[$name] = '';
            }
        }
    }

    public function read()
    {
        try {
            $settings = ProductConfigModel::where('product_id', $this->request->get('id'))->get();

            foreach (self::ATRIOMAIL_PLAN as $access) {
                $this->availableValues[Atriomail::PLAN][$access] = di('lang')->absoluteT('plan', $access, $access);
            }

            foreach ($settings as $setting) {
                $this->data[$setting->setting] = $setting->value;
            }
        } catch (\Exception $e) {
            logActivity($e->getMessage());
        }


    }

    public function update()
    {
        $this->catchFormData();
        $productId = $this->request->get('id');


        foreach ($this->formData as $key => $value) {
            ProductConfigModel::updateOrCreate(['product_id' => $productId, 'setting' => $key], ['value' => $value]);
        }
    }
}