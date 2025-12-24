<?php
namespace ModulesGarden\Servers\Atriomail\App\UI\Admin\ProductConfiguration\Pages\Sections;

use ModulesGarden\Servers\Atriomail\App\Enums\Atriomail;
use ModulesGarden\Servers\Atriomail\App\Enums\Size;
use ModulesGarden\Servers\Atriomail\App\UI\Client\Others\Pages\Description;
use ModulesGarden\Servers\Atriomail\Core\UI\Helpers\AlertTypesConstants;
use ModulesGarden\Servers\Atriomail\Core\UI\Interfaces\AdminArea;
use ModulesGarden\Servers\Atriomail\Core\UI\Widget\Forms\Fields\Text;
use ModulesGarden\Servers\Atriomail\Core\UI\Widget\Forms\Fields\Select;
use ModulesGarden\Servers\Atriomail\Core\UI\Widget\Forms\Fields\Switcher;
use ModulesGarden\Servers\Atriomail\Core\UI\Widget\Forms\Sections\BaseSection;
use ModulesGarden\Servers\Atriomail\Core\UI\Widget\Forms\Sections\BoxSection;
use ModulesGarden\Servers\Atriomail\Core\UI\Widget\Forms\Sections\HalfPageSection;
use ModulesGarden\Servers\Atriomail\App\UI\Client\Others\Fields\ExtendedInputField;
use ModulesGarden\Servers\Atriomail\App\UI\Client\Others\Sections\BoxSectionExtended;
use function ModulesGarden\Servers\Atriomail\Core\Helper\di;

/**
 *
 * Created by PhpStorm.
 * User: Tomasz Bielecki ( tomasz.bi@modulesgarden.com )
 * Date: 28.08.19
 * Time: 09:15
 * Class ZimbraSettingsSection
 */
class ProductSettings extends BoxSectionExtended implements AdminArea
{
    protected $id = 'atriomailSettings';
    protected $name = 'atriomailSettings';
    protected $title = 'atriomailSettings';

    public function initContent()
    {
        $this
            ->addSection($this->getLeftSection())
            ->addSection($this->getRightSection());
    }

    /**
     * @description left section
     * @return HalfPageSection
     */
    public function getLeftSection()
    {
        $leftSection = new HalfPageSection('leftSide');

        $field = new Select(Atriomail::PLAN);
        $field->setDescription('The plan of the domain.');
        $leftSection->addField($field);

        return $leftSection;

    }

    /**
     * @description right section
     * @return HalfPageSection
     */
    public function getRightSection()
    {
        $right = new HalfPageSection('rightSide');

        return $right;
    }
}