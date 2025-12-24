<?php

$hookManager->register(
    function ($vars)
    {
        global $smarty;

        $templateFile   = $smarty->tpl_vars["templatefile"]->value;

        if($templateFile != "products")
        {
            return;
        }

        $currency   = $smarty->tpl_vars["currency"]->value;
        $currencyId = $currency->id;

        foreach ($smarty->tpl_vars["products"]->value as $index => $productData)
        {
            $productId    = $productData["pid"];
            $productModel = \WHMCS\Product\Product::find($productId);

            if(!$productModel || $productModel->module != "Atriomail")
            {
                continue;
            }

            //==========================================================================================================
            $info          = [];
            $ops           = [];
            $currencyIdInt = (int)$currencyId;
            $productIdInt  = (int)$productId;
            $query         = "
SELECT tblproductconfigoptions.id,
       tblproductconfigoptions.optionname,
       tblproductconfigoptions.optiontype,
       tblproductconfigoptions.qtyminimum,
       tblproductconfigoptions.qtymaximum,
       (SELECT CONCAT(msetupfee, '|', qsetupfee, '|', ssetupfee, '|', asetupfee, '|', bsetupfee, '|', tsetupfee, '|',
                      monthly, '|', quarterly, '|', semiannually, '|', annually, '|', biennially, '|', triennially)

        FROM tblpricing,
        (
            SELECT DISTINCT parent_sub.configid,
                            (
                                SELECT id
                                FROM tblproductconfigoptionssub as max_sub
                                WHERE max_sub.configid = parent_sub.configid
                                  AND max_sub.hidden = 0
                                ORDER BY sortorder ASC, id ASC
                                LIMIT 1
                            ) as id
            FROM tblproductconfigoptionssub as parent_sub
        ) as sub_map
        WHERE tblpricing.type = 'configoptions'
          AND tblpricing.currency = ?
          AND tblpricing.relid = sub_map.id
          AND sub_map.configid = tblproductconfigoptions.id
        )
FROM tblproductconfigoptions
         INNER JOIN tblproductconfiglinks ON tblproductconfigoptions.gid = tblproductconfiglinks.gid
WHERE tblproductconfiglinks.pid = ?
  AND tblproductconfigoptions.hidden = 0
            ";
            
            // Use WHMCS Capsule (compatible with PHP 7.0+)
            $results = \WHMCS\Database\Capsule::select($query, [$currencyIdInt, $productIdInt]);

            foreach ($results as $data)
            {
                $dataArray = (array)$data;
                $info[$dataArray['id']] = [
                    "name" => $dataArray['optionname'],
                    "type" => $dataArray['optiontype'],
                    "qtyminimum" => $dataArray['qtyminimum'],
                    "qtymaximum" => $dataArray['qtymaximum']
                ];
                // Index 5 corresponds to the 6th column (pricing data)
                $pricingData = isset($dataArray[5]) ? $dataArray[5] : (isset($dataArray['5']) ? $dataArray['5'] : '');
                $ops[$dataArray['id']] = explode("|", $pricingData);
            }
            //==========================================================================================================

            foreach ($info as $optionInfo)
            {
                if($optionInfo["qtyminimum"] > 0)
                {
                    continue 2;
                }
            }

            $pricingInfo   = $productData["pricing"];
            $minPrice      = $pricingInfo["minprice"]["price"]->getValue();
            $minSetupPrice = $pricingInfo["minprice"]["setupFee"] ? $pricingInfo["minprice"]["setupFee"]->getValue() : 0;
            $cycle         = $pricingInfo["minprice"]["cycle"];

            $setupPriceDictionary = [
                "onetime"      => 0,
                "monthly"      => 0,
                "quarterly"    => 1,
                "semiannually" => 2,
                "annually"     => 3,
                "biennially"   => 4,
                "triennially"  => 5
            ];
            $priceDictionary      = [
                "onetime"      => 6,
                "monthly"      => 6,
                "quarterly"    => 7,
                "semiannually" => 8,
                "annually"     => 9,
                "biennially"   => 10,
                "triennially"  => 11
            ];

            $firstOptionPriceData = reset($ops);
            $minOptionPrice       = $firstOptionPriceData[$priceDictionary[$cycle]];
            $minOptionSetupPrice  = $firstOptionPriceData[$setupPriceDictionary[$cycle]];

            foreach ($ops as $optionId => $optionPriceData)
            {
                if($optionPriceData[$priceDictionary[$cycle]] >= 0 && $optionPriceData[$priceDictionary[$cycle]] < $minOptionPrice)
                {
                    $minOptionPrice      = $optionPriceData[$priceDictionary[$cycle]];
                    $minOptionSetupPrice = $optionPriceData[$setupPriceDictionary[$cycle]];
                }
            }

            $productData["pricing"]["minprice"]["price"] = new \WHMCS\View\Formatter\Price($minPrice + $minOptionPrice, $currency);
            //$productData["pricing"]["minprice"]["setupFee"] = new \WHMCS\View\Formatter\Price($minSetupPrice + $minOptionSetupPrice, $currency);
            $smarty->tpl_vars["products"]->value[$index] = $productData;
        }
    }, 943
);
