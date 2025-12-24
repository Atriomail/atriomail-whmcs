<?php

$hookManager->register(
    function ($vars)
    {
        global $smarty;

        $templateFile   = $smarty->tpl_vars["templatefile"]->value;

        if($templateFile != "configureproduct")
        {
            return;
        }

        $script = <<<script
        <script>
            $(document).ready(function() {
                $("#inputBillingcycle").find("option").each(function(index) {
                    let text = $.trim($(this).text());
                    let splitResult = text.split(" ");
                    let cycle = splitResult[2];
                    let digits = text.replace(/[^0-9]/g,'') + "0";
                    if(parseInt(digits) == 0) {
                        $(this).text(cycle);
                    }
                })
            });
        </script>
script;
        return $script;
    }, 1
);
