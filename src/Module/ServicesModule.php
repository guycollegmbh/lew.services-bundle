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
use Contao\CoreBundle\Framework\ContaoFramework;
use Symfony\Component\DependencyInjection\ContainerInterface;

class ServicesModule extends Module
{
    /**
     * Template
     * @var string
     */
    protected $strTemplate = 'mod_services';

    /**
     * @var ContaoFramework
     */
    private ContaoFramework $framework;

    /**
     * @var ContainerInterface
     */
    private ContainerInterface $container;

    public function __construct(ModuleModel $objModule, string $strColumn = 'main', ContaoFramework $framework = null, ContainerInterface $container = null)
    {
        parent::__construct($objModule, $strColumn);

        if ($framework === null) {
            $framework = System::getContainer()->get('contao.framework');
        }
        if ($container === null) {
            $container = System::getContainer();
        }

        $this->framework = $framework;
        $this->container = $container;
    }

    /**
     * Display a wildcard in the back end
     */
    public function generate(): string
    {
        $request = $this->container->get('request_stack')->getCurrentRequest();
        
        if ($this->container->get('contao.routing.scope_matcher')->isBackendRequest($request)) {
            $template = new BackendTemplate('be_wildcard');
            $template->wildcard = '### SERVICES MODULE ###';
            $template->title = $this->headline;
            $template->id = $this->id;
            $template->link = $this->name;
            $template->href = 'contao/main.php?do=themes&amp;table=tl_module&amp;act=edit&amp;id=' . $this->id;

            return $template->parse();
        }

        if (!$this->strTemplate) {
            throw new \RuntimeException('No template specified');
        }

        return parent::generate();
    }

    /**
     * Generate the module
     */
    protected function compile(): void
    {
        // Initialize the framework
        $this->framework->initialize();

        // Load language file for translations
        $this->framework->getAdapter(System::class)->loadLanguageFile('default');

        // Get the root folder for services
        $serviceFolder = $this->services_folder ?: 'services';
        
        // Initialize arrays for template data
        $services = [];
        $categories = [];

        // Get all service items
        if ($this->services_data) {
            $serviceItems = StringUtil::deserialize($this->services_data, true);
            
            foreach ($serviceItems as $item) {
                $service = [
                    'title' => $item['title'] ?? '',
                    'description' => $item['description'] ?? '',
                    'category' => $item['category'] ?? '',
                    'price' => $item['price'] ?? '',
                    'duration' => $item['duration'] ?? '',
                ];

                // Handle service image
                if (!empty($item['image'])) {
                    $fileModel = FilesModel::findByUuid($item['image']);
                    if ($fileModel !== null) {
                        $service['image'] = [
                            'src' => $fileModel->path,
                            'alt' => $fileModel->meta['alt'] ?? $service['title'],
                            'title' => $fileModel->meta['title'] ?? $service['title']
                        ];
                    }
                }

                // Collect categories for filtering
                if (!empty($service['category']) && !in_array($service['category'], $categories)) {
                    $categories[] = $service['category'];
                }

                $services[] = $service;
            }
        }

        // Sort services by category if specified
        if ($this->services_sort_by_category) {
            usort($services, function($a, $b) {
                return strcmp($a['category'], $b['category']);
            });
        }

        // Pass data to template
        $this->Template->services = $services;
        $this->Template->categories = $categories;
        $this->Template->headline = $this->headline;
        $this->Template->showCategories = $this->services_show_categories;
        $this->Template->enableFiltering = $this->services_enable_filtering;
        $this->Template->cssID = $this->cssID;
        $this->Template->class = $this->class;
    }
}