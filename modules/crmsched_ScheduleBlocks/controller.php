<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

class crmsched_ScheduleBlocksController extends SugarController
{
    public function action_getEventTimes()
    {
        $this->view = 'ajax';
        $bean = BeanFactory::getBean('FP_events', $_REQUEST['record_id'] ?? '');
        $out = array();
        if ($bean && !empty($bean->id)) {
            $td = TimeDate::getInstance();
            foreach (array('start' => $bean->date_start, 'end' => $bean->date_end) as $key => $db) {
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
