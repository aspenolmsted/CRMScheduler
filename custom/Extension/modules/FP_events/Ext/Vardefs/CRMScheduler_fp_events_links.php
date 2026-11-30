<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$dictionary['FP_events']['fields']['fp_events_crmsched_scheduleblocks'] = array(
    'name' => 'fp_events_crmsched_scheduleblocks',
    'type' => 'link',
    'relationship' => 'fp_events_crmsched_scheduleblocks',
    'module' => 'crmsched_ScheduleBlocks',
    'bean_name' => 'crmsched_ScheduleBlocks',
    'source' => 'non-db',
    'vname' => 'LBL_CRMSCHED_SCHEDULEBLOCKS_SUBPANEL_TITLE',
);