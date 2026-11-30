<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

global $mod_strings, $app_strings, $current_user;

if (ACLController::checkAccess('crmsched_Resources', 'edit', true)) {
    $module_menu[] = array(
        'index.php?module=crmsched_Resources&action=EditView&return_module=crmsched_Resources&return_action=DetailView',
        $mod_strings['LBL_NEW_RESOURCE_BUTTON_LABEL'],
        'Create',
        'crmsched_Resources',
    );
}

if (ACLController::checkAccess('crmsched_Resources', 'list', true)) {
    $module_menu[] = array(
        'index.php?module=crmsched_Resources&action=index&return_module=crmsched_Resources&return_action=DetailView',
        $mod_strings['LBL_VIEW_RESOURCES_BUTTON_LABEL'],
        'List',
        'crmsched_Resources',
    );
}

if (ACLController::checkAccess('crmsched_ScheduleBlocks', 'list', true)) {
    $module_menu[] = array(
        'index.php?module=crmsched_ScheduleBlocks&action=index&return_module=crmsched_ScheduleBlocks&return_action=DetailView',
        $app_strings['LBL_SCHEDULER_SCHEDULE_BLOCKS'],
        'List',
        'crmsched_ScheduleBlocks',
    );
}

if (ACLController::checkAccess('crmsched_ResourceAllocations', 'list', true)) {
    $module_menu[] = array(
        'index.php?module=crmsched_ResourceAllocations&action=index&return_module=crmsched_ResourceAllocations&return_action=DetailView',
        $app_strings['LBL_SCHEDULER_RESOURCE_ALLOCATIONS'],
        'List',
        'crmsched_ResourceAllocations',
    );
}