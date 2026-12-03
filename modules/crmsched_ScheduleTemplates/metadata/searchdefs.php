<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$searchdefs['crmsched_ScheduleTemplates'] = array(
    'layout' => array(
        'basic_search' => array(
            'name' => array('name' => 'name', 'label' => 'LBL_NAME', 'type' => 'name', 'default' => true, 'width' => '15%'),
        ),
        'advanced_search' => array(
            'name' => array('name' => 'name', 'label' => 'LBL_NAME', 'type' => 'name', 'default' => true, 'width' => '15%'),
            'is_active' => array('name' => 'is_active', 'label' => 'LBL_IS_ACTIVE', 'type' => 'bool', 'default' => true, 'width' => '15%'),
        ),
    ),
    'templateMeta' => array(
        'maxColumns' => '3',
        'maxColumnsBasic' => '4',
        'widths' => array('label' => '10', 'field' => '30'),
    ),
);
