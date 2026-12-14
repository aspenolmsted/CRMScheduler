<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$listViewDefs['crmsched_Resources'] = array(
    'NAME' => array(
        'width' => '25%',
        'label' => 'LBL_NAME',
        'default' => true,
        'link' => true,
    ),
    'RESOURCE_TYPE' => array(
        'width' => '15%',
        'label' => 'LBL_RESOURCE_TYPE',
        'default' => true,
    ),
    'CONTACT_NAME' => array(
        'width' => '15%',
        'label' => 'LBL_CONTACT_NAME',
        'module' => 'Contacts',
        'id' => 'CONTACT_ID',
        'link' => true,
        'default' => true,
    ),
    'QUANTITY_AVAILABLE' => array(
        'width' => '12%',
        'label' => 'LBL_QUANTITY_AVAILABLE',
        'default' => true,
    ),
    'CAPACITY' => array(
        'width' => '12%',
        'label' => 'LBL_CAPACITY',
        'default' => true,
    ),
    'IS_ACTIVE' => array(
        'width' => '10%',
        'label' => 'LBL_IS_ACTIVE',
        'default' => true,
    ),
    'SETUP_BUFFER_MINUTES' => array(
        'width' => '13%',
        'label' => 'LBL_SETUP_BUFFER_MINUTES',
        'default' => false,
    ),
    'TEARDOWN_BUFFER_MINUTES' => array(
        'width' => '13%',
        'label' => 'LBL_TEARDOWN_BUFFER_MINUTES',
        'default' => false,
    ),
    'ASSIGNED_USER_NAME' => array(
        'width' => '13%',
        'label' => 'LBL_ASSIGNED_TO_NAME',
        'module' => 'Users',
        'id' => 'ASSIGNED_USER_ID',
        'default' => true,
    ),
    'DATE_ENTERED' => array(
        'width' => '13%',
        'label' => 'LBL_DATE_ENTERED',
        'default' => false,
    ),
);