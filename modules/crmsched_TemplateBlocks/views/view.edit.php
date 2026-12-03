<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

require_once 'include/MVC/View/views/view.edit.php';

class crmsched_TemplateBlocksViewEdit extends ViewEdit
{
    public function preDisplay()
    {
        // Default the parent template when created from its subpanel
        if (empty($this->bean->id) && empty($this->bean->template_id)
            && ($_REQUEST['return_module'] ?? '') === 'crmsched_ScheduleTemplates'
            && !empty($_REQUEST['return_id'])
        ) {
            $parent = BeanFactory::getBean('crmsched_ScheduleTemplates', $_REQUEST['return_id']);
            if ($parent && !empty($parent->id)) {
                $this->bean->template_id = $parent->id;
                $this->bean->template_name = $parent->name;
            }
        }
        parent::preDisplay();
    }
}
