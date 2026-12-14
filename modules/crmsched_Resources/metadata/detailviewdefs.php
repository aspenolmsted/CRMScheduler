<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$viewdefs['crmsched_Resources']['DetailView'] = array(
    'templateMeta' => array(
        'form' => array(
            'buttons' => array(
                'EDIT',
                'DUPLICATE',
                'DELETE',
                'FIND_DUPLICATES',
            ),
        ),
        'maxColumns' => '2',
        'widths' => array(
            array('label' => '10', 'field' => '30'),
            array('label' => '10', 'field' => '30'),
        ),
        'useTabs' => false,
        'tabDefs' => array(
            'DEFAULT' => array(
                'newTab' => false,
                'panelDefault' => 'expanded',
            ),
            'LBL_CAPACITY_AND_BUFFERS' => array(
                'newTab' => false,
                'panelDefault' => 'expanded',
            ),
            'LBL_VOLUNTEER_SETTINGS' => array(
                'newTab' => false,
                'panelDefault' => 'expanded',
            ),
            'LBL_LOCATION_AND_NOTES' => array(
                'newTab' => false,
                'panelDefault' => 'expanded',
            ),
        ),
        'syncDetailEditViews' => true,
    ),
    'panels' => array(
        'default' => array(
            array(
                array(
                    'name' => 'name',
                    'label' => 'LBL_NAME',
                ),
                array(
                    'name' => 'resource_type',
                    'label' => 'LBL_RESOURCE_TYPE',
                ),
            ),
            array(
                array(
                    'name' => 'is_active',
                    'label' => 'LBL_IS_ACTIVE',
                ),
                array(
                    'name' => 'assigned_user_name',
                    'label' => 'LBL_ASSIGNED_TO_NAME',
                ),
            ),
        ),
        'lbl_capacity_and_buffers' => array(
            array(
                array(
                    'name' => 'quantity_available',
                    'label' => 'LBL_QUANTITY_AVAILABLE',
                ),
                array(
                    'name' => 'capacity',
                    'label' => 'LBL_CAPACITY',
                ),
            ),
            array(
                array(
                    'name' => 'setup_buffer_minutes',
                    'label' => 'LBL_SETUP_BUFFER_MINUTES',
                ),
                array(
                    'name' => 'teardown_buffer_minutes',
                    'label' => 'LBL_TEARDOWN_BUFFER_MINUTES',
                ),
            ),
        ),
        'lbl_volunteer_settings' => array(
            array(
                array(
                    'name' => 'contact_name',
                    'label' => 'LBL_CONTACT_NAME',
                ),
                array(
                    'name' => 'min_shift_minutes',
                    'label' => 'LBL_MIN_SHIFT_MINUTES',
                ),
            ),
            array(
                array(
                    'name' => 'skills_certifications',
                    'label' => 'LBL_SKILLS_CERTIFICATIONS',
                ),
                array(),
            ),
        ),
        'lbl_location_and_notes' => array(
            array(
                array(
                    'name' => 'location_notes',
                    'label' => 'LBL_LOCATION_NOTES',
                ),
                array(
                    'name' => 'description',
                    'label' => 'LBL_DESCRIPTION',
                ),
            ),
            array(
                array(
                    'name' => 'date_entered',
                    'customCode' => '{$fields.date_entered.value} {$APP.LBL_BY} {$fields.created_by_name.value}',
                    'label' => 'LBL_DATE_ENTERED',
                ),
                array(
                    'name' => 'date_modified',
                    'customCode' => '{$fields.date_modified.value} {$APP.LBL_BY} {$fields.modified_by_name.value}',
                    'label' => 'LBL_DATE_MODIFIED',
                ),
            ),
        ),
    ),
);