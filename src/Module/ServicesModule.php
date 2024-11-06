<?php

declare(strict_types=1);

namespace guycollegmbh\ServicesBundle\Module;

use Contao\BackendTemplate;
use Contao\Config;
use Contao\CoreBundle\File\Metadata;
use Contao\File;
use Contao\FilesModel;
use Contao\Model\Collection;
use Contao\Module;
use Contao\ModuleModel;
use Contao\StringUtil;
use Contao\System;
use Symfony\Component\HttpFoundation\Request;

class ServicesModule extends ContaoModule
{
    /**
     * Template
     * @var string
     */
    protected $strTemplate = 'mod_services';

    public function generate()
    {
        if (System::getContainer()->get('contao.routing.scope_matcher')->isBackendRequest(System::getContainer()->get('request_stack')->getCurrentRequest())) {
            $template = new BackendTemplate('be_wildcard');
            $template->wildcard = '### LERNWERK ANGEBOTE ###';
            $template->title = $this->headline;
            $template->id = $this->id;
            $template->link = $this->name;
            $template->href = 'contao/main.php?do=themes&amp;table=tl_module&amp;act=edit&amp;id=' . $this->id;

            return $template->parse();
        }

        // For debugging
        if (!$this->strTemplate) {
            throw new \Exception('No template specified');
        }

        return parent::generate();
    }

    protected function compile()
    {
        $this->Template->message = 'Hello World';
    }
}