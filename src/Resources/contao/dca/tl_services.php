<?php
/**
 * Table tl_bllcase
 */
$GLOBALS['TL_DCA']['tl_services'] = array
(
	// Config
	'config'   => array
	(
		'dataContainer'    => 'Table',
		'enableVersioning' => true,
		'sql'              => array
		(
			'keys' => array
			(
				'id' => 'primary',
			)
		),
	),
	// List
	'list'     => array
	(
		'sorting'           => array
			(
				'mode'        => 1,
				'fields'      => array('title'),
				'panelLayout' => 'filter;sort,search',
				'flag'		=> '12',
			),
		'label'             => array
			(
				'fields' 		=> array('title'),
				'showColumns'	=> true,
			),
		'global_operations' => array
		(
			'all' => array
			(
				'label'      => $GLOBALS['TL_LANG']['MSC']['all'],
				'href'       => 'act=select',
				'class'      => 'header_edit_all',
				'attributes' => 'onclick="Backend.getScrollOffset()" accesskey="e"'
			)
		),
		'operations'        => array
		(
			'edit'   => array
			(
				'label' => $GLOBALS['TL_LANG']['tl_services']['edit'],
				'href'  => 'act=edit',
				'icon'  => 'edit.gif'
			),
			'copy' => array
			(
				'href'	=> 'act=copy',
				'icon'	=> 'copy.svg'
			),
			'delete' => array
			(
				'label'      => $GLOBALS['TL_LANG']['tl_services']['delete'],
				'href'       => 'act=delete',
				'icon'       => 'delete.gif',
				'attributes' => 'onclick="if(!confirm(\'' . $GLOBALS['TL_LANG']['MSC']['deleteConfirm'] . '\'))return false;Backend.getScrollOffset()"'
			),
			'show'   => array
			(
				'label'      => $GLOBALS['TL_LANG']['tl_services']['show'],
				'href'       => 'act=show',
				'icon'       => 'show.gif',
				'attributes' => 'style="margin-right:3px"'
			),
		)
	),
	// Palettes
	'palettes' => array
	(
		'default'       => '{legend_personal_data},title'
	),
	// Fields
	'fields'   => array
	(
		'id'     => array
		(
			'sql' => "int(10) unsigned NOT NULL auto_increment"
		),
		'sorting'     => array
		(
			'sql' => "int(10) unsigned NOT NULL default '0'"
		),
		'tstamp' => array
		(
			'sql' => "int(10) unsigned NOT NULL default '0'"
		),
		'title'  => array
		(
			'label'     	  => $GLOBALS['TL_LANG']['tl_services']['title'],
			'filter'          => false,
			'exclude'         => true,
			'search'          => true,
			'sorting'         => true,
			'inputType' 	  => 'text',
			'flag'      	  => 1,
			'eval'            => array('unique'=>true,'tl_class'=>'w50 clr'),
			'sql'             => "varchar(255) NOT NULL default ''",
		),
		'salary_request'  => array
		(
			'label'     	  => $GLOBALS['TL_LANG']['tl_bllcase']['salary_request'],
			'filter'          => false,
			'exclude'   	  => true,
			'search'          => false,
			'sorting'         => false,
			'inputType'       => 'select',
			'options_callback'=> array('tl_bllcase_functions','getSalary_request'),
			'eval'            => array('mandatory'=>true,'tl_class'=>'w50'),
			'sql'             => "int(10) unsigned NOT NULL default '0'"
		)
	)
);