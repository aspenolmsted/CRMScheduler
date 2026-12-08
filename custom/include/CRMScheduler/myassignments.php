<?php
if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

/**
 * Returns the resource allocations tied to a contact or a user with a given email
 * in one query. Used by the Joomla com_crmscheduler component.
 * POST: user_name, password (md5), email, show_inactive.
 * Optional action=confirm|note with id (+ note, requested_status, confirmed_status).
 */
global $db;

function crmsched_myassignments_out($data, $code = 200)
{
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    sugar_cleanup(true);
}

$email = strtoupper(trim((string) ($_POST['email'] ?? '')));
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    crmsched_myassignments_out(array('error' => 'Invalid email'), 400);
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
$contactIds = $emailIds('Contacts');
$contactMatch = "(ra.volunteer_contact_id IN ($contactIds) OR r.contact_id IN ($contactIds))";

$sql = "SELECT ra.id, ra.name, ra.allocated_start, ra.allocated_end, ra.quantity_allocated, "
    . "ra.allocation_status, ra.shift_role, ra.volunteer_notes, ra.volunteer_contact_id, ra.assigned_user_id, "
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
$action = (string) ($_POST['action'] ?? '');
if ($action === 'confirm' || $action === 'note') {
    $id = $db->quote((string) ($_POST['id'] ?? ''));
    $sql .= " AND ra.id = '$id'";
} elseif (empty($_POST['show_inactive'])) {
    $sql .= " AND (ra.allocation_status IS NULL OR ra.allocation_status NOT IN ('released','cancelled'))";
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
    $rows[] = array(
        'id' => $row['id'],
        'allocated_start' => $row['allocated_start'],
        'allocated_end' => $row['allocated_end'],
        'quantity_allocated' => $row['quantity_allocated'],
        'allocation_status' => $row['allocation_status'],
        'shift_role' => $row['shift_role'],
        'volunteer_notes' => $row['volunteer_notes'],
        'resource' => array('name' => $row['resource_name'], 'resource_type' => $row['resource_type']),
        'block' => array('name' => $row['block_name'], 'start_datetime' => $row['block_start'], 'end_datetime' => $row['block_end']),
        'event' => array('name' => $row['event_name'], 'date_start' => $row['event_start'], 'date_end' => $row['event_end']),
        'via' => $via,
    );
}

if ($action === 'confirm' || $action === 'note') {
    if (count($rows) !== 1) {
        crmsched_myassignments_out(array('error' => 'Assignment not found'), 404);
    }
    $bean = BeanFactory::getBean('crmsched_ResourceAllocations', $rows[0]['id']);
    if ($action === 'confirm') {
        $requested = (string) ($_POST['requested_status'] ?? 'requested');
        if ($bean->allocation_status !== $requested) {
            crmsched_myassignments_out(array('error' => 'Only requested assignments can be confirmed'), 409);
        }
        $bean->allocation_status = (string) ($_POST['confirmed_status'] ?? 'confirmed');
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

crmsched_myassignments_out(array('assignments' => $rows));
