<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$viewdefs['crmsched_ResourceAllocations']['DetailView'] = array(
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
            'LBL_WINDOW_AND_QUANTITY' => array(
                'newTab' => false,
                'panelDefault' => 'expanded',
            ),
            'LBL_VOLUNTEER_AND_ATTENDANCE' => array(
                'newTab' => false,
                'panelDefault' => 'expanded',
            ),
            'LBL_DESCRIPTION_INFORMATION' => array(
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
                    'name' => 'allocation_status',
                    'label' => 'LBL_ALLOCATION_STATUS',
                ),
            ),
            array(
                array(
                    'name' => 'schedule_block_name',
                    'label' => 'LBL_SCHEDULE_BLOCK_NAME',
                ),
                array(
                    'name' => 'resource_name',
                    'label' => 'LBL_RESOURCE_NAME',
                ),
            ),
        ),
        'lbl_window_and_quantity' => array(
            array(
                array(
                    'name' => 'allocated_start',
                    'label' => 'LBL_ALLOCATED_START',
                ),
                array(
                    'name' => 'allocated_end',
                    'label' => 'LBL_ALLOCATED_END',
                ),
            ),
            array(
                array(
                    'name' => 'quantity_allocated',
                    'label' => 'LBL_QUANTITY_ALLOCATED',
                ),
                array(
                    'name' => 'assigned_user_name',
                    'label' => 'LBL_ASSIGNED_TO_NAME',
                ),
            ),
        ),
        'lbl_volunteer_and_attendance' => array(
            array(
                array(
                    'name' => 'shift_contact_name',
                    'label' => 'LBL_SHIFT_CONTACT_NAME',
                ),
                array(
                    'name' => 'shift_role',
                    'label' => 'LBL_SHIFT_ROLE',
                ),
            ),
            array(
                array(
                    'name' => 'checked_in_at',
                    'label' => 'LBL_CHECKED_IN_AT',
                ),
                array(
                    'name' => 'checked_out_at',
                    'label' => 'LBL_CHECKED_OUT_AT',
                ),
            ),
            array(
                array(
                    'name' => 'hours_credited',
                    'label' => 'LBL_HOURS_CREDITED',
                ),
                array(
                    'name' => 'volunteer_notes',
                    'label' => 'LBL_VOLUNTEER_NOTES',
                ),
            ),
        ),
        'lbl_description_information' => array(
            array(
                array(
                    'name' => 'description',
                    'label' => 'LBL_DESCRIPTION',
                ),
                array(
                    'name' => 'date_entered',
                    'customCode' => '{$fields.date_entered.value} {$APP.LBL_BY} {$fields.created_by_name.value}',
                    'label' => 'LBL_DATE_ENTERED',
                ),
            ),
            array(
                array(
                    'name' => 'date_modified',
                    'customCode' => '{$fields.date_modified.value} {$APP.LBL_BY} {$fields.modified_by_name.value}',
                    'label' => 'LBL_DATE_MODIFIED',
                ),
                array(),
            ),
        ),
    ),
);