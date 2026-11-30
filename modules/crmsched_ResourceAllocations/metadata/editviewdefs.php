<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$viewdefs['crmsched_ResourceAllocations']['EditView'] = array(
    'templateMeta' => array(
        'maxColumns' => '2',
        'widths' => array(
            array('label' => '10', 'field' => '30'),
            array('label' => '10', 'field' => '30'),
        ),
        'useTabs' => false,
        'tabDefs' => array(
            'DEFAULT' => array(
                'newTab' => false,
                'panelDefault' => 'expanded',
            ),
            'LBL_WINDOW_AND_QUANTITY' => array(
                'newTab' => false,
                'panelDefault' => 'expanded',
            ),
            'LBL_DESCRIPTION_INFORMATION' => array(
                'newTab' => false,
                'panelDefault' => 'expanded',
            ),
        ),
        'syncDetailEditViews' => true,
    ),
    'panels' => array(
        'default' => array(
            array(
                array(
                    'name' => 'name',
                    'label' => 'LBL_NAME',
                    'displayParams' => array(
                        'required' => true,
                    ),
                ),
                array(
                    'name' => 'allocation_status',
                    'label' => 'LBL_ALLOCATION_STATUS',
                ),
            ),
            array(
                array(
                    'name' => 'schedule_block_name',
                    'label' => 'LBL_SCHEDULE_BLOCK_NAME',
                ),
                array(
                    'name' => 'resource_name',
                    'label' => 'LBL_RESOURCE_NAME',
                ),
            ),
        ),
        'lbl_window_and_quantity' => array(
            array(
                array(
                    'name' => 'allocated_start',
                    'label' => 'LBL_ALLOCATED_START',
                    'type' => 'datetimecombo',
                    'displayParams' => array(
                        'show_time' => true,
                    ),
                ),
                array(
                    'name' => 'allocated_end',
                    'label' => 'LBL_ALLOCATED_END',
                    'type' => 'datetimecombo',
                    'displayParams' => array(
                        'show_time' => true,
                    ),
                ),
                array(
                    array(
                        'name' => 'quantity_allocated',
                        'label' => 'LBL_QUANTITY_ALLOCATED',
                    ),
                    array(
                        'name' => 'assigned_user_name',
                        'label' => 'LBL_ASSIGNED_TO_NAME',
                    ),
                ),
            ),
            'lbl_description_information' => array(
                array(
                    array(
                        'name' => 'description',
                        'label' => 'LBL_DESCRIPTION',
                    ),
                ),
            ),
        ),
    )
);
