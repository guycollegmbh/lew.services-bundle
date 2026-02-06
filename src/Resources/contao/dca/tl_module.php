<?php

use Contao\Controller;
use Contao\DataContainer;

// Palette for the 'Lernwerk Angebote' module type (registered in config.php)
$GLOBALS['TL_DCA']['tl_module']['palettes']['Lernwerk Angebote'] =
    '{title_legend},name,headline,type;{template_legend:hide},customTpl;{protected_legend:hide},protected;{expert_legend:hide},guests,cssID';

// Palette for the 'services' module type (registered via service tag)
$GLOBALS['TL_DCA']['tl_module']['palettes']['services'] =
    '{title_legend},name,headline,type;{template_legend:hide},customTpl;{protected_legend:hide},protected;{expert_legend:hide},guests,cssID';

// Filter template options to show only mod_services* templates for this module type
$GLOBALS['TL_DCA']['tl_module']['config']['onload_callback'][] = static function (DataContainer $dc): void {
    if (!$dc->id) {
        return;
    }

    $type = \Contao\Database::getInstance()
        ->prepare("SELECT type FROM tl_module WHERE id=?")
        ->execute($dc->id)
        ->type;

    if (in_array($type, ['services', 'Lernwerk Angebote'], true)) {
        $GLOBALS['TL_DCA']['tl_module']['fields']['customTpl']['options_callback'] = static function () {
            return Controller::getTemplateGroup('mod_services');
        };
    }
};
