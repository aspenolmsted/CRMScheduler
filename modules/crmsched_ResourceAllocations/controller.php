<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

class crmsched_ResourceAllocationsController extends SugarController
{
    public function action_getBlockTimes()
    {
        $this->view = 'ajax';
        $bean = BeanFactory::getBean('crmsched_ScheduleBlocks', $_REQUEST['record_id'] ?? '');
        $out = array();
        if ($bean && !empty($bean->id)) {
            $td = TimeDate::getInstance();
            foreach (array('start' => 'start_datetime', 'end' => 'end_datetime') as $key => $field) {
                $db = $bean->fetched_row[$field] ?? '';
                if (empty($db)) {
                    continue;
                }
                $dt = $td->tzUser($td->fromDb($db));
                $out[$key] = array(
                    'date' => $dt->format($td->get_date_format()),
                    'hours' => $dt->format(strpos($td->get_time_format(), 'H') !== false ? 'H' : 'h'),
                    'minutes' => $dt->format('i'),
                    'meridiem' => $dt->format(strpos($td->get_time_format(), 'A') !== false ? 'A' : 'a'),
                );
            }
        }
        ob_clean();
        header('Content-Type: application/json');
        echo json_encode($out);
        sugar_cleanup(true);
    }
}
