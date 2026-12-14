<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$subpanel_layout['list_fields'] = array(
    'name' => array('vname' => 'LBL_NAME', 'widget_class' => 'SubPanelDetailViewLink', 'width' => '30%'),
    'resource_type' => array('vname' => 'LBL_RESOURCE_TYPE', 'width' => '20%'),
    'quantity_allocated' => array('vname' => 'LBL_QUANTITY_ALLOCATED', 'width' => '10%'),
    'shift_role' => array('vname' => 'LBL_SHIFT_ROLE', 'width' => '15%'),
    'allocation_status' => array('vname' => 'LBL_ALLOCATION_STATUS', 'width' => '12%'),
    'edit_button' => array('vname' => 'LBL_EDIT_BUTTON', 'widget_class' => 'SubPanelEditButton', 'module' => 'crmsched_TemplateAllocations', 'width' => '4%'),
    'remove_button' => array('vname' => 'LBL_REMOVE', 'widget_class' => 'SubPanelRemoveButton', 'module' => 'crmsched_TemplateAllocations', 'width' => '4%'),
);
