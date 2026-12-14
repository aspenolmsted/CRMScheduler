<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$subpanel_layout['list_fields'] = array(
    'name' => array(
        'vname' => 'LBL_NAME',
        'widget_class' => 'SubPanelDetailViewLink',
        'width' => '16%',
    ),
    'schedule_block_name' => array(
        'vname' => 'LBL_SCHEDULE_BLOCK_NAME',
        'module' => 'crmsched_ScheduleBlocks',
        'id' => 'SCHEDULE_BLOCK_ID',
        'widget_class' => 'SubPanelDetailViewLink',
        'width' => '15%',
    ),
    'resource_name' => array(
        'vname' => 'LBL_RESOURCE_NAME',
        'module' => 'crmsched_Resources',
        'id' => 'RESOURCE_ID',
        'widget_class' => 'SubPanelDetailViewLink',
        'width' => '13%',
    ),
    'shift_contact_name' => array(
        'vname' => 'LBL_SHIFT_CONTACT_NAME',
        'module' => 'Contacts',
        'id' => 'SHIFT_CONTACT_ID',
        'widget_class' => 'SubPanelDetailViewLink',
        'width' => '13%',
    ),
    'shift_role' => array(
        'vname' => 'LBL_SHIFT_ROLE',
        'width' => '9%',
    ),
    'allocated_start' => array(
        'vname' => 'LBL_ALLOCATED_START',
        'width' => '11%',
    ),
    'allocated_end' => array(
        'vname' => 'LBL_ALLOCATED_END',
        'width' => '11%',
    ),
    'quantity_allocated' => array(
        'vname' => 'LBL_QUANTITY_ALLOCATED',
        'width' => '4%',
    ),
    'allocation_status' => array(
        'vname' => 'LBL_ALLOCATION_STATUS',
        'width' => '4%',
    ),
    'edit_button' => array(
        'vname' => 'LBL_EDIT_BUTTON',
        'widget_class' => 'SubPanelEditButton',
        'module' => 'crmsched_ResourceAllocations',
        'width' => '2%',
    ),
    'remove_button' => array(
        'vname' => 'LBL_REMOVE',
        'widget_class' => 'SubPanelRemoveButton',
        'module' => 'crmsched_ResourceAllocations',
        'width' => '2%',
    ),
);