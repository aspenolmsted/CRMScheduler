<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$searchFields['crmsched_ScheduleBlocks'] = array(
    'name' => array('query_type' => 'default'),
    'fp_event_name' => array('query_type' => 'default'),
    'fp_event_id' => array('query_type' => 'default', 'operator' => '='),
    'phase_type' => array('query_type' => 'default'),
    'block_status' => array('query_type' => 'default'),
    'start_datetime' => array('query_type' => 'default'),
    'end_datetime' => array('query_type' => 'default'),
    'assigned_user_id' => array('query_type' => 'default'),
);
