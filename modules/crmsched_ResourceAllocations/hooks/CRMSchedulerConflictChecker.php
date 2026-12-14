<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

class CRMSchedulerConflictChecker
{
    public static function parseUtcTimestamp($datetime): ?int
    {
        if ($datetime instanceof DateTimeInterface) {
            return $datetime->getTimestamp();
        }
        $value = trim((string) $datetime);
        if ($value === '' || $value === '0000-00-00 00:00:00') {
            return null;
        }
        $utc = new DateTimeZone('UTC');
        $dt = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $value, $utc);
        if ($dt instanceof DateTimeImmutable && $dt->format('Y-m-d H:i:s') === $value) {
            return $dt->getTimestamp();
        }
        try {
            return (new DateTimeImmutable($value, $utc))->getTimestamp();
        } catch (Exception $e) {
            return null;
        }
    }

    public function validateWindow($startDb, $endDb, int $minShiftMinutes = 0, string $resourceName = ''): void
    {
        $startTs = self::parseUtcTimestamp($startDb);
        $endTs = self::parseUtcTimestamp($endDb);

        if ($startTs === null || $endTs === null || $endTs <= $startTs) {
            $this->abortSave('Allocated End must be later than Allocated Start.');
        }

        if ($minShiftMinutes > 0) {
            $durationMinutes = (int) floor(($endTs - $startTs) / 60);
            if ($durationMinutes < $minShiftMinutes) {
                $this->abortSave(sprintf(
                    'Allocation duration (%d min) is shorter than the minimum shift of %d minutes for "%s".',
                    $durationMinutes,
                    $minShiftMinutes,
                    $resourceName ?: 'selected resource'
                ));
            }
        }
    }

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

        $startDb = $timedate ? $timedate->toDb($bean->allocated_start) : '';
        $endDb = $timedate ? $timedate->toDb($bean->allocated_end) : '';

        if (!$startDb || !$endDb) {
            $startDb = $bean->allocated_start;
            $endDb = $bean->allocated_end;
        }

        $resourceId = $db->quote($bean->resource_id);
        $resQuery = "SELECT name, quantity_available, is_active, contact_id, min_shift_minutes FROM crmsched_resources WHERE id = '{$resourceId}' AND deleted = 0";
        $resRow = $db->fetchOne($resQuery);

        if (!$resRow) {
            $this->abortSave('Selected resource could not be found.');
        }

        if (empty($resRow['is_active'])) {
            $this->abortSave('Resource "' . $resRow['name'] . '" is inactive and cannot be scheduled.');
        }

        $minShiftMinutes = max(0, (int) ($resRow['min_shift_minutes'] ?? 0));
        $this->validateWindow($startDb, $endDb, $minShiftMinutes, (string) $resRow['name']);

        $maxQty = (int) $resRow['quantity_available'];
        $requestedQty = max(1, (int) $bean->quantity_allocated);
        $shiftContactId = trim((string) ($bean->shift_contact_id ?? ''));

        if ($shiftContactId !== '' && $requestedQty > 1) {
            $this->abortSave('A named Shift Contact allocation cannot request more than 1 unit.');
        }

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

        // Prevent double-booking the same shift Contact across pooled resources or blocks
        $effectiveContactId = $shiftContactId !== ''
            ? $shiftContactId
            : trim((string) ($resRow['contact_id'] ?? ''));

        if ($effectiveContactId !== '') {
            $contactQuoted = $db->quote($effectiveContactId);
            $excludeRaClause = '';
            if (!empty($bean->id)) {
                $beanIdQuoted = $db->quote($bean->id);
                $excludeRaClause = " AND ra.id <> '{$beanIdQuoted}'";
            }
            $volunteerSql = "
                SELECT ra.id, ra.name, ra.allocated_start, ra.allocated_end
                FROM crmsched_resourceallocations ra
                LEFT JOIN crmsched_resources r ON r.id = ra.resource_id AND r.deleted = 0
                WHERE ra.deleted = 0
                  AND ra.allocation_status NOT IN ('released', 'cancelled')
                  AND ra.allocated_start < '{$endQuoted}'
                  AND ra.allocated_end > '{$startQuoted}'
                  AND (ra.shift_contact_id = '{$contactQuoted}' OR r.contact_id = '{$contactQuoted}')
                  {$excludeRaClause}
            ";
            $volunteerConflict = $db->fetchOne($volunteerSql);
            if ($volunteerConflict) {
                $this->abortSave(sprintf(
                    'Volunteer conflict: this contact is already scheduled on "%s" (%s to %s UTC).',
                    $volunteerConflict['name'] ?: $volunteerConflict['id'],
                    $volunteerConflict['allocated_start'],
                    $volunteerConflict['allocated_end']
                ));
            }
        }
    }

    protected function abortSave($message)
    {
        if (class_exists('SugarApplication')) {
            SugarApplication::appendErrorMessage($message);
        }
        if (isset($GLOBALS['log']) && is_object($GLOBALS['log'])) {
            $GLOBALS['log']->fatal('CRMSchedulerConflictChecker: ' . $message);
        }

        throw new Exception($message);
    }
}
