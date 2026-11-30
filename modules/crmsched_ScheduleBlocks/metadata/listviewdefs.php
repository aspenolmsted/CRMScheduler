<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$listViewDefs['crmsched_ScheduleBlocks'] = array(
    'NAME' => array(
        'width' => '22%',
        'label' => 'LBL_NAME',
        'default' => true,
        'link' => true,
    ),
    'FP_EVENT_NAME' => array(
        'width' => '18%',
        'label' => 'LBL_FP_EVENT_NAME',
        'module' => 'FP_events',
        'id' => 'FP_EVENT_ID',
        'link' => true,
        'default' => true,
    ),
    'PHASE_TYPE' => array(
        'width' => '12%',
        'label' => 'LBL_PHASE_TYPE',
        'default' => true,
    ),
    'START_DATETIME' => array(
        'width' => '15%',
        'label' => 'LBL_START_DATETIME',
        'default' => true,
    ),
    'END_DATETIME' => array(
        'width' => '15%',
        'label' => 'LBL_END_DATETIME',
        'default' => true,
    ),
    'BLOCK_STATUS' => array(
        'width' => '10%',
        'label' => 'LBL_BLOCK_STATUS',
        'default' => true,
    ),
    'ASSIGNED_USER_NAME' => array(
        'width' => '8%',
        'label' => 'LBL_ASSIGNED_TO_NAME',
        'module' => 'Users',
        'id' => 'ASSIGNED_USER_ID',
        'default' => false,
    ),
);