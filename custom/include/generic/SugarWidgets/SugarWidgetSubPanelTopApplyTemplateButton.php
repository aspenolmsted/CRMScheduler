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

        $focus = $defines['focus'];
        $targetId = $focus->id ?? '';
        $isProgram = ($focus->module_dir ?? '') === 'ev_Programs';
        $suffix = $isProgram ? 'program' : 'event';
        $rows = $db->query("SELECT id, name FROM crmsched_scheduletemplates WHERE deleted = 0 AND is_active = 1 ORDER BY name");
        $options = '';
        while ($row = $db->fetchByAssoc($rows)) {
            $options .= '<option value="' . htmlspecialchars($row['id']) . '">' . htmlspecialchars($row['name']) . '</option>';
        }
        if ($options === '') {
            return '';
        }

        // A standalone form is built on click because subpanel buttons render inside an existing form
        $js = "var s=document.getElementById('crmsched_apply_tpl_{$suffix}');"
            . "var daily=document.getElementById('crmsched_apply_daily_{$suffix}');"
            . "if(!confirm('Create schedule blocks and resource allocations from this template?')){return false;}"
            . "var f=document.createElement('form');f.method='POST';f.action='index.php';"
            . "var d={module:'crmsched_ScheduleTemplates',action:'apply'," . ($isProgram ? 'program_id' : 'event_id') . ":" . json_encode($targetId) . ",template_id:s.value,per_day:daily.checked?'1':'0'};"
            . "for(var k in d){var i=document.createElement('input');i.type='hidden';i.name=k;i.value=d[k];f.appendChild(i);}"
            . "document.body.appendChild(f);f.submit();return false;";

        return '<select id="crmsched_apply_tpl_' . $suffix . '">' . $options . '</select> '
            . '<label><input type="checkbox" id="crmsched_apply_daily_' . $suffix . '"> Copy per day</label> '
            . '<input type="button" class="button" value="Apply Template" onclick="' . htmlspecialchars($js) . '">';
    }
}
