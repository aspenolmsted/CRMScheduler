<?php
if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

/**
 * Returns the resource allocations tied to a contact or a user with a given email
 * in one query, plus optional open volunteer shifts. Used by the Joomla com_crmscheduler component.
 * POST: user_name, password (md5), email, show_inactive, show_past, show_open_shifts.
 * Optional action=confirm|decline|note|claim with id (+ note, requested_status, confirmed_status, declined_status).
 */
global $db, $sugar_config;

function crmsched_myassignments_out($data, $code = 200)
{
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    sugar_cleanup(true);
}

function crmsched_myassignments_verify_signature(string $email, string $action, string $id): bool
{
    global $sugar_config;
    $secret = trim((string) ($sugar_config['crmscheduler_api_secret'] ?? getenv('CRMSCHEDULER_API_SECRET') ?: ''));
    if ($secret === '') {
        return true;
    }
    $ts = trim((string) ($_SERVER['HTTP_X_CRMSCHEDULER_TIMESTAMP'] ?? ''));
    $sig = trim((string) ($_SERVER['HTTP_X_CRMSCHEDULER_SIGNATURE'] ?? ''));
    if ($ts === '' || !ctype_digit($ts) || abs(time() - (int) $ts) > 300 || $sig === '') {
        return false;
    }
    $expected = hash_hmac('sha256', $ts . '|' . $email . '|' . $action . '|' . $id, $secret);
    return hash_equals($expected, $sig);
}

function crmsched_myassignments_shift_labels(): array
{
    $labels = $GLOBALS['app_list_strings']['crmsched_shift_role_list'] ?? array();
    if (!empty($labels)) {
        return $labels;
    }
    $langFile = 'custom/Extension/application/Ext/Language/en_us.CRMScheduler_app.php';
    if (is_file($langFile)) {
        $app_strings = array();
        $app_list_strings = array();
        include $langFile;
        return $app_list_strings['crmsched_shift_role_list'] ?? array();
    }
    return array();
}

function crmsched_myassignments_format_row(array $row, array $shiftLabels, string $nowUtc, array $via = array()): array
{
    $endTime = (string) ($row['allocated_end'] ?: ($row['block_end'] ?? ''));
    $roleKey = (string) ($row['shift_role'] ?? '');
    return array(
        'id' => $row['id'],
        'allocated_start' => $row['allocated_start'],
        'allocated_end' => $row['allocated_end'],
        'quantity_allocated' => $row['quantity_allocated'],
        'allocation_status' => $row['allocation_status'],
        'shift_role' => $roleKey,
        'shift_role_label' => $shiftLabels[$roleKey] ?? $roleKey,
        'volunteer_notes' => $row['volunteer_notes'],
        'is_past' => ($endTime !== '' && $endTime !== '0000-00-00 00:00:00' && $endTime < $nowUtc),
        'resource' => array('name' => $row['resource_name'], 'resource_type' => $row['resource_type']),
        'block' => array('name' => $row['block_name'], 'start_datetime' => $row['block_start'], 'end_datetime' => $row['block_end']),
        'event' => array('name' => $row['event_name'], 'date_start' => $row['event_start'], 'date_end' => $row['event_end']),
        'via' => $via,
    );
}

$email = strtoupper(trim((string) ($_POST['email'] ?? '')));
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    crmsched_myassignments_out(array('error' => 'Invalid email'), 400);
}

$action = (string) ($_POST['action'] ?? '');
$actionId = (string) ($_POST['id'] ?? '');
if (!crmsched_myassignments_verify_signature($email, $action, $actionId)) {
    crmsched_myassignments_out(array('error' => 'Invalid API signature'), 403);
}

require_once 'modules/Users/authentication/AuthenticationController.php';
$auth = new AuthenticationController();
$ok = $auth->login((string) ($_POST['user_name'] ?? ''), (string) ($_POST['password'] ?? ''), array('passwordEncrypted' => true));
if (!$ok || empty($GLOBALS['current_user']->id)) {
    crmsched_myassignments_out(array('error' => 'Authentication failed'), 403);
}

$e = $db->quote($email);
$emailIds = function ($module) use ($db, $e) {
    $m = $db->quote($module);
    return "SELECT eabr.bean_id FROM email_addr_bean_rel eabr "
        . "JOIN email_addresses ea ON ea.id = eabr.email_address_id "
        . "WHERE eabr.bean_module = '$m' AND eabr.deleted = 0 AND ea.deleted = 0 AND ea.email_address_caps = '$e'";
};
$nowUtc = gmdate('Y-m-d H:i:s');
$shiftLabels = crmsched_myassignments_shift_labels();
$requestedStatus = trim((string) ($_POST['requested_status'] ?? 'requested')) ?: 'requested';
$confirmedStatus = trim((string) ($_POST['confirmed_status'] ?? 'confirmed')) ?: 'confirmed';
$declinedStatus = trim((string) ($_POST['declined_status'] ?? 'released')) ?: 'released';

