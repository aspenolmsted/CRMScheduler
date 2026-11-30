<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$dictionary['crmsched_ResourceAllocations'] = array(
    'table' => 'crmsched_resourceallocations',
    'audited' => true,
    'inline_edit' => true,
    'duplicate_merge' => true,
    'fields' => array(
        'schedule_block_name' => array(
            'name' => 'schedule_block_name',
            'rname' => 'name',
            'id_name' => 'schedule_block_id',
            'vname' => 'LBL_SCHEDULE_BLOCK_NAME',
            'type' => 'relate',
            'link' => 'crmsched_scheduleblocks_crmsched_resourceallocations',
            'table' => 'crmsched_scheduleblocks',
            'module' => 'crmsched_ScheduleBlocks',
            'source' => 'non-db',
            'join_name' => 'crmsched_scheduleblocks',
            'save' => true,
            'id' => 'schedule_block_id',
            'required' => true,
        ),
        'schedule_block_id' => array(
            'name' => 'schedule_block_id',
            'rname' => 'id',
            'vname' => 'LBL_SCHEDULE_BLOCK_ID',
            'type' => 'id',
            'reportable' => false,
            'massupdate' => false,
            'duplicate_merge' => 'disabled',
        ),
        'resource_name' => array(
            'name' => 'resource_name',
            'rname' => 'name',
            'id_name' => 'resource_id',
            'vname' => 'LBL_RESOURCE_NAME',
            'type' => 'relate',
            'link' => 'crmsched_resources_crmsched_resourceallocations',
            'table' => 'crmsched_resources',
            'module' => 'crmsched_Resources',
            'source' => 'non-db',
            'join_name' => 'crmsched_resources',
            'save' => true,
            'id' => 'resource_id',
            'required' => true,
        ),
        'resource_id' => array(
            'name' => 'resource_id',
            'rname' => 'id',
            'vname' => 'LBL_RESOURCE_ID',
            'type' => 'id',
            'reportable' => false,
            'massupdate' => false,
            'duplicate_merge' => 'disabled',
        ),
        'allocated_start' => array(
            'name' => 'allocated_start',
            'vname' => 'LBL_ALLOCATED_START',
            'type' => 'datetime',
            'dbType' => 'datetime',
            'required' => true,
            'audited' => true,
            'massupdate' => false,
            'importable' => 'true',
            'comment' => 'Start timestamp (including setup buffer if applied) for this allocation',
        ),
        'allocated_end' => array(
            'name' => 'allocated_end',
            'vname' => 'LBL_ALLOCATED_END',
            'type' => 'datetime',
            'dbType' => 'datetime',
            'required' => true,
            'audited' => true,
            'massupdate' => false,
            'importable' => 'true',
            'comment' => 'End timestamp (including teardown buffer if applied) for this allocation',
        ),
        'quantity_allocated' => array(
            'name' => 'quantity_allocated',
            'vname' => 'LBL_QUANTITY_ALLOCATED',
            'type' => 'int',
            'len' => 11,
            'default' => 1,
            'required' => true,
            'audited' => true,
            'massupdate' => false,
            'importable' => 'true',
            'validation' => array('type' => 'range', 'min' => 1),
            'comment' => 'Number of units of the resource assigned in this window',
        ),
        'allocation_status' => array(
            'name' => 'allocation_status',
            'vname' => 'LBL_ALLOCATION_STATUS',
            'type' => 'enum',
            'options' => 'crmsched_allocation_status_list',
            'len' => 100,
            'default' => 'hold',
            'required' => true,
            'audited' => true,
            'massupdate' => true,
            'importable' => 'true',
            'comment' => 'Allocation state (requested, hold, confirmed, released, cancelled)',
        ),
        'crmsched_scheduleblocks_crmsched_resourceallocations' => array(
            'name' => 'crmsched_scheduleblocks_crmsched_resourceallocations',
            'type' => 'link',
            'relationship' => 'crmsched_scheduleblocks_crmsched_resourceallocations',
            'module' => 'crmsched_ScheduleBlocks',
            'bean_name' => 'crmsched_ScheduleBlocks',
            'source' => 'non-db',
            'vname' => 'LBL_SCHEDULE_BLOCK_NAME',
        ),
        'crmsched_resources_crmsched_resourceallocations' => array(
            'name' => 'crmsched_resources_crmsched_resourceallocations',
            'type' => 'link',
            'relationship' => 'crmsched_resources_crmsched_resourceallocations',
            'module' => 'crmsched_Resources',
            'bean_name' => 'crmsched_Resources',
            'source' => 'non-db',
            'vname' => 'LBL_RESOURCE_NAME',
        ),
    ),
    'indices' => array(
        array(
            'name' => 'idx_crmsched_ra_res_window',
            'type' => 'index',
            'fields' => array('resource_id', 'allocated_start', 'allocated_end', 'deleted'),
        ),
        array(
            'name' => 'idx_crmsched_ra_block',
            'type' => 'index',
            'fields' => array('schedule_block_id', 'deleted'),
        ),
    ),
    'relationships' => array(
        'crmsched_resources_crmsched_resourceallocations' => array(
            'lhs_module' => 'crmsched_Resources',
            'lhs_table' => 'crmsched_resources',
            'lhs_key' => 'id',
            'rhs_module' => 'crmsched_ResourceAllocations',
            'rhs_table' => 'crmsched_resourceallocations',
            'rhs_key' => 'resource_id',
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
    'crmsched_ResourceAllocations',
    'crmsched_ResourceAllocations',
    array('basic', 'assignable', 'security_groups')
);