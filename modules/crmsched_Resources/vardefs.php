<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$dictionary['crmsched_Resources'] = array(
    'table' => 'crmsched_resources',
    'audited' => true,
    'inline_edit' => true,
    'duplicate_merge' => true,
    'fields' => array(
        'resource_type' => array(
            'name' => 'resource_type',
            'vname' => 'LBL_RESOURCE_TYPE',
            'type' => 'enum',
            'options' => 'crmsched_resource_type_list',
            'len' => 100,
            'default' => 'space',
            'required' => true,
            'audited' => true,
            'massupdate' => true,
            'importable' => 'true',
            'comment' => 'Category of resource (space, equipment, staff, vehicle)',
        ),
        'capacity' => array(
            'name' => 'capacity',
            'vname' => 'LBL_CAPACITY',
            'type' => 'int',
            'len' => 11,
            'default' => 0,
            'audited' => true,
            'massupdate' => false,
            'importable' => 'true',
            'validation' => array('type' => 'range', 'min' => 0),
            'comment' => 'Maximum headcount or seating capacity for spaces',
        ),
        'quantity_available' => array(
            'name' => 'quantity_available',
            'vname' => 'LBL_QUANTITY_AVAILABLE',
            'type' => 'int',
            'len' => 11,
            'default' => 1,
            'required' => true,
            'audited' => true,
            'massupdate' => false,
            'importable' => 'true',
            'validation' => array('type' => 'range', 'min' => 1),
            'comment' => 'Total inventory units available for concurrent booking',
        ),
        'setup_buffer_minutes' => array(
            'name' => 'setup_buffer_minutes',
            'vname' => 'LBL_SETUP_BUFFER_MINUTES',
            'type' => 'int',
            'len' => 11,
            'default' => 0,
            'audited' => true,
            'massupdate' => true,
            'importable' => 'true',
            'validation' => array('type' => 'range', 'min' => 0),
            'comment' => 'Default setup/prep buffer in minutes before event window',
        ),
        'teardown_buffer_minutes' => array(
            'name' => 'teardown_buffer_minutes',
            'vname' => 'LBL_TEARDOWN_BUFFER_MINUTES',
            'type' => 'int',
            'len' => 11,
            'default' => 0,
            'audited' => true,
            'massupdate' => true,
            'importable' => 'true',
            'validation' => array('type' => 'range', 'min' => 0),
            'comment' => 'Default strike/cleanup buffer in minutes after event window',
        ),
        'location_notes' => array(
            'name' => 'location_notes',
            'vname' => 'LBL_LOCATION_NOTES',
            'type' => 'text',
            'audited' => false,
            'massupdate' => false,
            'importable' => 'true',
            'comment' => 'Room number, storage location, or access notes',
        ),
        'is_active' => array(
            'name' => 'is_active',
            'vname' => 'LBL_IS_ACTIVE',
            'type' => 'bool',
            'default' => '1',
            'audited' => true,
            'massupdate' => true,
            'importable' => 'true',
            'comment' => 'Whether the resource can currently be scheduled',
        ),
    ),
    'indices' => array(
        array(
            'name' => 'idx_crmsched_res_type_active',
            'type' => 'index',
            'fields' => array('resource_type', 'is_active', 'deleted'),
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
    'crmsched_Resources',
    'crmsched_Resources',
    array('basic', 'assignable', 'security_groups')
);