if ($action === 'claim') {
    $contactRow = $db->fetchOne($emailIds('Contacts') . " LIMIT 1");
    $contactId = $contactRow['bean_id'] ?? '';
    if ($contactId === '') {
        crmsched_myassignments_out(array('error' => 'No matching Contact record found for your email'), 400);
    }

    $idQuoted = $db->quote($actionId);
    $openSql = "SELECT ra.id, ra.quantity_allocated, ra.allocation_status "
        . "FROM crmsched_resourceallocations ra "
        . "JOIN crmsched_resources r ON r.id = ra.resource_id AND r.deleted = 0 "
        . "WHERE ra.deleted = 0 AND ra.id = '$idQuoted' "
        . "AND r.is_active = 1 AND r.resource_type = 'volunteer' "
        . "AND (ra.shift_contact_id IS NULL OR ra.shift_contact_id = '') "
        . "AND (r.contact_id IS NULL OR r.contact_id = '')";
    $openRow = $db->fetchOne($openSql);
    if (!$openRow) {
        crmsched_myassignments_out(array('error' => 'Open volunteer shift not found'), 404);
    }
    if ($openRow['allocation_status'] !== $requestedStatus) {
        crmsched_myassignments_out(array('error' => 'This shift is no longer open to claim'), 409);
    }

    $bean = BeanFactory::getBean('crmsched_ResourceAllocations', $actionId);
    if (!$bean || empty($bean->id) || !$bean->ACLAccess('save')) {
        crmsched_myassignments_out(array('error' => 'Permission denied to claim assignment'), 403);
    }

    $origQty = max(1, (int) $bean->quantity_allocated);
    try {
        if ($origQty === 1) {
            $bean->shift_contact_id = $contactId;
            $bean->allocation_status = $confirmedStatus;
            $bean->save();
        } else {
            $bean->quantity_allocated = $origQty - 1;
            $bean->save();

            $claimBean = BeanFactory::newBean('crmsched_ResourceAllocations');
            $claimBean->name = $bean->name;
            $claimBean->schedule_block_id = $bean->schedule_block_id;
            $claimBean->resource_id = $bean->resource_id;
            $claimBean->allocated_start = $bean->allocated_start;
            $claimBean->allocated_end = $bean->allocated_end;
            $claimBean->shift_role = $bean->shift_role;
            $claimBean->assigned_user_id = $bean->assigned_user_id;
            $claimBean->shift_contact_id = $contactId;
            $claimBean->quantity_allocated = 1;
            $claimBean->allocation_status = $confirmedStatus;
            try {
                $claimBean->save();
            } catch (Exception $claimEx) {
                $bean->quantity_allocated = $origQty;
                $bean->save();
                throw $claimEx;
            }
        }
    } catch (Exception $ex) {
        crmsched_myassignments_out(array('error' => $ex->getMessage()), 409);
    }

    crmsched_myassignments_out(array('ok' => true));
}

$contactIds = $emailIds('Contacts');
$contactMatch = "(ra.shift_contact_id IN ($contactIds) OR r.contact_id IN ($contactIds))";

$sql = "SELECT ra.id, ra.name, ra.allocated_start, ra.allocated_end, ra.quantity_allocated, "
    . "ra.allocation_status, ra.shift_role, ra.volunteer_notes, ra.shift_contact_id, ra.assigned_user_id, "
    . "r.name AS resource_name, r.resource_type, "
    . "sb.name AS block_name, sb.start_datetime AS block_start, sb.end_datetime AS block_end, "
    . "ev.name AS event_name, ev.date_start AS event_start, ev.date_end AS event_end, "
    . "$contactMatch AS via_contact, "
    . "(ra.assigned_user_id IN (" . $emailIds('Users') . ")) AS via_owner "
    . "FROM crmsched_resourceallocations ra "
    . "LEFT JOIN crmsched_resources r ON r.id = ra.resource_id AND r.deleted = 0 "
    . "LEFT JOIN crmsched_scheduleblocks sb ON sb.id = ra.schedule_block_id AND sb.deleted = 0 "
    . "LEFT JOIN fp_events ev ON ev.id = sb.fp_event_id AND ev.deleted = 0 "
    . "WHERE ra.deleted = 0 AND ($contactMatch "
    . "OR ra.assigned_user_id IN (" . $emailIds('Users') . "))";

