<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

class crmsched_ScheduleTemplatesController extends SugarController
{
    public function action_apply()
    {
        global $current_user, $db;

        $eventId = $_REQUEST['event_id'] ?? '';
        $programId = $_REQUEST['program_id'] ?? '';
        $templateId = $_REQUEST['template_id'] ?? '';
        $perDay = ($_REQUEST['per_day'] ?? '') === '1';
        $returnModule = $programId ? 'ev_Programs' : 'FP_events';
        $returnId = $programId ?: $eventId;
        $returnUrl = 'index.php?module=' . $returnModule . '&action=DetailView&record=' . urlencode($returnId);

        $template = BeanFactory::getBean('crmsched_ScheduleTemplates', $templateId);

        if (!$template || empty($template->id) || !$template->ACLAccess('view') || empty($template->is_active)) {
            SugarApplication::appendErrorMessage('Select an active schedule template that you can view.');
            SugarApplication::redirect($returnUrl);
            return;
        }
        $events = array();
        if ($programId) {
            $program = BeanFactory::getBean('ev_Programs', $programId);
            if (!$program || empty($program->id) || !$program->ACLAccess('view') || !$program->load_relationship('fp_events')) {
                SugarApplication::appendErrorMessage('The program or its events are unavailable.');
                SugarApplication::redirect($returnUrl);
                return;
            }
            foreach ($program->fp_events->get() as $id) {
                $events[] = BeanFactory::getBean('FP_events', $id);
            }
        } else {
            $events[] = BeanFactory::getBean('FP_events', $eventId);
        }

        $tbIds = array();
        $tbRes = $db->query(
            "SELECT id FROM crmsched_templateblocks WHERE deleted = 0 AND template_id = '" . $db->quote($template->id) .
            "' ORDER BY start_offset_minutes, date_entered"
        );
        while ($row = $db->fetchByAssoc($tbRes)) {
            $tbIds[] = $row['id'];
        }

        $createdBlocks = 0;
        $createdAllocs = 0;
        $skipped = array();
        $warnings = array();

        if (!$tbIds) {
            $warnings[] = 'The template has no template blocks.';
        }
        if (!$events) {
            $warnings[] = 'The program has no events.';
        }

        foreach ($events as $event) {
            if (!$event || empty($event->id) || !$event->ACLAccess('edit')) {
                $warnings[] = 'An event was skipped because it is unavailable or you cannot edit it.';
                continue;
            }
            $startDb = $event->fetched_row['date_start'] ?? '';
            $endDb = $event->fetched_row['date_end'] ?? '';
            if ($startDb === '' || $endDb === '') {
                $warnings[] = 'Event "' . $event->name . '" skipped: it needs a start and end date.';
                continue;
            }
            $td = TimeDate::getInstance();
            $start = $td->fromDb($startDb);
            $end = $td->fromDb($endDb);
            if (!($start instanceof DateTime) || !($end instanceof DateTime)
                || $start->format('Y-m-d H:i:s') !== $startDb || $end->format('Y-m-d H:i:s') !== $endDb
                || ($perDay && $end->getTimestamp() < $start->getTimestamp())
            ) {
                $warnings[] = 'Event "' . $event->name . '" skipped: its date range is invalid.';
                continue;
            }
            $days = $this->getAnchors($start, $end, $perDay);
            foreach ($days as $day => $anchors) {
                if ($anchors === null) {
                    $warnings[] = 'Event "' . $event->name . '" skipped on ' . $day . ': an anchor time does not exist in your timezone.';
                    continue;
                }
                foreach ($tbIds as $tbId) {
                    $tb = BeanFactory::getBean('crmsched_TemplateBlocks', $tbId);
                    if (!$tb || empty($tb->id)) {
                        continue;
                    }
                    $dupe = $db->fetchOne(
                        "SELECT id FROM crmsched_scheduleblocks WHERE deleted = 0 AND fp_event_id = '" . $db->quote($event->id) .
                        "' AND source_template_block_id = '" . $db->quote($tb->id) . "'" .
                        ($perDay ? " AND source_template_date = '" . $db->quote($day) . "'" : '')
                    );
                    if ($dupe) {
                        $skipped[] = $event->name . ': ' . $tb->name . ($perDay ? ' - ' . $day : '');
                        continue;
                    }

                    $startTs = ($anchors[$tb->start_anchor] ?? $anchors['event_start']) + ((int) $tb->start_offset_minutes) * 60;
                    $endTs = ($anchors[$tb->end_anchor] ?? $anchors['event_end']) + ((int) $tb->end_offset_minutes) * 60;
                    if ($endTs <= $startTs) {
                        $warnings[] = 'Block "' . $tb->name . ($perDay ? ' - ' . $day : '') . '" in event "' . $event->name . '" skipped: computed end is not after start.';
                        continue;
                    }
                    $startDb = gmdate('Y-m-d H:i:s', $startTs);
                    $endDb = gmdate('Y-m-d H:i:s', $endTs);

                    $block = BeanFactory::newBean('crmsched_ScheduleBlocks');
                    $block->name = $tb->name . ($perDay ? ' - ' . $day : '');
                    $block->fp_event_id = $event->id;
                    $block->phase_type = $tb->phase_type;
                    $block->block_status = $tb->block_status;
                    $block->start_datetime = $startDb;
                    $block->end_datetime = $endDb;
                    $block->source_template_block_id = $tb->id;
                    if ($perDay) {
                        $block->source_template_date = $day;
                    }
                    $block->assigned_user_id = $current_user->id;
                    $block->save();
                    $createdBlocks++;

                    $taIds = array();
                    $taRes = $db->query(
                        "SELECT id FROM crmsched_templateallocations WHERE deleted = 0 AND template_block_id = '" . $db->quote($tb->id) .
                        "' ORDER BY name"
                    );
                    while ($row = $db->fetchByAssoc($taRes)) {
                        $taIds[] = $row['id'];
                    }

                    foreach ($taIds as $taId) {
                        $ta = BeanFactory::getBean('crmsched_TemplateAllocations', $taId);
                        if (!$ta || empty($ta->id)) {
                            continue;
                        }
                        $qty = max(1, (int) $ta->quantity_allocated);
                        $resource = $this->findAvailableResource($ta->resource_type, $qty, $startDb, $endDb);
                        if (!$resource) {
                            $warnings[] = 'No available "' . $ta->resource_type . '" resource for "' . $block->name . '" (' . $ta->name . ').';
                            continue;
                        }

                        $alloc = BeanFactory::newBean('crmsched_ResourceAllocations');
                        $alloc->name = $block->name . ' - ' . $resource['name'];
                        $alloc->schedule_block_id = $block->id;
                        $alloc->resource_id = $resource['id'];
                        if (!empty($resource['contact_id'])) {
                            $alloc->shift_contact_id = $resource['contact_id'];
                        }
                        $alloc->allocated_start = $startDb;
                        $alloc->allocated_end = $endDb;
                        $alloc->quantity_allocated = $qty;
                        $alloc->shift_role = $ta->shift_role;
                        $alloc->allocation_status = !empty($ta->allocation_status) ? $ta->allocation_status : 'hold';
                        $alloc->assigned_user_id = $current_user->id;
                        try {
                            $alloc->save();
                            $createdAllocs++;
                        } catch (Exception $e) {
                            $warnings[] = 'Could not allocate "' . $resource['name'] . '" for "' . $block->name . '": ' . $e->getMessage();
                        }
                    }
                }
            }
        }

        $msg = sprintf(
            'Template "%s" applied: %d block(s) and %d resource allocation(s) created.',
            $template->name,
            $createdBlocks,
            $createdAllocs
        );
        if ($skipped) {
            $msg .= ' Already applied, skipped: ' . implode(', ', $skipped) . '.';
        }
        if ($warnings) {
            $msg .= ' ' . implode(' ', $warnings);
            SugarApplication::appendErrorMessage($msg);
        } elseif (method_exists('SugarApplication', 'appendSuccessMessage')) {
            SugarApplication::appendSuccessMessage($msg);
        } else {
            SugarApplication::appendErrorMessage($msg);
        }
        SugarApplication::redirect($returnUrl);
    }

