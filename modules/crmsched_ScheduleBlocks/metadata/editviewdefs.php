<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$viewdefs['crmsched_ScheduleBlocks']['EditView'] = array(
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
            'LBL_TIMING_AND_STATUS' => array(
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
                    'name' => 'fp_event_name',
                    'label' => 'LBL_FP_EVENT_NAME',
                ),
            ),
            array(
                array(
                    'name' => 'phase_type',
                    'label' => 'LBL_PHASE_TYPE',
                ),
                array(
                    'name' => 'block_status',
                    'label' => 'LBL_BLOCK_STATUS',
                ),
            ),
        ),
        'lbl_timing_and_status' => array(
            array(
                array(
                    'name' => 'start_datetime',
                    'label' => 'LBL_START_DATETIME',
                    'type' => 'datetimecombo',
                    'displayParams' => array(
                        'show_time' => true,
                    ),

                ),
                array(
                    'name' => 'end_datetime',
                    'label' => 'LBL_END_DATETIME',
                    'type' => 'datetimecombo',
                    'displayParams' => array(
                        'show_time' => true,
                    ),
                ),
            ),
            array(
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
);
