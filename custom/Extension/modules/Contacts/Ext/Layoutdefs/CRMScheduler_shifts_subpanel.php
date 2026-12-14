<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$layout_defs['Contacts']['subpanel_setup']['contacts_crmsched_resourceallocations'] = array(
    'order' => 35,
    'module' => 'crmsched_ResourceAllocations',
    'subpanel_name' => 'default',
    'sort_order' => 'desc',
    'sort_by' => 'allocated_start',
    'title_key' => 'LBL_CRMSCHED_VOLUNTEER_SHIFTS_SUBPANEL_TITLE',
    'get_subpanel_data' => 'crmsched_resourceallocations',
    'top_buttons' => array(
        array(
            'widget_class' => 'SubPanelTopButtonQuickCreate',
        ),
        array(
            'widget_class' => 'SubPanelTopSelectButton',
            'mode' => 'MultiSelect',
        ),
    ),
);
