<?php
/*
 * Copyright GUYCOLLE GMBH
 */

 use Contao\Backend;
 use Contao\BackendUser;
 use Contao\Config;
 use Contao\CoreBundle\Security\ContaoCorePermissions;
 use Contao\Database;
 use Contao\DataContainer;
 use Contao\Date;
 use Contao\DC_Table;
 use Contao\Input;
 use Contao\LayoutModel;
 use Contao\PageModel;
 use Contao\StringUtil;
 use Contao\System;

/**
 * Services DCA
 *
 * @author GUYCOLLE GMBH / Patrick Grob
 */

$GLOBALS['TL_DCA']['tl_services'] = [
    'config' => [
        'dataContainer' => DC_Table::class,
        'enableVersioning' => true,
        'switchToEdit' => true,
        'sql' => [
            'keys' => [
                'id' => 'primary',
                'tstamp' => 'index',
            ],
        ],
    ],
	'list' => [
        'sorting' => [
            'mode' => DataContainer::MODE_SORTED,
            'fields' => ['name'],
            'flag' => DataContainer::SORT_INITIAL_LETTER_ASC,
            'panelLayout' => 'search,limit'
        ],
        'label' => [
            'fields' => ['name'],
            'format' => '%s',
        ],
        'operations' => [
			'editheader' => array(
				'label' => &$GLOBALS['TL_LANG']['tl_services']['editheader'],
				'href' => 'act=edit',
				'icon' => version_compare(\Contao\CoreBundle\ContaoCoreBundle::getVersion(), '5.0', '<') ? 'header.svg' : 'edit.svg',
				'attributes' => 'class="edit-header"',
			),
			'copy' => array(
				'label' => &$GLOBALS['TL_LANG']['tl_services']['copy'],
				'href' => 'act=paste&amp;mode=copy',
				'icon' => 'copy.gif',
			),
			'cut' => array(
				'label' => &$GLOBALS['TL_LANG']['tl_services']['cut'],
				'href' => 'act=paste&amp;mode=cut',
				'icon' => 'cut.gif',
			),
			'delete' => array(
				'label' => &$GLOBALS['TL_LANG']['tl_services']['delete'],
				'href' => 'act=delete',
				'icon' => 'delete.gif',
				'attributes' => 'onclick="if(!confirm(\'' . ($GLOBALS['TL_LANG']['MSC']['deleteConfirm'] ?? '') . '\'))return false;Backend.getScrollOffset()"',
			),
			'show' => array(
				'label' => &$GLOBALS['TL_LANG']['tl_services']['show'],
				'href' => 'act=show',
				'icon' => 'show.gif',
            ),
            'toggle' => array(
                'href' => 'act=toggle&field=published',
                'icon' => 'visible.svg',
                'button_callback' => array('tl_services', 'toggleIcon')
            ),
        ],
    ],
	'fields' => [
        'id' => [
            'sql' => ['type' => 'integer', 'unsigned' => true, 'autoincrement' => true],
        ],
        'tstamp' => [
            'sql' => ['type' => 'integer', 'unsigned' => true, 'default' => 0]
        ],
        'name' => [
            'label' => &$GLOBALS['TL_LANG']['tl_services']['name'],
            'search' => true,
            'inputType' => 'text',
            'eval' => ['tl_class' => 'w50', 'maxlength' => 255, 'mandatory' => true],
            'sql' => ['type' => 'string', 'length' => 255, 'default' => '']
        ],
        'beschreibung' => [
            'label' => &$GLOBALS['TL_LANG']['tl_services']['beschreibung'],
            'search' => true,
            'inputType' => 'textarea',
            'eval' => [
                'rte' => 'tinyMCE',
                'tl_class' => 'w100 clr'
            ],
            'sql' => [
                'type' => 'text',
                'notnull' => false,
            ],
        ],
        'zuweisendestelle' => [
            'label' => &$GLOBALS['TL_LANG']['tl_services']['zuweisendestelle'],
            'search' => true,
            'inputType' => 'select',
            'eval' => ['tl_class' => 'w50 clr', 'maxlength' => 255,'includeBlankOption' => true,],
            'sql' => ['type' => 'string', 'length' => 255, 'default' => '']
        ],
        'wohnkanton' => [
            'label' => &$GLOBALS['TL_LANG']['tl_services']['wohnkanton'],
            'search' => true,
            'inputType' => 'text',
            'eval' => ['tl_class' => 'w50', 'maxlength' => 255],
            'sql' => ['type' => 'string', 'length' => 255, 'default' => '']
        ],
        'zielgruppe' => [
            'label' => &$GLOBALS['TL_LANG']['tl_services']['zielgruppe'],
            'search' => true,
            'inputType' => 'select',
            'eval' => ['tl_class' => 'w50 clr', 'maxlength' => 255,'includeBlankOption' => true,],
            'sql' => ['type' => 'string', 'length' => 255, 'default' => '']
        ],
        'detailseite' => [
            'label' => &$GLOBALS['TL_LANG']['tl_services']['detailseite'],
            'search' => true,
            'inputType'     => 'pageTree',
            'rootNodes'     => array(4),
			'eval'          => array('fieldType'=>'radio', 'tl_class'=>'clr'),
			'sql'           => "blob NULL"
        ],
        'linkueberschrift' => [
            'label' => &$GLOBALS['TL_LANG']['tl_services']['linkueberschrift'],
            'search' => true,
            'inputType' => 'text',
            'eval' => ['tl_class' => 'w50', 'maxlength' => 255],
            'sql' => ['type' => 'string', 'length' => 255, 'default' => '']
        ],
        'links' => [
            'label'     => &$GLOBALS['TL_LANG']['tl_services']['links'],
            'exclude'   => true,
            'inputType' => 'multiColumnWizard',
            'eval'      => [
                'columnFields' => [
                    'linktext'      => [
                        'label'     => &$GLOBALS['TL_LANG']['tl_services']['linktext'],
                        'exclude'   => true,
                        'inputType' => 'text',
                        'eval'      => [
                            'style' => 'width:450px',
                        ],
                    ],
                    'linktitel'      => [
                        'label'     => &$GLOBALS['TL_LANG']['tl_services']['linktitel'],
                        'exclude'   => true,
                        'inputType' => 'text',
                        'eval'      => [
                            'style'  => 'width:450px',
                        ],
                    ],
                    'linkurl' => [
                        'label'     => &$GLOBALS['TL_LANG']['tl_services']['linkurl'],
                        'exclude'   => true,
                        'inputType'     => 'pageTree',
                        'eval'          => array('fieldType'=>'radio', 'tl_class'=>'clr'),
                    ],
                ],
                'tl_class' => 'clr',
            ],
            'sql'       => 'blob NULL',
        ],
        'published' => [
            'label' => &$GLOBALS['TL_LANG']['tl_services']['published'],
            'inputType' => 'checkbox',
            'toggle' => true,
            'eval' => array('tl_class' => 'clr'),
            'sql' => [
            'type' => 'boolean',
            'default' => true,
            ],
        ],
    ],
	'palettes' => [
        'default' => '{beschreibung_legend},name,beschreibung;{zusaetlicheinformationen_legend},wohnkanton,zuweisendestelle,zielgruppe;{detailseite_legend},detailseite;{links_legend},linkueberschrift,links;{published_legend},published'
    ],
];

class tl_services extends System 
{
    public function toggleIcon($row, $href, $label, $title, $icon, $attributes)
    {
        $this->import('BackendUser', 'User');

        if (strlen($this->Input->get('tid')))
        {
            $this->toggleVisibility($this->Input->get('tid'), ($this->Input->get('state') == 0));
            $this->redirect($this->getReferer());
        }

        // Check permissions AFTER checking the tid, so hacking attempts are logged
        if (!$this->User->isAdmin && !$this->User->hasAccess('tl_jobs::published', 'alexf'))
        {
            return '';
        }

        $href .= '&amp;id='.$this->Input->get('id').'&amp;tid='.$row['id'].'&amp;state='.$row[''];

        if (!$row['published'])
        {
            $icon = 'invisible.gif';
        }

        return '<a href="'.$this->addToUrl($href).'" title="'.specialchars($title).'"'.$attributes.'>'.$this->generateImage($icon, $label).'</a> ';
	}
}