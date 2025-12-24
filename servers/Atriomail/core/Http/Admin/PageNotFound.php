<?php

namespace ModulesGarden\Servers\Atriomail\Core\Http\Admin;

use ModulesGarden\Servers\Atriomail\Core\Http\AbstractController;

class PageNotFound extends AbstractController
{
    public function index()
    {
        $pageControler = new \ModulesGarden\Servers\Atriomail\Core\App\Controllers\Http\PageNotFound();

        return $pageControler->execute();
    }
}
