<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$panels = array(
    'default' => array(
        array(
            array('name' => 'name', 'label' => 'LBL_NAME'),
            array('name' => 'template_name', 'label' => 'LBL_TEMPLATE_NAME'),
        ),
        array(
            array('name' => 'phase_type', 'label' => 'LBL_PHASE_TYPE'),
            array('name' => 'block_status', 'label' => 'LBL_BLOCK_STATUS'),
        ),
    ),
    'lbl_timing_panel' => array(
        array(
            array('name' => 'start_anchor', 'label' => 'LBL_START_ANCHOR'),
            array('name' => 'start_offset_minutes', 'label' => 'LBL_START_OFFSET_MINUTES'),
        ),
        array(
            array('name' => 'end_anchor', 'label' => 'LBL_END_ANCHOR'),
            array('name' => 'end_offset_minutes', 'label' => 'LBL_END_OFFSET_MINUTES'),
        ),
        array(
            array('name' => 'description', 'label' => 'LBL_DESCRIPTION'),
        ),
    ),
);

$viewdefs['crmsched_TemplateBlocks']['DetailView'] = array(
    'templateMeta' => array(
        'form' => array('buttons' => array('EDIT', 'DUPLICATE', 'DELETE')),
        'maxColumns' => '2',
        'widths' => array(
            array('label' => '10', 'field' => '30'),
            array('label' => '10', 'field' => '30'),
        ),
        'useTabs' => false,
    ),
    'panels' => $panels,
);
