<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$dictionary['crmsched_ScheduleTemplates'] = array(
    'table' => 'crmsched_scheduletemplates',
    'audited' => true,
    'inline_edit' => true,
    'duplicate_merge' => true,
    'fields' => array(
        'is_active' => array(
            'name' => 'is_active',
            'vname' => 'LBL_IS_ACTIVE',
            'type' => 'bool',
            'default' => 1,
            'audited' => true,
            'comment' => 'Only active templates can be applied to events',
        ),
        'crmsched_scheduletemplates_crmsched_templateblocks' => array(
            'name' => 'crmsched_scheduletemplates_crmsched_templateblocks',
            'type' => 'link',
            'relationship' => 'crmsched_scheduletemplates_crmsched_templateblocks',
            'module' => 'crmsched_TemplateBlocks',
            'bean_name' => 'crmsched_TemplateBlocks',
            'source' => 'non-db',
            'vname' => 'LBL_CRMSCHED_TEMPLATEBLOCKS_SUBPANEL_TITLE',
        ),
    ),
    'indices' => array(),
    'relationships' => array(
        'crmsched_scheduletemplates_crmsched_templateblocks' => array(
            'lhs_module' => 'crmsched_ScheduleTemplates',
            'lhs_table' => 'crmsched_scheduletemplates',
            'lhs_key' => 'id',
            'rhs_module' => 'crmsched_TemplateBlocks',
            'rhs_table' => 'crmsched_templateblocks',
            'rhs_key' => 'template_id',
            'relationship_type' => 'one-to-many',
        ),
    ),
    'optimistic_locking' => true,
    'unified_search' => true,
);

if (!class_exists('VardefManager')) {
    require_once 'include/SugarObjects/VardefManager.php';
}

VardefManager::createVardef(
    'crmsched_ScheduleTemplates',
    'crmsched_ScheduleTemplates',
    array('basic', 'assignable', 'security_groups')
);