    protected function getAnchors(DateTime $start, DateTime $end, $perDay)
    {
        if (!$perDay) {
            return array('' => array(
                'event_start' => $start->getTimestamp(),
                'event_end' => $end->getTimestamp(),
            ));
        }

        $td = TimeDate::getInstance();
        $start = $td->tzUser($start);
        $end = $td->tzUser($end);
        $day = clone $start;
        $day->setTime(12, 0, 0);
        $lastDay = $end->format('Y-m-d');
        $days = array();
        while ($day->format('Y-m-d') <= $lastDay) {
            $date = $day->format('Y-m-d');
            $anchors = array();
            foreach (array('event_start' => $start, 'event_end' => $end) as $key => $original) {
                $anchor = clone $day;
                $anchor->setTime((int) $original->format('H'), (int) $original->format('i'), (int) $original->format('s'));
                if ($anchor->format('Y-m-d H:i:s') !== $date . ' ' . $original->format('H:i:s')) {
                    $anchors = null;
                    break;
                }
                $anchors[$key] = $anchor->getTimestamp();
            }
            $days[$date] = $anchors;
            $day->modify('+1 day');
        }
        return $days;
    }

    protected function findAvailableResource($type, $qty, $startDb, $endDb)
    {
        global $db;

        $start = $db->quote($startDb);
        $end = $db->quote($endDb);
        $durationMinutes = max(0, (int) floor((strtotime($endDb . ' UTC') - strtotime($startDb . ' UTC')) / 60));
        $sql = "SELECT r.id, r.name, r.contact_id,
                (SELECT COUNT(*) FROM crmsched_resourceallocations ac
                 WHERE ac.resource_id = r.id AND ac.deleted = 0
                   AND ac.allocation_status NOT IN ('released', 'cancelled')) AS active_alloc_count
            FROM crmsched_resources r
            WHERE r.deleted = 0 AND r.is_active = 1 AND r.resource_type = '" . $db->quote($type) . "'
              AND (r.min_shift_minutes IS NULL OR r.min_shift_minutes <= " . $durationMinutes . ")
              AND r.quantity_available - COALESCE((
                SELECT SUM(a.quantity_allocated) FROM crmsched_resourceallocations a
                WHERE a.resource_id = r.id AND a.deleted = 0
                  AND a.allocation_status NOT IN ('released', 'cancelled')
                  AND a.allocated_start < '{$end}' AND a.allocated_end > '{$start}'
              ), 0) >= " . (int) $qty . "
              AND (
                r.contact_id IS NULL OR r.contact_id = ''
                OR NOT EXISTS (
                    SELECT 1 FROM crmsched_resourceallocations vc
                    LEFT JOIN crmsched_resources vr ON vr.id = vc.resource_id AND vr.deleted = 0
                    WHERE vc.deleted = 0
                      AND vc.allocation_status NOT IN ('released', 'cancelled')
                      AND vc.allocated_start < '{$end}' AND vc.allocated_end > '{$start}'
                      AND (vc.shift_contact_id = r.contact_id OR vr.contact_id = r.contact_id)
                )
              )
            ORDER BY active_alloc_count ASC, r.name ASC";

        $row = $db->fetchOne($sql);
        return $row ?: null;
    }
}
