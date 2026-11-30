<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$subpanel_layout['list_fields'] = array(
    'name' => array(
        'vname' => 'LBL_NAME',
        'widget_class' => 'SubPanelDetailViewLink',
        'width' => '22%',
    ),
    'schedule_block_name' => array(
        'vname' => 'LBL_SCHEDULE_BLOCK_NAME',
        'module' => 'crmsched_ScheduleBlocks',
        'id' => 'SCHEDULE_BLOCK_ID',
        'widget_class' => 'SubPanelDetailViewLink',
        'width' => '20%',
    ),
    'resource_name' => array(
        'vname' => 'LBL_RESOURCE_NAME',
        'module' => 'crmsched_Resources',
        'id' => 'RESOURCE_ID',
        'widget_class' => 'SubPanelDetailViewLink',
        'width' => '18%',
    ),
    'allocated_start' => array(
        'vname' => 'LBL_ALLOCATED_START',
        'width' => '14%',
    ),
    'allocated_end' => array(
        'vname' => 'LBL_ALLOCATED_END',
        'width' => '14%',
    ),
    'quantity_allocated' => array(
        'vname' => 'LBL_QUANTITY_ALLOCATED',
        'width' => '6%',
    ),
    'allocation_status' => array(
        'vname' => 'LBL_ALLOCATION_STATUS',
        'width' => '6%',
    ),
    'edit_button' => array(
        'vname' => 'LBL_EDIT_BUTTON',
        'widget_class' => 'SubPanelEditButton',
        'module' => 'crmsched_ResourceAllocations',
        'width' => '4%',
    ),
    'remove_button' => array(
        'vname' => 'LBL_REMOVE',
        'widget_class' => 'SubPanelRemoveButton',
        'module' => 'crmsched_ResourceAllocations',
        'width' => '4%',
    ),
);