<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$searchdefs['crmsched_ScheduleBlocks'] = array(
    'layout' => array(
        'basic_search' => array(
            'name' => array(
                'name' => 'name',
                'label' => 'LBL_NAME',
                'type' => 'name',
                'default' => true,
                'width' => '15%',
            ),
            'phase_type' => array(
                'name' => 'phase_type',
                'label' => 'LBL_PHASE_TYPE',
                'type' => 'enum',
                'default' => true,
                'width' => '15%',
            ),
            'block_status' => array(
                'name' => 'block_status',
                'label' => 'LBL_BLOCK_STATUS',
                'type' => 'enum',
                'default' => true,
                'width' => '15%',
            ),
            'assigned_user_id' => array(
                'name' => 'assigned_user_id',
                'label' => 'LBL_ASSIGNED_TO_NAME',
                'type' => 'enum',
                'function' => array(
                    'name' => 'get_user_array',
                    'params' => array(false),
                ),
                'default' => true,
                'width' => '15%',
            ),
        ),
        'advanced_search' => array(
            'name' => array(
                'name' => 'name',
                'label' => 'LBL_NAME',
                'type' => 'name',
                'default' => true,
                'width' => '15%',
            ),
            'fp_event_name' => array(
                'name' => 'fp_event_name',
                'label' => 'LBL_FP_EVENT_NAME',
                'type' => 'relate',
                'displayParams' => array('useIdSearch' => true),
                'default' => true,
                'width' => '15%',
            ),
            'phase_type' => array(
                'name' => 'phase_type',
                'label' => 'LBL_PHASE_TYPE',
                'type' => 'enum',
                'default' => true,
                'width' => '15%',
            ),
            'block_status' => array(
                'name' => 'block_status',
                'label' => 'LBL_BLOCK_STATUS',
                'type' => 'enum',
                'default' => true,
                'width' => '15%',
            ),
            'start_datetime' => array(
                'name' => 'start_datetime',
                'label' => 'LBL_START_DATETIME',
                'type' => 'datetime',
                'default' => true,
                'width' => '15%',
            ),
            'end_datetime' => array(
                'name' => 'end_datetime',
                'label' => 'LBL_END_DATETIME',
                'type' => 'datetime',
                'default' => true,
                'width' => '15%',
            ),
            'assigned_user_id' => array(
                'name' => 'assigned_user_id',
                'label' => 'LBL_ASSIGNED_TO_NAME',
                'type' => 'enum',
                'function' => array(
                    'name' => 'get_user_array',
                    'params' => array(false),
                ),
                'default' => true,
                'width' => '15%',
            ),
        ),
    ),
    'templateMeta' => array(
        'maxColumns' => '3',
        'maxColumnsBasic' => '4',
        'widths' => array(
            'label' => '10',
            'field' => '30',
        ),
    ),
);