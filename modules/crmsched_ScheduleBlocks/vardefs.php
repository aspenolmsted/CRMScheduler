<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$dictionary['crmsched_ScheduleBlocks'] = array(
    'table' => 'crmsched_scheduleblocks',
    'audited' => true,
    'inline_edit' => true,
    'duplicate_merge' => true,
    'fields' => array(
        'phase_type' => array(
            'name' => 'phase_type',
            'vname' => 'LBL_PHASE_TYPE',
            'type' => 'enum',
            'options' => 'crmsched_phase_type_list',
            'len' => 100,
            'default' => 'event',
            'required' => true,
            'audited' => true,
            'massupdate' => true,
            'importable' => 'true',
            'comment' => 'Event lifecycle phase (load_in, rehearsal, event, load_out)',
        ),
        'start_datetime' => array(
            'name' => 'start_datetime',
            'vname' => 'LBL_START_DATETIME',
            'type' => 'datetimecombo',
            'dbType' => 'datetime',
            'required' => true,
            'audited' => true,
            'massupdate' => false,
            'importable' => 'true',
            'comment' => 'Start date and time for this schedule block',
        ),
        'end_datetime' => array(
            'name' => 'end_datetime',
            'vname' => 'LBL_END_DATETIME',
            'type' => 'datetimecombo',
            'dbType' => 'datetime',
            'required' => true,
            'audited' => true,
            'massupdate' => false,
            'importable' => 'true',
            'comment' => 'End date and time for this schedule block',
        ),
        'block_status' => array(
            'name' => 'block_status',
            'vname' => 'LBL_BLOCK_STATUS',
            'type' => 'enum',
            'options' => 'crmsched_block_status_list',
            'len' => 100,
            'default' => 'tentative',
            'required' => true,
            'audited' => true,
            'massupdate' => true,
            'importable' => 'true',
            'comment' => 'Scheduling status for this block (tentative, confirmed, cancelled)',
        ),
        'fp_event_name' => array(
            'name' => 'fp_event_name',
            'rname' => 'name',
            'id_name' => 'fp_event_id',
            'vname' => 'LBL_FP_EVENT_NAME',
            'type' => 'relate',
            'link' => 'fp_events_crmsched_scheduleblocks',
            'table' => 'fp_events',
            'module' => 'FP_events',
            'source' => 'non-db',
            'join_name' => 'fp_events',
            'save' => true,
            'id' => 'fp_event_id',
            'required' => true,
        ),
        'source_template_block_id' => array(
            'name' => 'source_template_block_id',
            'vname' => 'LBL_SOURCE_TEMPLATE_BLOCK_ID',
            'type' => 'id',
            'reportable' => false,
            'massupdate' => false,
            'duplicate_merge' => 'disabled',
            'comment' => 'Template block this schedule block was generated from',
        ),
        'source_template_date' => array(
            'name' => 'source_template_date',
            'vname' => 'LBL_SOURCE_TEMPLATE_DATE',
            'type' => 'varchar',
            'len' => 10,
            'reportable' => false,
            'massupdate' => false,
            'comment' => 'Local calendar day used when applying a template per day',
        ),
        'fp_event_id' => array(
            'name' => 'fp_event_id',
            'rname' => 'id',
            'vname' => 'LBL_FP_EVENT_ID',
            'type' => 'id',
            'reportable' => false,
            'massupdate' => false,
            'duplicate_merge' => 'disabled',
        ),
        'fp_events_crmsched_scheduleblocks' => array(
            'name' => 'fp_events_crmsched_scheduleblocks',
            'type' => 'link',
            'relationship' => 'fp_events_crmsched_scheduleblocks',
            'module' => 'FP_events',
            'bean_name' => 'FP_events',
            'source' => 'non-db',
            'vname' => 'LBL_FP_EVENT_NAME',
        ),
        'crmsched_scheduleblocks_crmsched_resourceallocations' => array(
            'name' => 'crmsched_scheduleblocks_crmsched_resourceallocations',
            'type' => 'link',
            'relationship' => 'crmsched_scheduleblocks_crmsched_resourceallocations',
            'module' => 'crmsched_ResourceAllocations',
            'bean_name' => 'crmsched_ResourceAllocations',
            'source' => 'non-db',
            'vname' => 'LBL_CRMSCHED_RESOURCEALLOCATIONS_SUBPANEL_TITLE',
        ),
    ),
    'indices' => array(
        array(
            'name' => 'idx_crmsched_sb_window',
            'type' => 'index',
            'fields' => array('start_datetime', 'end_datetime', 'deleted'),
        ),
        array(
            'name' => 'idx_crmsched_sb_event',
            'type' => 'index',
            'fields' => array('fp_event_id', 'deleted'),
        ),
    ),
    'relationships' => array(
        'crmsched_scheduleblocks_crmsched_resourceallocations' => array(
            'lhs_module' => 'crmsched_ScheduleBlocks',
            'lhs_table' => 'crmsched_scheduleblocks',
            'lhs_key' => 'id',
            'rhs_module' => 'crmsched_ResourceAllocations',
            'rhs_table' => 'crmsched_resourceallocations',
            'rhs_key' => 'schedule_block_id',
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
    'crmsched_ScheduleBlocks',
    'crmsched_ScheduleBlocks',
    array('basic', 'assignable', 'security_groups')
);