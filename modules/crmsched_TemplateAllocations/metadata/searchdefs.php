<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$searchdefs['crmsched_TemplateAllocations'] = array(
    'layout' => array(
        'basic_search' => array(
            'name' => array('name' => 'name', 'label' => 'LBL_NAME', 'type' => 'name', 'default' => true, 'width' => '15%'),
        ),
        'advanced_search' => array(
            'name' => array('name' => 'name', 'label' => 'LBL_NAME', 'type' => 'name', 'default' => true, 'width' => '15%'),
            'resource_type' => array('name' => 'resource_type', 'label' => 'LBL_RESOURCE_TYPE', 'type' => 'enum', 'default' => true, 'width' => '15%'),
        ),
    ),
    'templateMeta' => array(
        'maxColumns' => '3',
        'maxColumnsBasic' => '4',
        'widths' => array('label' => '10', 'field' => '30'),
    ),
);
