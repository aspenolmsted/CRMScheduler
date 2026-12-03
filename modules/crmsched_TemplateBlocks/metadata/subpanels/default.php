<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$subpanel_layout['list_fields'] = array(
    'name' => array('vname' => 'LBL_NAME', 'widget_class' => 'SubPanelDetailViewLink', 'width' => '25%'),
    'phase_type' => array('vname' => 'LBL_PHASE_TYPE', 'width' => '15%'),
    'start_offset_minutes' => array('vname' => 'LBL_START_OFFSET_MINUTES', 'width' => '15%'),
    'end_offset_minutes' => array('vname' => 'LBL_END_OFFSET_MINUTES', 'width' => '15%'),
    'edit_button' => array('vname' => 'LBL_EDIT_BUTTON', 'widget_class' => 'SubPanelEditButton', 'module' => 'crmsched_TemplateBlocks', 'width' => '4%'),
    'remove_button' => array('vname' => 'LBL_REMOVE', 'widget_class' => 'SubPanelRemoveButton', 'module' => 'crmsched_TemplateBlocks', 'width' => '4%'),
);
