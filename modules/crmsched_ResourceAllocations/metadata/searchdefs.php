<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$searchdefs['crmsched_ResourceAllocations'] = array(
    'layout' => array(
        'basic_search' => array(
            'name' => array(
                'name' => 'name',
                'label' => 'LBL_NAME',
                'type' => 'name',
                'default' => true,
                'width' => '15%',
            ),
            'resource_name' => array(
                'name' => 'resource_name',
                'label' => 'LBL_RESOURCE_NAME',
                'type' => 'relate',
                'default' => true,
                'width' => '15%',
            ),
            'allocation_status' => array(
                'name' => 'allocation_status',
                'label' => 'LBL_ALLOCATION_STATUS',
                'type' => 'enum',
                'default' => true,
                'width' => '15%',
            ),
            'shift_contact_name' => array(
                'name' => 'shift_contact_name',
                'label' => 'LBL_SHIFT_CONTACT_NAME',
                'type' => 'relate',
                'default' => true,
                'width' => '15%',
            ),
            'shift_role' => array(
                'name' => 'shift_role',
                'label' => 'LBL_SHIFT_ROLE',
                'type' => 'enum',
                'default' => true,
                'width' => '15%',
            ),
            'assigned_user_id' => array(
                'name' => 'assigned_user_id',
                'label' => 'LBL_ASSIGNED_TO_NAME',
                'type' => 'enum',
                'function' => array(
                    'name' => 'get_user_array',
                    'params' => array(false),
                ),
                'default' => true,
                'width' => '15%',
            ),
        ),
        'advanced_search' => array(
            'name' => array(
                'name' => 'name',
                'label' => 'LBL_NAME',
                'type' => 'name',
                'default' => true,
                'width' => '15%',
            ),
            'resource_name' => array(
                'name' => 'resource_name',
                'label' => 'LBL_RESOURCE_NAME',
                'type' => 'relate',
                'default' => true,
                'width' => '15%',
            ),
            'schedule_block_name' => array(
                'name' => 'schedule_block_name',
                'label' => 'LBL_SCHEDULE_BLOCK_NAME',
                'type' => 'relate',
                'default' => true,
                'width' => '15%',
            ),
            'allocation_status' => array(
                'name' => 'allocation_status',
                'label' => 'LBL_ALLOCATION_STATUS',
                'type' => 'enum',
                'default' => true,
                'width' => '15%',
            ),
            'shift_contact_name' => array(
                'name' => 'shift_contact_name',
                'label' => 'LBL_SHIFT_CONTACT_NAME',
                'type' => 'relate',
                'default' => true,
                'width' => '15%',
            ),
            'shift_role' => array(
                'name' => 'shift_role',
                'label' => 'LBL_SHIFT_ROLE',
                'type' => 'enum',
                'default' => true,
                'width' => '15%',
            ),
            'allocated_start' => array(
                'name' => 'allocated_start',
                'label' => 'LBL_ALLOCATED_START',
                'type' => 'datetime',
                'default' => true,
                'width' => '15%',
            ),
            'allocated_end' => array(
                'name' => 'allocated_end',
                'label' => 'LBL_ALLOCATED_END',
                'type' => 'datetime',
                'default' => true,
                'width' => '15%',
            ),
            'quantity_allocated' => array(
                'name' => 'quantity_allocated',
                'label' => 'LBL_QUANTITY_ALLOCATED',
                'type' => 'int',
                'default' => true,
                'width' => '15%',
            ),
            'shift_contact_name' => array(
                'name' => 'shift_contact_name',
                'label' => 'LBL_SHIFT_CONTACT_NAME',
                'type' => 'relate',
                'default' => true,
                'width' => '15%',
            ),
            'shift_role' => array(
                'name' => 'shift_role',
                'label' => 'LBL_SHIFT_ROLE',
                'type' => 'enum',
                'default' => true,
                'width' => '15%',
            ),
            'hours_credited' => array(
                'name' => 'hours_credited',
                'label' => 'LBL_HOURS_CREDITED',
                'type' => 'decimal',
                'default' => true,
                'width' => '15%',
            ),
            'assigned_user_id' => array(
                'name' => 'assigned_user_id',
                'label' => 'LBL_ASSIGNED_TO_NAME',
                'type' => 'enum',
                'function' => array(
                    'name' => 'get_user_array',
                    'params' => array(false),
                ),
                'default' => true,
                'width' => '15%',
            ),
        ),
    ),
    'templateMeta' => array(
        'maxColumns' => '3',
        'maxColumnsBasic' => '4',
        'widths' => array(
            'label' => '10',
            'field' => '30',
        ),
    ),
);