<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$listViewDefs['crmsched_TemplateAllocations'] = array(
    'NAME' => array('width' => '25%', 'label' => 'LBL_NAME', 'default' => true, 'link' => true),
    'TEMPLATE_BLOCK_NAME' => array(
        'width' => '22%',
        'label' => 'LBL_TEMPLATE_BLOCK_NAME',
        'module' => 'crmsched_TemplateBlocks',
        'id' => 'TEMPLATE_BLOCK_ID',
        'link' => true,
        'default' => true,
    ),
    'RESOURCE_TYPE' => array('width' => '15%', 'label' => 'LBL_RESOURCE_TYPE', 'default' => true),
    'QUANTITY_ALLOCATED' => array('width' => '10%', 'label' => 'LBL_QUANTITY_ALLOCATED', 'default' => true),
);
