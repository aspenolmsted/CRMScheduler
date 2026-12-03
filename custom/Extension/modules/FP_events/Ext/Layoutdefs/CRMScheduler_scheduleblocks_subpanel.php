<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$layout_defs['FP_events']['subpanel_setup']['fp_events_crmsched_scheduleblocks'] = array(
    'order' => 30,
    'module' => 'crmsched_ScheduleBlocks',
    'subpanel_name' => 'default',
    'sort_order' => 'asc',
    'sort_by' => 'start_datetime',
    'title_key' => 'LBL_CRMSCHED_SCHEDULEBLOCKS_SUBPANEL_TITLE',
    'get_subpanel_data' => 'fp_events_crmsched_scheduleblocks',
    'top_buttons' => array(
        array(
            'widget_class' => 'SubPanelTopApplyTemplateButton',
        ),
        array(
            'widget_class' => 'SubPanelTopButtonQuickCreate',
        ),
        array(
            'widget_class' => 'SubPanelTopSelectButton',
            'mode' => 'MultiSelect',
        ),
    ),
);