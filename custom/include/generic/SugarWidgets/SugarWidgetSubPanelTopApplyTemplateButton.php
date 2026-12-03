<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

require_once 'include/generic/SugarWidgets/SugarWidgetSubPanelTopButton.php';

class SugarWidgetSubPanelTopApplyTemplateButton extends SugarWidgetSubPanelTopButton
{
    public function display($defines, $additionalFormFields = null, $nonbutton = false)
    {
        global $db;

        $eventId = $defines['focus']->id ?? '';
        $rows = $db->query("SELECT id, name FROM crmsched_scheduletemplates WHERE deleted = 0 AND is_active = 1 ORDER BY name");
        $options = '';
        while ($row = $db->fetchByAssoc($rows)) {
            $options .= '<option value="' . htmlspecialchars($row['id']) . '">' . htmlspecialchars($row['name']) . '</option>';
        }
        if ($options === '') {
            return '';
        }

        // A standalone form is built on click because subpanel buttons render inside an existing form
        $js = "var s=document.getElementById('crmsched_apply_tpl');"
            . "if(!confirm('Create schedule blocks and resource allocations from this template?')){return false;}"
            . "var f=document.createElement('form');f.method='POST';f.action='index.php';"
            . "var d={module:'crmsched_ScheduleTemplates',action:'apply',event_id:'" . addslashes($eventId) . "',template_id:s.value};"
            . "for(var k in d){var i=document.createElement('input');i.type='hidden';i.name=k;i.value=d[k];f.appendChild(i);}"
            . "document.body.appendChild(f);f.submit();return false;";

        return '<select id="crmsched_apply_tpl">' . $options . '</select> '
            . '<input type="button" class="button" value="Apply Template" onclick="' . htmlspecialchars($js) . '">';
    }
}
