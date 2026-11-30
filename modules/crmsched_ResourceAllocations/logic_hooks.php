<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$hook_version = 1;
$hook_array = array();

$hook_array['before_save'] = array();
$hook_array['before_save'][] = array(
    10,
    'CRMScheduler Resource Conflict Check',
    'modules/crmsched_ResourceAllocations/hooks/CRMSchedulerConflictChecker.php',
    'CRMSchedulerConflictChecker',
    'checkResourceConflict',
);