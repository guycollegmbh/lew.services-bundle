<?php

declare(strict_types=1);

namespace guycollegmbh\ServicesBundle\Module;

use Contao\Module;
use Contao\BackendTemplate;
use Contao\FrontendTemplate;
use Contao\System;
use Contao\StringUtil;

class ServicesModule extends Module
{
    protected $strTemplate = 'mod_services';

    <?php
// ServicesModule.php

    public function generate()
    {
        if (System::getContainer()->get('contao.routing.scope_matcher')->isBackendRequest(System::getContainer()->get('request_stack')->getCurrentRequest())) {
            // ... backend code ...
        }

        // Add debugging
        echo '<pre>';
        echo "Template path: " . __DIR__ . "/../Resources/contao/templates/mod_services.html5\n";
        echo "Template exists: " . (file_exists(__DIR__ . "/../Resources/contao/templates/mod_services.html5") ? 'true' : 'false') . "\n";
        echo "Template readable: " . (is_readable(__DIR__ . "/../Resources/contao/templates/mod_services.html5") ? 'true' : 'false') . "\n";
        var_dump(scandir(__DIR__ . "/../Resources/contao/templates/"));
        die();

        return parent::generate();
    }

    protected function compile()
    {
        $this->Template->message = 'Hello World';
    }
}