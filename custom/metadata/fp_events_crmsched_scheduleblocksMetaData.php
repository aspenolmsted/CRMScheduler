<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$dictionary['fp_events_crmsched_scheduleblocks'] = array(
    'true_relationship_type' => 'one-to-many',
    'relationships' => array(
        'fp_events_crmsched_scheduleblocks' => array(
            'lhs_module' => 'FP_events',
            'lhs_table' => 'fp_events',
            'lhs_key' => 'id',
            'rhs_module' => 'crmsched_ScheduleBlocks',
            'rhs_table' => 'crmsched_scheduleblocks',
            'rhs_key' => 'fp_event_id',
            'relationship_type' => 'one-to-many',
        ),
    ),
    'table' => 'crmsched_scheduleblocks',
    'fields' => array(),
    'indices' => array(),
);