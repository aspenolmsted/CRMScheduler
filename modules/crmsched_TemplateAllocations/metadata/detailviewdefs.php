<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$viewdefs['crmsched_TemplateAllocations']['DetailView'] = array(
    'templateMeta' => array(
        'form' => array('buttons' => array('EDIT', 'DUPLICATE', 'DELETE')),
        'maxColumns' => '2',
        'widths' => array(
            array('label' => '10', 'field' => '30'),
            array('label' => '10', 'field' => '30'),
        ),
        'useTabs' => false,
    ),
    'panels' => array(
        'default' => array(
            array(
                array('name' => 'name', 'label' => 'LBL_NAME'),
                array('name' => 'template_block_name', 'label' => 'LBL_TEMPLATE_BLOCK_NAME'),
            ),
            array(
                array('name' => 'resource_type', 'label' => 'LBL_RESOURCE_TYPE'),
                array('name' => 'quantity_allocated', 'label' => 'LBL_QUANTITY_ALLOCATED'),
            ),
            array(
                array('name' => 'shift_role', 'label' => 'LBL_SHIFT_ROLE'),
                array('name' => 'allocation_status', 'label' => 'LBL_ALLOCATION_STATUS'),
            ),
            array(
                array('name' => 'description', 'label' => 'LBL_DESCRIPTION'),
            ),
        ),
    ),
);
