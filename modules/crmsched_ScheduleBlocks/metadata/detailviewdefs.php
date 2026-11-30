<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$viewdefs['crmsched_ScheduleBlocks']['DetailView'] = array(
    'templateMeta' => array(
        'form' => array(
            'buttons' => array(
                'EDIT',
                'DUPLICATE',
                'DELETE',
                'FIND_DUPLICATES',
            ),
        ),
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
                ),
                array(
                    'name' => 'end_datetime',
                    'label' => 'LBL_END_DATETIME',
                ),
            ),
            array(
                array(
                    'name' => 'assigned_user_name',
                    'label' => 'LBL_ASSIGNED_TO_NAME',
                ),
                array(
                    'name' => 'date_modified',
                    'customCode' => '{$fields.date_modified.value} {$APP.LBL_BY} {$fields.modified_by_name.value}',
                    'label' => 'LBL_DATE_MODIFIED',
                ),
            ),
        ),
        'lbl_description_information' => array(
            array(
                array(
                    'name' => 'description',
                    'label' => 'LBL_DESCRIPTION',
                ),
                array(
                    'name' => 'date_entered',
                    'customCode' => '{$fields.date_entered.value} {$APP.LBL_BY} {$fields.created_by_name.value}',
                    'label' => 'LBL_DATE_ENTERED',
                ),
            ),
        ),
    ),
);