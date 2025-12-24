<?php

/* * ********************************************************************
 * Atriomail product developed. (Nov 19, 2018)
 * *
 *
 *  CREATED BY MODULESGARDEN       ->       http://modulesgarden.com
 *  CONTACT                        ->       contact@modulesgarden.com
 *
 *
 * This software is furnished under a license and may be used and copied
 * only  in  accordance  with  the  terms  of such  license and with the
 * inclusion of the above copyright notice.  This software  or any other
 * copies thereof may not be provided or otherwise made available to any
 * other person.  No title to and  ownership of the  software is  hereby
 * transferred.
 *
 *
 * ******************************************************************** */

namespace ModulesGarden\Servers\Atriomail\Core\UI\Widget\Sidebar;

use function ModulesGarden\Servers\Atriomail\Core\Helper\di;
use \ModulesGarden\Servers\Atriomail\Core\ModuleConstants;
use \ModulesGarden\Servers\Atriomail\Core\FileReader\Reader;

/**
 * Description of SidebarService
 *
 * @author Pawel Kopec <pawelk@modulesgardne.com>
 */
class SidebarService
{
    use SidebarTrait;

    protected $id;
    /**
     *
     * @var Sidebar[]
     */
    protected $children = [];

    public function __construct()
    {
        $this->load();
    }

    private function load()
    {
        if ( ! file_exists(ModuleConstants::getDevConfigDir() . DS . 'sidebars.yml')) {
            return;
        }
        $data = Reader::read(ModuleConstants::getDevConfigDir() . DS . 'sidebars.yml');
        foreach ($data->get() as $parent => $sidebars) {
            $this->add(new Sidebar($parent));
            foreach ($sidebars as $id => $sidebar) {
                $sidebarItem = new SidebarItem($id, $sidebar['uri'], $sidebar['order'], $sidebar['target_blank']);
                /**
                 * check if sidebar is active
                 */
                if ($sidebarItem->getTitle() === di('request')->get('mg-page')) {
                    $sidebarItem->setActive(true);
                }

                $this->getSidebar($parent)->add($sidebarItem);
            }
        }

    }

    /**
     *
     * @param  type  $id
     *
     * @return Sidebar
     * @throws \Exception
     */
    public function getSidebar($id)
    {
        if ( ! isset($this->children[$id])) {
            throw new \Exception(sprintf("Sidebar %s does not exist", $id));
        }

        return $this->children[$id];
    }

    public function isEmpty()
    {
        return empty($this->children);
    }

    public function get()
    {
        $children = [];
        foreach ($this->children as $child) {
            if ( ! $child->getOrder()) {
                $children[] = $child;
                continue;
            }
            $children[$child->getOrder()] = $child;
        }
        ksort($children);

        return $children;
    }
}
