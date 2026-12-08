<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

require_once 'include/generic/SugarWidgets/SugarWidgetSubPanelTopButton.php';
require_once 'include/generic/SugarWidgets/SugarWidgetSubPanelTopButtonQuickCreate.php';

class SugarWidgetSubPanelTopCreateTemplateBlock extends SugarWidgetSubPanelTopButtonQuickCreate
{
    public function __construct($layoutManager)
    {
        parent::__construct(array(
            'title' => 'LBL_NEW_BUTTON_TITLE',
            'access_key' => 'LBL_NEW_BUTTON_KEY',
            'form_value' => 'LBL_NEW_BUTTON_LABEL',
            'ACL' => 'edit',
        ));
    }

    public function display($defines, $additionalFormFields = null, $nonbutton = false)
    {
        $additionalFormFields = array_merge((array) $additionalFormFields, array(
            'template_id' => htmlspecialchars($defines['focus']->id, ENT_QUOTES, 'UTF-8'),
            'template_name' => htmlspecialchars($defines['focus']->name, ENT_QUOTES, 'UTF-8'),
        ));

        return parent::display($defines, $additionalFormFields, $nonbutton);
    }
}
