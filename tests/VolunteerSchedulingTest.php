<?php

define('sugarEntry', true);

require __DIR__ . '/../manifest.php';
require __DIR__ . '/../custom/Extension/application/Ext/Language/en_us.CRMScheduler_app.php';
require __DIR__ . '/../modules/crmsched_ResourceAllocations/hooks/CRMSchedulerConflictChecker.php';
require __DIR__ . '/../modules/crmsched_ResourceAllocations/hooks/CRMSchedulerAllocationDefaultsHook.php';
require __DIR__ . '/../modules/crmsched_ResourceAllocations/hooks/CRMSchedulerVolunteerHoursHook.php';

function assertTrue($condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function assertThrows(callable $fn, string $expectedSubstring, string $message): void
{
    try {
        $fn();
    } catch (Throwable $e) {
        if (strpos($e->getMessage(), $expectedSubstring) === false) {
            throw new RuntimeException(
                $message . ' (unexpected message: "' . $e->getMessage() . '")'
            );
        }
        return;
    }
    throw new RuntimeException($message . ' (expected exception was not thrown)');
}

// 1. Language dropdowns
assertTrue(
    ($app_list_strings['crmsched_resource_type_list']['volunteer'] ?? '') === 'Volunteer',
    'crmsched_resource_type_list must keep the volunteer option'
);
assertTrue(
    ($app_list_strings['crmsched_shift_role_list']['usher'] ?? '') === 'Usher / Seating',
    'crmsched_shift_role_list must remain intact'
);

// 2. Manifest & Contacts packaging
$copiedSources = array_column($installdefs['copy'], 'from');
assertTrue(
    in_array('<basepath>/custom/Extension/modules/Contacts', $copiedSources, true),
    'manifest.php must copy Contacts extensions'
);
$relMeta = array_column($installdefs['relationships'], 'meta_data');
assertTrue(
    in_array('<basepath>/custom/metadata/contacts_crmsched_resourceallocationsMetaData.php', $relMeta, true),
    'manifest.php must register contacts_crmsched_resourceallocations relationship'
);
assertTrue(
    in_array('<basepath>/custom/metadata/contacts_crmsched_resourcesMetaData.php', $relMeta, true),
    'manifest.php must register contacts_crmsched_resources relationship'
);

$dictionary = array();
require __DIR__ . '/../custom/Extension/modules/Contacts/Ext/Vardefs/CRMScheduler_volunteers.php';
assertTrue(
    isset($dictionary['Contact']['fields']['crmsched_resourceallocations'])
        && isset($dictionary['Contact']['fields']['crmsched_resources']),
    'Contacts vardef extension must define volunteer links'
);
$layout_defs = array();
require __DIR__ . '/../custom/Extension/modules/Contacts/Ext/Layoutdefs/CRMScheduler_shifts_subpanel.php';
assertTrue(
    ($layout_defs['Contacts']['subpanel_setup']['contacts_crmsched_resourceallocations']['get_subpanel_data'] ?? '') === 'crmsched_resourceallocations',
    'Contacts layoutdef must wire Volunteer Shifts subpanel'
);

// 3. Views expose volunteer fields
$viewdefs = array();
require __DIR__ . '/../modules/crmsched_Resources/metadata/editviewdefs.php';
require __DIR__ . '/../modules/crmsched_Resources/metadata/detailviewdefs.php';
require __DIR__ . '/../modules/crmsched_ResourceAllocations/metadata/editviewdefs.php';
require __DIR__ . '/../modules/crmsched_ResourceAllocations/metadata/detailviewdefs.php';

$flattenFields = function (array $panels): array {
    $names = array();
    foreach ($panels as $rows) {
        foreach ($rows as $row) {
            foreach ($row as $cell) {
                if (is_array($cell) && !empty($cell['name'])) {
                    $names[] = $cell['name'];
                }
            }
        }
    }
    return $names;
};

foreach (array('EditView', 'DetailView') as $view) {
    $resFields = $flattenFields($viewdefs['crmsched_Resources'][$view]['panels']);
    foreach (array('contact_name', 'min_shift_minutes', 'skills_certifications') as $field) {
        assertTrue(
            in_array($field, $resFields, true),
            "crmsched_Resources $view must include $field"
        );
    }

    $allocFields = $flattenFields($viewdefs['crmsched_ResourceAllocations'][$view]['panels']);
    foreach (array('shift_contact_name', 'shift_role', 'checked_in_at', 'checked_out_at', 'hours_credited', 'volunteer_notes') as $field) {
        assertTrue(
            in_array($field, $allocFields, true),
            "crmsched_ResourceAllocations $view must include $field"
        );
    }
}

$allocNameCell = $viewdefs['crmsched_ResourceAllocations']['EditView']['panels']['default'][0][0] ?? array();
assertTrue(
    empty($allocNameCell['displayParams']['required']),
    'crmsched_ResourceAllocations EditView name field must be optional'
);

// 4. Mock Sugar DB & TimeDate for conflict checker and hours hook tests
class MockSugarDb
{
    public array $responses = array();

    public function quote($val): string
    {
        return addslashes((string) $val);
    }

    public function fetchOne($sql)
    {
        foreach ($this->responses as $pattern => $result) {
            if (strpos($sql, $pattern) !== false) {
                return $result;
            }
        }
        return false;
    }
}

class MockTimeDate
{
    public function toDb($val)
    {
        return $val;
    }
}

class MockLog
{
    public function fatal($msg): void
    {
    }
}

$GLOBALS['timedate'] = new MockTimeDate();
$GLOBALS['log'] = new MockLog();
$mockDb = new MockSugarDb();
$GLOBALS['db'] = $mockDb;

$checker = new CRMSchedulerConflictChecker();

// 4a. Minimum shift duration enforcement
$mockDb->responses = array(
    'FROM crmsched_resources' => array(
        'name' => 'Ushers',
        'quantity_available' => 5,
        'is_active' => 1,
        'contact_id' => '',
        'min_shift_minutes' => 120,
    ),
);
$shortBean = (object) array(
    'id' => 'ra-1',
    'deleted' => 0,
    'allocation_status' => 'requested',
    'resource_id' => 'res-ushers',
    'allocated_start' => '2026-12-20 18:00:00',
    'allocated_end' => '2026-12-20 19:00:00',
    'quantity_allocated' => 1,
    'shift_contact_id' => 'con-1',
);
assertThrows(
    function () use ($checker, $shortBean) {
        $checker->checkResourceConflict($shortBean, 'before_save', array());
    },
    'minimum shift of 120 minutes',
    'Short shift must be rejected when below min_shift_minutes'
);

// 4b. Named volunteer cannot request quantity > 1
$multiQtyBean = clone $shortBean;
$multiQtyBean->allocated_end = '2026-12-20 21:00:00';
$multiQtyBean->quantity_allocated = 2;
assertThrows(
    function () use ($checker, $multiQtyBean) {
        $checker->checkResourceConflict($multiQtyBean, 'before_save', array());
    },
    'cannot request more than 1 unit',
    'Named volunteer allocation with quantity > 1 must be rejected'
);

// 4c. Volunteer double-booking check across pooled resources
$mockDb->responses = array(
    'FROM crmsched_resources' => array(
        'name' => 'Ushers',
        'quantity_available' => 5,
        'is_active' => 1,
        'contact_id' => '',
        'min_shift_minutes' => 60,
    ),
    'SUM(quantity_allocated)' => array('booked_qty' => 1),
    'LEFT JOIN crmsched_resources r' => array(
        'id' => 'ra-other',
        'name' => 'Box Office - Main Hall',
        'allocated_start' => '2026-12-20 18:30:00',
        'allocated_end' => '2026-12-20 20:30:00',
    ),
);
$overlapVolBean = clone $shortBean;
$overlapVolBean->allocated_end = '2026-12-20 21:00:00';
assertThrows(
    function () use ($checker, $overlapVolBean) {
        $checker->checkResourceConflict($overlapVolBean, 'before_save', array());
    },
    'Volunteer conflict',
    'Double-booked volunteer across pooled resources must be rejected'
);

// 4d. Valid non-conflicting volunteer shift passes
$mockDb->responses['LEFT JOIN crmsched_resources r'] = false;
$checker->checkResourceConflict($overlapVolBean, 'before_save', array());

// 5. Volunteer hours auto-calculation
$hoursHook = new CRMSchedulerVolunteerHoursHook();

$badHoursBean = (object) array(
    'deleted' => 0,
    'checked_in_at' => '2026-12-20 20:00:00',
    'checked_out_at' => '2026-12-20 19:00:00',
    'hours_credited' => null,
    'fetched_row' => array(),
);
assertThrows(
    function () use ($hoursHook, $badHoursBean) {
        $hoursHook->syncHoursCredited($badHoursBean, 'before_save', array());
    },
    'Checked Out At must be later than Checked In At',
    'Invalid check-in/out window must be rejected'
);

$autoHoursBean = (object) array(
    'deleted' => 0,
    'checked_in_at' => '2026-12-20 17:30:00',
    'checked_out_at' => '2026-12-20 20:00:00',
    'hours_credited' => '',
    'fetched_row' => array(),
);
$hoursHook->syncHoursCredited($autoHoursBean, 'before_save', array());
assertTrue(
    $autoHoursBean->hours_credited === '2.50',
    'Expected auto-calculated hours_credited to be 2.50, got ' . var_export($autoHoursBean->hours_credited, true)
);

// Manual override must be preserved
$overrideHoursBean = (object) array(
    'deleted' => 0,
    'checked_in_at' => '2026-12-20 17:30:00',
    'checked_out_at' => '2026-12-20 20:00:00',
    'hours_credited' => '3.00',
    'fetched_row' => array(
        'checked_in_at' => '2026-12-20 17:30:00',
        'checked_out_at' => '2026-12-20 19:30:00',
        'hours_credited' => '2.00',
    ),
);
$hoursHook->syncHoursCredited($overrideHoursBean, 'before_save', array());
assertTrue(
    $overrideHoursBean->hours_credited === '3.00',
    'Manual hours_credited override must be preserved'
);

// 6. Optional Allocation Summary defaults
$defaultsHook = new CRMSchedulerAllocationDefaultsHook();
$mockDb->responses = array(
    'FROM crmsched_scheduleblocks' => array('name' => 'Evening Show'),
    'FROM crmsched_resources' => array('name' => 'Ushers'),
);
$blankSummaryBean = (object) array(
    'deleted' => 0,
    'name' => '   ',
    'schedule_block_id' => 'sb-1',
    'resource_id' => 'res-1',
    'allocated_start' => '2026-12-20 18:00:00',
    'allocated_end' => '2026-12-20 21:30:00',
);
$defaultsHook->applyDefaultSummary($blankSummaryBean, 'before_save', array());
assertTrue(
    $blankSummaryBean->name === 'Evening Show - Ushers (2026-12-20 18:00 - 21:30)',
    'Blank allocation summary must default to block, resource, and start-end time; got: ' . var_export($blankSummaryBean->name, true)
);

$multiDaySummaryBean = (object) array(
    'deleted' => 0,
    'name' => '',
    'schedule_block_name' => 'Overnight Load-Out',
    'resource_name' => 'Stage Crew',
    'allocated_start' => '2026-12-20 22:00:00',
    'allocated_end' => '2026-12-21 02:00:00',
);
$defaultsHook->applyDefaultSummary($multiDaySummaryBean, 'before_save', array());
assertTrue(
    $multiDaySummaryBean->name === 'Overnight Load-Out - Stage Crew (2026-12-20 22:00 - 2026-12-21 02:00)',
    'Multi-day blank summary must include both dates; got: ' . var_export($multiDaySummaryBean->name, true)
);

$customSummaryBean = clone $blankSummaryBean;
$customSummaryBean->name = 'VIP Front Door';
$defaultsHook->applyDefaultSummary($customSummaryBean, 'before_save', array());
assertTrue(
    $customSummaryBean->name === 'VIP Front Door',
    'Non-empty allocation summary must be preserved'
);

echo "Volunteer scheduling tests passed\n";