$isWriteAction = in_array($action, array('confirm', 'decline', 'note'), true);
if ($isWriteAction) {
    $id = $db->quote($actionId);
    $sql .= " AND ra.id = '$id'";
} else {
    if (empty($_POST['show_inactive'])) {
        $sql .= " AND (ra.allocation_status IS NULL OR ra.allocation_status NOT IN ('released','cancelled'))";
    }
    $showPast = !isset($_POST['show_past']) || !empty($_POST['show_past']);
    if (!$showPast) {
        $nowQuoted = $db->quote($nowUtc);
        $sql .= " AND COALESCE(ra.allocated_end, sb.end_datetime, ra.allocated_start, sb.start_datetime) >= '$nowQuoted'";
    }
}
$sql .= " ORDER BY COALESCE(ra.allocated_start, sb.start_datetime)";

$rows = array();
$res = $db->query($sql);
while ($row = $db->fetchByAssoc($res)) {
    $via = array();
    if (!empty($row['via_contact'])) {
        $via[] = 'contact';
    }
    if (!empty($row['via_owner'])) {
        $via[] = 'owner';
    }
    $rows[] = crmsched_myassignments_format_row($row, $shiftLabels, $nowUtc, $via);
}

if ($isWriteAction) {
    if (count($rows) !== 1) {
        crmsched_myassignments_out(array('error' => 'Assignment not found'), 404);
    }
    $bean = BeanFactory::getBean('crmsched_ResourceAllocations', $rows[0]['id']);
    if (!$bean || empty($bean->id) || !$bean->ACLAccess('save')) {
        crmsched_myassignments_out(array('error' => 'Permission denied'), 403);
    }
    if ($action === 'confirm') {
        if ($bean->allocation_status !== $requestedStatus) {
            crmsched_myassignments_out(array('error' => 'Only requested assignments can be confirmed'), 409);
        }
        $bean->allocation_status = $confirmedStatus;
    } elseif ($action === 'decline') {
        if (!in_array($bean->allocation_status, array($requestedStatus, $confirmedStatus), true)) {
            crmsched_myassignments_out(array('error' => 'Only requested or confirmed assignments can be declined'), 409);
        }
        $bean->allocation_status = $declinedStatus;
        if (isset($_POST['note']) && trim((string) $_POST['note']) !== '') {
            $bean->volunteer_notes = mb_substr((string) $_POST['note'], 0, 4000);
        }
    } else {
        $bean->volunteer_notes = mb_substr((string) ($_POST['note'] ?? ''), 0, 4000);
    }
    try {
        $bean->save();
    } catch (Exception $ex) {
        crmsched_myassignments_out(array('error' => $ex->getMessage()), 409);
    }
    crmsched_myassignments_out(array('ok' => true));
}

$openShifts = array();
if (!empty($_POST['show_open_shifts'])) {
    $reqQuoted = $db->quote($requestedStatus);
    $nowQuoted = $db->quote($nowUtc);
    $openSql = "SELECT ra.id, ra.name, ra.allocated_start, ra.allocated_end, ra.quantity_allocated, "
        . "ra.allocation_status, ra.shift_role, ra.volunteer_notes, "
        . "r.name AS resource_name, r.resource_type, "
        . "sb.name AS block_name, sb.start_datetime AS block_start, sb.end_datetime AS block_end, "
        . "ev.name AS event_name, ev.date_start AS event_start, ev.date_end AS event_end "
        . "FROM crmsched_resourceallocations ra "
        . "JOIN crmsched_resources r ON r.id = ra.resource_id AND r.deleted = 0 "
        . "LEFT JOIN crmsched_scheduleblocks sb ON sb.id = ra.schedule_block_id AND sb.deleted = 0 "
        . "LEFT JOIN fp_events ev ON ev.id = sb.fp_event_id AND ev.deleted = 0 "
        . "WHERE ra.deleted = 0 AND r.is_active = 1 AND r.resource_type = 'volunteer' "
        . "AND (ra.shift_contact_id IS NULL OR ra.shift_contact_id = '') "
        . "AND (r.contact_id IS NULL OR r.contact_id = '') "
        . "AND ra.allocation_status = '$reqQuoted' "
        . "AND COALESCE(ra.allocated_end, sb.end_datetime, ra.allocated_start, sb.start_datetime) >= '$nowQuoted' "
        . "ORDER BY COALESCE(ra.allocated_start, sb.start_datetime)";
    $openRes = $db->query($openSql);
    while ($row = $db->fetchByAssoc($openRes)) {
        $openShifts[] = crmsched_myassignments_format_row($row, $shiftLabels, $nowUtc);
    }
}

crmsched_myassignments_out(array('assignments' => $rows, 'open_shifts' => $openShifts));
