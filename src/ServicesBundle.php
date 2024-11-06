<?php

declare(strict_types=1);

/*
 * This file is part of Services Bundle.
 *
 * (c) GUYCOLLE GMBH / Patrick Grob
 *
 * @license LGPL-3.0-or-later
 */

namespace guycollegmbh\ServicesBundle;

use Symfony\Component\HttpKernel\Bundle\Bundle;

class GuycollegmbhServicesBundle extends Bundle
{
    public function getPath(): string
    {
        return \dirname(__DIR__);
    }
}