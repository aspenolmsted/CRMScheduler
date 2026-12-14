<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

class crmsched_ResourceAllocationsController extends SugarController
{
    public function action_save()
    {
        try {
            parent::action_save();
        } catch (Exception $e) {
            if (!empty($_REQUEST['to_pdf']) || !empty($_REQUEST['ajax'])) {
                throw $e;
            }
            $returnModule = $_REQUEST['return_module'] ?? 'crmsched_ResourceAllocations';
            $returnAction = $_REQUEST['return_action'] ?? 'EditView';
            $returnId = $_REQUEST['return_id'] ?? ($_REQUEST['record'] ?? '');
            $url = 'index.php?module=' . urlencode($returnModule) . '&action=' . urlencode($returnAction);
            if ($returnId !== '') {
                $url .= '&record=' . urlencode($returnId);
            }
            SugarApplication::redirect($url);
        }
    }

    public function action_getBlockTimes()
    {
        $this->view = 'ajax';
        $bean = BeanFactory::getBean('crmsched_ScheduleBlocks', $_REQUEST['record_id'] ?? '');
        $resource = !empty($_REQUEST['resource_id'])
            ? BeanFactory::getBean('crmsched_Resources', $_REQUEST['resource_id'])
            : null;
        $setupSeconds = ($resource && !empty($resource->id))
            ? max(0, (int) $resource->setup_buffer_minutes) * 60
            : 0;
        $teardownSeconds = ($resource && !empty($resource->id))
            ? max(0, (int) $resource->teardown_buffer_minutes) * 60
            : 0;

        $out = array();
        if ($bean && !empty($bean->id)) {
            $td = TimeDate::getInstance();
            $offsets = array(
                'start' => array('field' => 'start_datetime', 'delta' => -$setupSeconds),
                'end' => array('field' => 'end_datetime', 'delta' => $teardownSeconds),
            );
            foreach ($offsets as $key => $cfg) {
                $db = $bean->fetched_row[$cfg['field']] ?? '';
                if (empty($db)) {
                    continue;
                }
                $dt = $td->fromDb($db);
                if (!$dt) {
                    continue;
                }
                if ($cfg['delta'] !== 0) {
                    $dt = clone $dt;
                    $dt->modify(($cfg['delta'] >= 0 ? '+' : '') . $cfg['delta'] . ' seconds');
                }
                $dt = $td->tzUser($dt);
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
