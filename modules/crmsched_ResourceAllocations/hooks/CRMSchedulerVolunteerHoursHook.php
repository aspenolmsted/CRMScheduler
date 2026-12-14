<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

require_once __DIR__ . '/CRMSchedulerConflictChecker.php';

class CRMSchedulerVolunteerHoursHook
{
    public function syncHoursCredited($bean, $event, $arguments)
    {
        if (!empty($bean->deleted)) {
            return;
        }

        $checkedIn = trim((string) ($bean->checked_in_at ?? ''));
        $checkedOut = trim((string) ($bean->checked_out_at ?? ''));

        if ($checkedIn === '' || $checkedOut === '') {
            return;
        }

        global $timedate;
        $inDb = $timedate ? ($timedate->toDb($checkedIn) ?: $checkedIn) : $checkedIn;
        $outDb = $timedate ? ($timedate->toDb($checkedOut) ?: $checkedOut) : $checkedOut;

        $inTs = CRMSchedulerConflictChecker::parseUtcTimestamp($inDb);
        $outTs = CRMSchedulerConflictChecker::parseUtcTimestamp($outDb);

        if ($inTs === null || $outTs === null || $outTs <= $inTs) {
            $msg = 'Checked Out At must be later than Checked In At.';
            if (class_exists('SugarApplication')) {
                SugarApplication::appendErrorMessage($msg);
            }
            throw new Exception($msg);
        }

        $computed = number_format(round(($outTs - $inTs) / 3600, 2), 2, '.', '');
        $currentHours = $bean->hours_credited;
        $prevHours = $bean->fetched_row['hours_credited'] ?? null;
        $prevIn = $bean->fetched_row['checked_in_at'] ?? '';
        $prevOut = $bean->fetched_row['checked_out_at'] ?? '';

        $hoursBlank = ($currentHours === null || $currentHours === '');
        $timesChanged = ($inDb !== $prevIn || $outDb !== $prevOut);
        $hoursUnchanged = ((string) $currentHours === (string) $prevHours);

        if ($hoursBlank || ($timesChanged && $hoursUnchanged)) {
            $bean->hours_credited = $computed;
        }
    }
}
