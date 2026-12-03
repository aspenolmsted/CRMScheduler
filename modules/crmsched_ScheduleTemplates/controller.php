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
        $templateId = $_REQUEST['template_id'] ?? '';
        $eventUrl = 'index.php?module=FP_events&action=DetailView&record=' . urlencode($eventId);

        $event = BeanFactory::getBean('FP_events', $eventId);
        $template = BeanFactory::getBean('crmsched_ScheduleTemplates', $templateId);

        if (!$event || empty($event->id) || !$template || empty($template->id)) {
            SugarApplication::appendErrorMessage('Select an event and a schedule template.');
            SugarApplication::redirect($eventUrl);
        }
        if (!$event->ACLAccess('edit') || empty($template->is_active)) {
            SugarApplication::appendErrorMessage('The template is inactive or you do not have access to edit this event.');
            SugarApplication::redirect($eventUrl);
        }
        if (empty($event->date_start) || empty($event->date_end)) {
            SugarApplication::appendErrorMessage('The event needs a start and end date before a template can be applied.');
            SugarApplication::redirect($eventUrl);
        }

        $anchors = array(
            'event_start' => strtotime($event->date_start . ' UTC'),
            'event_end' => strtotime($event->date_end . ' UTC'),
        );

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

        foreach ($tbIds as $tbId) {
            $tb = BeanFactory::getBean('crmsched_TemplateBlocks', $tbId);
            if (!$tb || empty($tb->id)) {
                continue;
            }
            $dupe = $db->fetchOne(
                "SELECT id FROM crmsched_scheduleblocks WHERE deleted = 0 AND fp_event_id = '" . $db->quote($event->id) .
                "' AND source_template_block_id = '" . $db->quote($tb->id) . "'"
            );
            if ($dupe) {
                $skipped[] = $tb->name;
                continue;
            }

            $startTs = ($anchors[$tb->start_anchor] ?? $anchors['event_start']) + ((int) $tb->start_offset_minutes) * 60;
            $endTs = ($anchors[$tb->end_anchor] ?? $anchors['event_end']) + ((int) $tb->end_offset_minutes) * 60;
            if ($endTs <= $startTs) {
                $warnings[] = 'Block "' . $tb->name . '" skipped: computed end is not after start.';
                continue;
            }
            $startDb = gmdate('Y-m-d H:i:s', $startTs);
            $endDb = gmdate('Y-m-d H:i:s', $endTs);

            $block = BeanFactory::newBean('crmsched_ScheduleBlocks');
            $block->name = $tb->name;
            $block->fp_event_id = $event->id;
            $block->phase_type = $tb->phase_type;
            $block->block_status = $tb->block_status;
            $block->start_datetime = $startDb;
            $block->end_datetime = $endDb;
            $block->source_template_block_id = $tb->id;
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
                    $warnings[] = 'No available "' . $ta->resource_type . '" resource for "' . $tb->name . '" (' . $ta->name . ').';
                    continue;
                }

                $alloc = BeanFactory::newBean('crmsched_ResourceAllocations');
                $alloc->name = $tb->name . ' - ' . $resource['name'];
                $alloc->schedule_block_id = $block->id;
                $alloc->resource_id = $resource['id'];
                $alloc->allocated_start = $startDb;
                $alloc->allocated_end = $endDb;
                $alloc->quantity_allocated = $qty;
                $alloc->shift_role = $ta->shift_role;
                $alloc->allocation_status = 'hold';
                $alloc->assigned_user_id = $current_user->id;
                try {
                    $alloc->save();
                    $createdAllocs++;
                } catch (Exception $e) {
                    $warnings[] = 'Could not allocate "' . $resource['name'] . '" for "' . $tb->name . '": ' . $e->getMessage();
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
        }
        SugarApplication::appendErrorMessage($msg);
        SugarApplication::redirect($eventUrl);
    }

    protected function findAvailableResource($type, $qty, $startDb, $endDb)
    {
        global $db;

        $start = $db->quote($startDb);
        $end = $db->quote($endDb);
        $sql = "SELECT r.id, r.name FROM crmsched_resources r
            WHERE r.deleted = 0 AND r.is_active = 1 AND r.resource_type = '" . $db->quote($type) . "'
              AND r.quantity_available - COALESCE((
                SELECT SUM(a.quantity_allocated) FROM crmsched_resourceallocations a
                WHERE a.resource_id = r.id AND a.deleted = 0
                  AND a.allocation_status NOT IN ('released', 'cancelled')
                  AND a.allocated_start < '{$end}' AND a.allocated_end > '{$start}'
              ), 0) >= " . (int) $qty . "
            ORDER BY r.name";

        $row = $db->fetchOne($sql);
        return $row ?: null;
    }
}
