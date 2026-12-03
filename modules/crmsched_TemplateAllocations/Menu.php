<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

global $mod_strings;

if (ACLController::checkAccess('crmsched_TemplateAllocations', 'list', true)) {
    $module_menu[] = array(
        'index.php?module=crmsched_TemplateAllocations&action=index',
        $mod_strings['LBL_LIST_FORM_TITLE'],
        'List',
        'crmsched_TemplateAllocations',
    );
}
