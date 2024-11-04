<?php

declare(strict_types=1);

namespace guycollegmbh\ServicesBundle\Module;

use Contao\Module;
use Contao\BackendTemplate;
use Contao\FrontendTemplate;
use Contao\System;

class ServicesBundle extends Module
{
    protected $strTemplate = 'mod_services';

    public function generate(): string
    {
        if (TL_MODE === 'BE') {
            $template = new BackendTemplate('be_wildcard');
            $template->wildcard = '### SKELETON MODUL ###';
            $template->title = $this->headline;
            $template->id = $this->id;
            $template->link = $this->name;
            $template->href = 'contao/main.php?do=themes&amp;table=tl_module&amp;act=edit&amp;id=' . $this->id;

            return $template->parse();
        }

        return parent::generate();
    }

    protected function compile(): void
    {
        // Beispieldaten
        $items = [
            ['title' => 'Erster Eintrag', 'text' => 'Das ist der erste Text'],
            ['title' => 'Zweiter Eintrag', 'text' => 'Das ist der zweite Text'],
            ['title' => 'Dritter Eintrag', 'text' => 'Das ist der dritte Text'],
        ];

        $this->Template->items = $items;
        $this->Template->headline = $this->headline;
        $this->Template->cssID = $this->cssID;
    }
}