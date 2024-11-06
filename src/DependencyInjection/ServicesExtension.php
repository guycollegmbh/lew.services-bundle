<?php

declare(strict_types=1);

/*
 * This file is part of Services Bundle.
 *
 * (c) GUYCOLLE GMBH / Patrick Grob
 *
 * @license LGPL-3.0-or-later
 */

namespace guycollegmbh\ServicesBundle\DependencyInjection;

use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;

class ServicesExtension extends Extension
{
    public function load(array $configs, ContainerBuilder $container): void
    {
        $loader = new YamlFileLoader(
            $container,
            // Navigate from current file location (DependencyInjection/) up to bundle root
            new FileLocator(__DIR__ . '/../../config')
        );

        $loader->load('services.yaml');
    }
}