<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

global $mod_strings;

if (ACLController::checkAccess('crmsched_ScheduleTemplates', 'edit', true)) {
    $module_menu[] = array(
        'index.php?module=crmsched_ScheduleTemplates&action=EditView&return_module=crmsched_ScheduleTemplates&return_action=DetailView',
        $mod_strings['LBL_NEW_FORM_TITLE'],
        'Create',
        'crmsched_ScheduleTemplates',
    );
}

if (ACLController::checkAccess('crmsched_ScheduleTemplates', 'list', true)) {
    $module_menu[] = array(
        'index.php?module=crmsched_ScheduleTemplates&action=index',
        $mod_strings['LBL_LIST_FORM_TITLE'],
        'List',
        'crmsched_ScheduleTemplates',
    );
}
