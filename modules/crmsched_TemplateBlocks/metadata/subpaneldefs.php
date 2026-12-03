<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$layout_defs['crmsched_TemplateBlocks'] = array(
    'subpanel_setup' => array(
        'crmsched_templateblocks_crmsched_templateallocations' => array(
            'order' => 10,
            'module' => 'crmsched_TemplateAllocations',
            'subpanel_name' => 'default',
            'sort_order' => 'asc',
            'sort_by' => 'name',
            'title_key' => 'LBL_CRMSCHED_TEMPLATEALLOCATIONS_SUBPANEL_TITLE',
            'get_subpanel_data' => 'crmsched_templateblocks_crmsched_templateallocations',
            'top_buttons' => array(
                array('widget_class' => 'SubPanelTopButtonQuickCreate'),
            ),
        ),
    ),
);
