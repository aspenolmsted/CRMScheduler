<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

require_once __DIR__ . '/CRMSchedulerConflictChecker.php';

/**
 * Defaults an empty Resource Allocation summary (`name`) from the schedule block,
 * resource, and allocation start/end window.
 */
class CRMSchedulerAllocationDefaultsHook
{
    public function applyDefaultSummary($bean, $event, $arguments)
    {
        if (!empty($bean->deleted)) {
            return;
        }

        if (trim((string) ($bean->name ?? '')) !== '') {
            return;
        }

        $blockName = $this->resolveRecordName(
            (string) ($bean->schedule_block_name ?? ''),
            (string) ($bean->schedule_block_id ?? ''),
            'crmsched_scheduleblocks'
        );
        $resourceName = $this->resolveRecordName(
            (string) ($bean->resource_name ?? ''),
            (string) ($bean->resource_id ?? ''),
            'crmsched_resources'
        );
        $windowText = $this->formatWindow(
            (string) ($bean->allocated_start ?? ''),
            (string) ($bean->allocated_end ?? '')
        );

        $parts = array_values(array_filter(array($blockName, $resourceName), static function ($v): bool {
            return $v !== '';
        }));
        $summary = implode(' - ', $parts);
        if ($windowText !== '') {
            $summary = $summary !== '' ? ($summary . ' (' . $windowText . ')') : $windowText;
        }

        if ($summary !== '') {
            $bean->name = function_exists('mb_substr')
                ? mb_substr($summary, 0, 255)
                : substr($summary, 0, 255);
        }
    }

    private function resolveRecordName(string $currentName, string $recordId, string $table): string
    {
        $trimmed = trim($currentName);
        if ($trimmed !== '') {
            return $trimmed;
        }

        $id = trim($recordId);
        if ($id === '') {
            return '';
        }

        global $db;
        if (!$db || !method_exists($db, 'fetchOne') || !method_exists($db, 'quote')) {
            return '';
        }

        $idQuoted = $db->quote($id);
        $row = $db->fetchOne("SELECT name FROM {$table} WHERE id = '{$idQuoted}' AND deleted = 0");
        return is_array($row) ? trim((string) ($row['name'] ?? '')) : '';
    }

    private function formatWindow(string $startRaw, string $endRaw): string
    {
        $startDt = $this->toUserDateTime($startRaw);
        $endDt = $this->toUserDateTime($endRaw);
        if (!$startDt && !$endDt) {
            return '';
        }

        $dateFormat = 'Y-m-d';
        $timeFormat = 'H:i';
        if (class_exists('TimeDate')) {
            $td = TimeDate::getInstance();
            $tdDate = trim((string) $td->get_date_format());
            $tdTime = trim((string) $td->get_time_format());
            if ($tdDate !== '') {
                $dateFormat = $tdDate;
            }
            if ($tdTime !== '') {
                $timeFormat = $tdTime;
            }
        }

        $fullFormat = $dateFormat . ' ' . $timeFormat;
        if ($startDt && $endDt) {
            if ($startDt->format('Y-m-d') === $endDt->format('Y-m-d')) {
                return $startDt->format($fullFormat) . ' - ' . $endDt->format($timeFormat);
            }
            return $startDt->format($fullFormat) . ' - ' . $endDt->format($fullFormat);
        }

        return ($startDt ?: $endDt)->format($fullFormat);
    }

    private function toUserDateTime(string $raw): ?DateTimeImmutable
    {
        $trimmed = trim($raw);
        if ($trimmed === '' || $trimmed === '0000-00-00 00:00:00') {
            return null;
        }

        global $timedate;
        $dbValue = $trimmed;
        if ($timedate && method_exists($timedate, 'toDb')) {
            $converted = $timedate->toDb($trimmed);
            if (!empty($converted)) {
                $dbValue = $converted;
            }
        }

        $ts = CRMSchedulerConflictChecker::parseUtcTimestamp($dbValue);
        if ($ts === null) {
            return null;
        }

        $dt = (new DateTimeImmutable('@' . $ts))->setTimezone(new DateTimeZone('UTC'));
        if (class_exists('TimeDate')) {
            $td = TimeDate::getInstance();
            $userDt = $td->tzUser(DateTime::createFromImmutable($dt));
            if ($userDt instanceof DateTimeInterface) {
                return DateTimeImmutable::createFromInterface($userDt);
            }
        }

        return $dt;
    }
}
