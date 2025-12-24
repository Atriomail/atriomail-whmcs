<?php
namespace ModulesGarden\Servers\Atriomail\App\UI\Client\EmailAccount\Sections;

use ModulesGarden\Servers\Atriomail\App\Traits\FormExtendedTrait;
use ModulesGarden\Servers\Atriomail\App\Validators\EmailAmountValidator;
use ModulesGarden\Servers\Atriomail\Core\UI\Widget\Forms\Fields\Hidden;
use ModulesGarden\Servers\Atriomail\Core\UI\Widget\Forms\Fields\Text;
use ModulesGarden\Servers\Atriomail\App\Validators\PasswordsValidator;
use ModulesGarden\Servers\Atriomail\Core\UI\Widget\Forms\Fields\Select;
use ModulesGarden\Servers\Atriomail\Core\UI\Widget\Forms\Fields\Password;
use ModulesGarden\Servers\Atriomail\App\Validators\RepeatPasswordValidator;
use ModulesGarden\Servers\Atriomail\Core\UI\Widget\Forms\Sections\InputGroup;
use ModulesGarden\Servers\Atriomail\Core\UI\Widget\Forms\Fields\InputGroupElements;
use ModulesGarden\Servers\Atriomail\App\UI\Client\Others\Sections\FreeFieldsSection;
use function \ModulesGarden\Servers\Atriomail\Core\Helper\di;

/**
 *
 * Created by PhpStorm.
 * User: Tomasz Bielecki ( tomasz.bi@modulesgarden.com )
 * Date: 12.11.19
 * Time: 13:39
 * Class GeneralSection
 */
class GeneralSection extends FreeFieldsSection
{
    protected $id = 'generalSection';
    protected $name = 'generalSection';

    use FormExtendedTrait;

    public function initContent()
    {
        $this->generateDoubleSection([(new Text('firstname'))->notEmpty(), (new Text('lastname'))]);
        $email = new InputGroup('usernameGroup');

        $email->addTextField('username', false, true);
        $email->addInputAddon('emailSign', false, '@');
        $email->addInputComponent((new InputGroupElements\Text('domain'))->notEmpty()->addHtmlAttribute('readonly',
            'true'));
        $this->addSection($email);

        $passwd      = new Password('password');
        $lang        = di('lang');
        $description = $lang->T('passDescription');
        $passwd->setDescription($description);
        $passwd->addValidator(new PasswordsValidator());
        $passwd->notEmpty();

        $repPasswd = (new Password('repeat_password'))->addValidator(new RepeatPasswordValidator());
        $repPasswd->notEmpty();
        $this->generateDoubleSection([$passwd, $repPasswd]);

        $select = new Select('max_email_size');
        $select->setDefaultValue(8);

        $this->generateDoubleSection([$select]);

    }
}
