<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$dictionary['crmsched_TemplateBlocks'] = array(
    'table' => 'crmsched_templateblocks',
    'audited' => true,
    'inline_edit' => true,
    'duplicate_merge' => true,
    'fields' => array(
        'template_name' => array(
            'name' => 'template_name',
            'rname' => 'name',
            'id_name' => 'template_id',
            'vname' => 'LBL_TEMPLATE_NAME',
            'type' => 'relate',
            'link' => 'crmsched_scheduletemplates_crmsched_templateblocks',
            'table' => 'crmsched_scheduletemplates',
            'module' => 'crmsched_ScheduleTemplates',
            'source' => 'non-db',
            'join_name' => 'crmsched_scheduletemplates',
            'save' => true,
            'id' => 'template_id',
            'required' => true,
        ),
        'template_id' => array(
            'name' => 'template_id',
            'rname' => 'id',
            'vname' => 'LBL_TEMPLATE_ID',
            'type' => 'id',
            'reportable' => false,
            'massupdate' => false,
            'duplicate_merge' => 'disabled',
        ),
        'crmsched_scheduletemplates_crmsched_templateblocks' => array(
            'name' => 'crmsched_scheduletemplates_crmsched_templateblocks',
            'type' => 'link',
            'relationship' => 'crmsched_scheduletemplates_crmsched_templateblocks',
            'module' => 'crmsched_ScheduleTemplates',
            'bean_name' => 'crmsched_ScheduleTemplates',
            'source' => 'non-db',
            'vname' => 'LBL_TEMPLATE_NAME',
        ),
        'phase_type' => array(
            'name' => 'phase_type',
            'vname' => 'LBL_PHASE_TYPE',
            'type' => 'enum',
            'options' => 'crmsched_phase_type_list',
            'len' => 100,
            'default' => 'event',
            'required' => true,
            'massupdate' => false,
        ),
        'block_status' => array(
            'name' => 'block_status',
            'vname' => 'LBL_BLOCK_STATUS',
            'type' => 'enum',
            'options' => 'crmsched_block_status_list',
            'len' => 100,
            'default' => 'tentative',
            'required' => true,
            'massupdate' => false,
        ),
        'start_anchor' => array(
            'name' => 'start_anchor',
            'vname' => 'LBL_START_ANCHOR',
            'type' => 'enum',
            'options' => 'crmsched_anchor_list',
            'len' => 20,
            'default' => 'event_start',
            'required' => true,
            'massupdate' => false,
        ),
        'start_offset_minutes' => array(
            'name' => 'start_offset_minutes',
            'vname' => 'LBL_START_OFFSET_MINUTES',
            'type' => 'int',
            'len' => 11,
            'default' => 0,
            'required' => true,
            'massupdate' => false,
            'comment' => 'Minutes relative to the start anchor; negative means before',
        ),
        'end_anchor' => array(
            'name' => 'end_anchor',
            'vname' => 'LBL_END_ANCHOR',
            'type' => 'enum',
            'options' => 'crmsched_anchor_list',
            'len' => 20,
            'default' => 'event_end',
            'required' => true,
            'massupdate' => false,
        ),
        'end_offset_minutes' => array(
            'name' => 'end_offset_minutes',
            'vname' => 'LBL_END_OFFSET_MINUTES',
            'type' => 'int',
            'len' => 11,
            'default' => 0,
            'required' => true,
            'massupdate' => false,
            'comment' => 'Minutes relative to the end anchor; negative means before',
        ),
        'crmsched_templateblocks_crmsched_templateallocations' => array(
            'name' => 'crmsched_templateblocks_crmsched_templateallocations',
            'type' => 'link',
            'relationship' => 'crmsched_templateblocks_crmsched_templateallocations',
            'module' => 'crmsched_TemplateAllocations',
            'bean_name' => 'crmsched_TemplateAllocations',
            'source' => 'non-db',
            'vname' => 'LBL_CRMSCHED_TEMPLATEALLOCATIONS_SUBPANEL_TITLE',
        ),
    ),
    'indices' => array(
        array(
            'name' => 'idx_crmsched_tb_template',
            'type' => 'index',
            'fields' => array('template_id', 'deleted'),
        ),
    ),
    'relationships' => array(
        'crmsched_templateblocks_crmsched_templateallocations' => array(
            'lhs_module' => 'crmsched_TemplateBlocks',
            'lhs_table' => 'crmsched_templateblocks',
            'lhs_key' => 'id',
            'rhs_module' => 'crmsched_TemplateAllocations',
            'rhs_table' => 'crmsched_templateallocations',
            'rhs_key' => 'template_block_id',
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
    'crmsched_TemplateBlocks',
    'crmsched_TemplateBlocks',
    array('basic', 'assignable', 'security_groups')
);
