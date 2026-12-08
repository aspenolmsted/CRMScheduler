<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$layout_defs['ev_Programs']['subpanel_setup']['fp_events']['top_buttons'][] = array(
    'widget_class' => 'SubPanelTopApplyTemplateButton',
);
