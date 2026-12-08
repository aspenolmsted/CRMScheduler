<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$layout_defs['crmsched_ScheduleTemplates'] = array(
    'subpanel_setup' => array(
        'crmsched_scheduletemplates_crmsched_templateblocks' => array(
            'order' => 10,
            'module' => 'crmsched_TemplateBlocks',
            'subpanel_name' => 'default',
            'sort_order' => 'asc',
            'sort_by' => 'start_offset_minutes',
            'title_key' => 'LBL_CRMSCHED_TEMPLATEBLOCKS_SUBPANEL_TITLE',
            'get_subpanel_data' => 'crmsched_scheduletemplates_crmsched_templateblocks',
            'top_buttons' => array(
                array('widget_class' => 'SubPanelTopCreateTemplateBlock'),
            ),
        ),
    ),
);
