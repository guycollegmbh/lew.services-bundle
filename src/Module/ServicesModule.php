<?php

declare(strict_types=1);

namespace guycollegmbh\ServicesBundle\Module;

use Contao\Module;
use Contao\BackendTemplate;
use Contao\FrontendTemplate;
use Contao\System;

class ServicesModule extends Module
{
    protected $strTemplate = 'mod_services';

    public function generate()
    {
        if (System::getContainer()->get('contao.routing.scope_matcher')->isBackendRequest(System::getContainer()->get('request_stack')->getCurrentRequest() ?? Request::create(''))) {
            $template = new BackendTemplate('be_wildcard');
            $template->wildcard = '### '.utf8_strtoupper($GLOBALS['TL_LANG']['FMD']['services'][0]).' ###';
            $template->title = $this->headline;
            $template->id = $this->id;
            $template->link = $this->name;
            $template->href = 'contao/main.php?do=themes&amp;table=tl_module&amp;act=edit&amp;id=' . $this->id;

            return $template->parse();
        }

        return parent::generate();
    }

    protected function compile()
    {
        $this->Template->message = 'Hello World';
        $objData = $this->Database->prepare("SELECT * FROM tl_berufe WHERE showonstart = 1 ORDER BY titel")->execute();
        $this->Template->berufe = $objData->fetchAllAssoc();
    }
}