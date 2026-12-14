<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$searchdefs['crmsched_Resources'] = array(
    'layout' => array(
        'basic_search' => array(
            'name' => array(
                'name' => 'name',
                'label' => 'LBL_NAME',
                'type' => 'name',
                'default' => true,
                'width' => '15%',
            ),
            'resource_type' => array(
                'name' => 'resource_type',
                'label' => 'LBL_RESOURCE_TYPE',
                'type' => 'enum',
                'default' => true,
                'width' => '15%',
            ),
            'is_active' => array(
                'name' => 'is_active',
                'label' => 'LBL_IS_ACTIVE',
                'type' => 'bool',
                'default' => true,
                'width' => '10%',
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
            'resource_type' => array(
                'name' => 'resource_type',
                'label' => 'LBL_RESOURCE_TYPE',
                'type' => 'enum',
                'default' => true,
                'width' => '15%',
            ),
            'is_active' => array(
                'name' => 'is_active',
                'label' => 'LBL_IS_ACTIVE',
                'type' => 'bool',
                'default' => true,
                'width' => '10%',
            ),
            'quantity_available' => array(
                'name' => 'quantity_available',
                'label' => 'LBL_QUANTITY_AVAILABLE',
                'type' => 'int',
                'default' => true,
                'width' => '15%',
            ),
            'capacity' => array(
                'name' => 'capacity',
                'label' => 'LBL_CAPACITY',
                'type' => 'int',
                'default' => true,
                'width' => '15%',
            ),
            'setup_buffer_minutes' => array(
                'name' => 'setup_buffer_minutes',
                'label' => 'LBL_SETUP_BUFFER_MINUTES',
                'type' => 'int',
                'default' => true,
                'width' => '15%',
            ),
            'teardown_buffer_minutes' => array(
                'name' => 'teardown_buffer_minutes',
                'label' => 'LBL_TEARDOWN_BUFFER_MINUTES',
                'type' => 'int',
                'default' => true,
                'width' => '15%',
            ),
            'contact_name' => array(
                'name' => 'contact_name',
                'label' => 'LBL_CONTACT_NAME',
                'type' => 'relate',
                'default' => true,
                'width' => '15%',
            ),
            'skills_certifications' => array(
                'name' => 'skills_certifications',
                'label' => 'LBL_SKILLS_CERTIFICATIONS',
                'type' => 'text',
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