<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$listViewDefs['crmsched_ScheduleTemplates'] = array(
    'NAME' => array(
        'width' => '40%',
        'label' => 'LBL_NAME',
        'default' => true,
        'link' => true,
    ),
    'IS_ACTIVE' => array(
        'width' => '10%',
        'label' => 'LBL_IS_ACTIVE',
        'default' => true,
    ),
    'ASSIGNED_USER_NAME' => array(
        'width' => '15%',
        'label' => 'LBL_ASSIGNED_TO_NAME',
        'module' => 'Users',
        'id' => 'ASSIGNED_USER_ID',
        'default' => true,
    ),
);
