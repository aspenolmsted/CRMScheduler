<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$subpanel_layout['list_fields'] = array(
    'name' => array('vname' => 'LBL_NAME', 'widget_class' => 'SubPanelDetailViewLink', 'width' => '25%'),
    'phase_type' => array('vname' => 'LBL_PHASE_TYPE', 'width' => '15%'),
    'start_datetime' => array('vname' => 'LBL_START_DATETIME', 'width' => '18%'),
    'end_datetime' => array('vname' => 'LBL_END_DATETIME', 'width' => '18%'),
    'block_status' => array('vname' => 'LBL_BLOCK_STATUS', 'width' => '10%'),
    'edit_button' => array('vname' => 'LBL_EDIT_BUTTON', 'widget_class' => 'SubPanelEditButton', 'module' => 'crmsched_ScheduleBlocks', 'width' => '4%'),
    'remove_button' => array('vname' => 'LBL_REMOVE', 'widget_class' => 'SubPanelRemoveButton', 'module' => 'crmsched_ScheduleBlocks', 'width' => '4%'),
);
