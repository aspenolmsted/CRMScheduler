<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$listViewDefs['crmsched_TemplateBlocks'] = array(
    'NAME' => array('width' => '25%', 'label' => 'LBL_NAME', 'default' => true, 'link' => true),
    'TEMPLATE_NAME' => array(
        'width' => '20%',
        'label' => 'LBL_TEMPLATE_NAME',
        'module' => 'crmsched_ScheduleTemplates',
        'id' => 'TEMPLATE_ID',
        'link' => true,
        'default' => true,
    ),
    'PHASE_TYPE' => array('width' => '12%', 'label' => 'LBL_PHASE_TYPE', 'default' => true),
    'START_OFFSET_MINUTES' => array('width' => '12%', 'label' => 'LBL_START_OFFSET_MINUTES', 'default' => true),
    'END_OFFSET_MINUTES' => array('width' => '12%', 'label' => 'LBL_END_OFFSET_MINUTES', 'default' => true),
);
