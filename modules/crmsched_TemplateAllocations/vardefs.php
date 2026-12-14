<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$dictionary['crmsched_TemplateAllocations'] = array(
    'table' => 'crmsched_templateallocations',
    'audited' => true,
    'inline_edit' => true,
    'duplicate_merge' => true,
    'fields' => array(
        'template_block_name' => array(
            'name' => 'template_block_name',
            'rname' => 'name',
            'id_name' => 'template_block_id',
            'vname' => 'LBL_TEMPLATE_BLOCK_NAME',
            'type' => 'relate',
            'link' => 'crmsched_templateblocks_crmsched_templateallocations',
            'table' => 'crmsched_templateblocks',
            'module' => 'crmsched_TemplateBlocks',
            'source' => 'non-db',
            'join_name' => 'crmsched_templateblocks',
            'save' => true,
            'id' => 'template_block_id',
            'required' => true,
        ),
        'template_block_id' => array(
            'name' => 'template_block_id',
            'rname' => 'id',
            'vname' => 'LBL_TEMPLATE_BLOCK_ID',
            'type' => 'id',
            'reportable' => false,
            'massupdate' => false,
            'duplicate_merge' => 'disabled',
        ),
        'crmsched_templateblocks_crmsched_templateallocations' => array(
            'name' => 'crmsched_templateblocks_crmsched_templateallocations',
            'type' => 'link',
            'relationship' => 'crmsched_templateblocks_crmsched_templateallocations',
            'module' => 'crmsched_TemplateBlocks',
            'bean_name' => 'crmsched_TemplateBlocks',
            'source' => 'non-db',
            'vname' => 'LBL_TEMPLATE_BLOCK_NAME',
        ),
        'resource_type' => array(
            'name' => 'resource_type',
            'vname' => 'LBL_RESOURCE_TYPE',
            'type' => 'enum',
            'options' => 'crmsched_resource_type_list',
            'len' => 100,
            'default' => 'space',
            'required' => true,
            'massupdate' => false,
            'comment' => 'Resource category; an available active resource of this type is picked when the template is applied',
        ),
        'quantity_allocated' => array(
            'name' => 'quantity_allocated',
            'vname' => 'LBL_QUANTITY_ALLOCATED',
            'type' => 'int',
            'len' => 11,
            'default' => 1,
            'required' => true,
            'massupdate' => false,
            'validation' => array('type' => 'range', 'min' => 1),
        ),
        'shift_role' => array(
            'name' => 'shift_role',
            'vname' => 'LBL_SHIFT_ROLE',
            'type' => 'enum',
            'options' => 'crmsched_shift_role_list',
            'len' => 100,
            'massupdate' => false,
        ),
        'allocation_status' => array(
            'name' => 'allocation_status',
            'vname' => 'LBL_ALLOCATION_STATUS',
            'type' => 'enum',
            'options' => 'crmsched_allocation_status_list',
            'len' => 100,
            'default' => 'hold',
            'massupdate' => false,
            'comment' => 'Initial allocation status assigned when the template is applied',
        ),
    ),
    'indices' => array(
        array(
            'name' => 'idx_crmsched_ta_block',
            'type' => 'index',
            'fields' => array('template_block_id', 'deleted'),
        ),
    ),
    'relationships' => array(),
    'optimistic_locking' => true,
    'unified_search' => true,
);

if (!class_exists('VardefManager')) {
    require_once 'include/SugarObjects/VardefManager.php';
}

VardefManager::createVardef(
    'crmsched_TemplateAllocations',
    'crmsched_TemplateAllocations',
    array('basic', 'assignable', 'security_groups')
);
