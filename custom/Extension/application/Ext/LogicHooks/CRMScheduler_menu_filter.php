<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$hook_array['after_entry_point'][] = array(
    10,
    'CRMScheduler Menu Filter Guard',
    'modules/crmsched_Resources/CRMSchedulerMenuInstaller.php',
    'CRMSchedulerMenuInstaller',
    'ensureRuntimeMenuFilter',
);
