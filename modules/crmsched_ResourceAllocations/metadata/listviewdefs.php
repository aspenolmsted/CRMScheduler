<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$listViewDefs['crmsched_ResourceAllocations'] = array(
    'NAME' => array(
        'width' => '20%',
        'label' => 'LBL_NAME',
        'default' => true,
        'link' => true,
    ),
    'RESOURCE_NAME' => array(
        'width' => '15%',
        'label' => 'LBL_RESOURCE_NAME',
        'module' => 'crmsched_Resources',
        'id' => 'RESOURCE_ID',
        'link' => true,
        'default' => true,
    ),
    'SHIFT_CONTACT_NAME' => array(
        'width' => '15%',
        'label' => 'LBL_SHIFT_CONTACT_NAME',
        'module' => 'Contacts',
        'id' => 'SHIFT_CONTACT_ID',
        'link' => true,
        'default' => true,
    ),
    'SHIFT_ROLE' => array(
        'width' => '12%',
        'label' => 'LBL_SHIFT_ROLE',
        'default' => true,
    ),
    'SCHEDULE_BLOCK_NAME' => array(
        'width' => '15%',
        'label' => 'LBL_SCHEDULE_BLOCK_NAME',
        'module' => 'crmsched_ScheduleBlocks',
        'id' => 'SCHEDULE_BLOCK_ID',
        'link' => true,
        'default' => true,
    ),
    'ALLOCATED_START' => array(
        'width' => '12%',
        'label' => 'LBL_ALLOCATED_START',
        'default' => true,
    ),
    'ALLOCATED_END' => array(
        'width' => '12%',
        'label' => 'LBL_ALLOCATED_END',
        'default' => true,
    ),
    'QUANTITY_ALLOCATED' => array(
        'width' => '6%',
        'label' => 'LBL_QUANTITY_ALLOCATED',
        'default' => true,
    ),
    'ALLOCATION_STATUS' => array(
        'width' => '8%',
        'label' => 'LBL_ALLOCATION_STATUS',
        'default' => true,
    ),
    'HOURS_CREDITED' => array(
        'width' => '8%',
        'label' => 'LBL_HOURS_CREDITED',
        'default' => false,
    ),
);