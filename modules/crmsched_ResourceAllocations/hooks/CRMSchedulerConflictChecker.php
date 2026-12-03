<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

class CRMSchedulerConflictChecker
{
    public function checkResourceConflict($bean, $event, $arguments)
    {
        if (!empty($bean->deleted)) {
            return;
        }

        // Released or cancelled allocations free up capacity
        $inactiveStatuses = array('released', 'cancelled');
        $status = strtolower((string) $bean->allocation_status);
        if (in_array($status, $inactiveStatuses, true)) {
            return;
        }

        if (empty($bean->resource_id) || empty($bean->allocated_start) || empty($bean->allocated_end)) {
            return;
        }

        global $timedate, $db;

        $startDb = $timedate->toDb($bean->allocated_start);
        $endDb = $timedate->toDb($bean->allocated_end);

        if (!$startDb || !$endDb) {
            $startDb = $bean->allocated_start;
            $endDb = $bean->allocated_end;
        }

        if (strtotime($endDb) <= strtotime($startDb)) {
            $this->abortSave('Allocated End must be later than Allocated Start.');
        }

        $resourceId = $db->quote($bean->resource_id);
        $resQuery = "SELECT name, quantity_available, is_active FROM crmsched_resources WHERE id = '{$resourceId}' AND deleted = 0";
        $resRow = $db->fetchOne($resQuery);

        if (!$resRow) {
            $this->abortSave('Selected resource could not be found.');
        }

        if (empty($resRow['is_active'])) {
            $this->abortSave('Resource "' . $resRow['name'] . '" is inactive and cannot be scheduled.');
        }

        $maxQty = (int) $resRow['quantity_available'];
        $requestedQty = max(1, (int) $bean->quantity_allocated);

        $startQuoted = $db->quote($startDb);
        $endQuoted = $db->quote($endDb);

        $excludeCurrentClause = '';
        if (!empty($bean->id)) {
            $beanIdQuoted = $db->quote($bean->id);
            $excludeCurrentClause = " AND id <> '{$beanIdQuoted}'";
        }

        // Standard interval overlap check: existing.start < new.end AND existing.end > new.start
        $overlapSql = "
            SELECT COALESCE(SUM(quantity_allocated), 0) AS booked_qty
            FROM crmsched_resourceallocations
            WHERE resource_id = '{$resourceId}'
              AND deleted = 0
              AND allocation_status NOT IN ('released', 'cancelled')
              AND allocated_start < '{$endQuoted}'
              AND allocated_end > '{$startQuoted}'
              {$excludeCurrentClause}
        ";

        $overlapRow = $db->fetchOne($overlapSql);
        $bookedQty = $overlapRow ? (int) $overlapRow['booked_qty'] : 0;

        if (($bookedQty + $requestedQty) > $maxQty) {
            $availableNow = max(0, $maxQty - $bookedQty);
            $msg = sprintf(
                'Resource conflict on "%s": %d unit(s) already booked in this window (%d of %d available; requested %d).',
                $resRow['name'],
                $bookedQty,
                $availableNow,
                $maxQty,
                $requestedQty
            );
            $this->abortSave($msg);
        }
    }

    protected function abortSave($message)
    {
        if (class_exists('SugarApplication')) {
            SugarApplication::appendErrorMessage($message);
        }
        $GLOBALS['log']->fatal('CRMSchedulerConflictChecker: ' . $message);

        throw new Exception($message);
    }
}