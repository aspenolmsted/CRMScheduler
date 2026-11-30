<?php

$manifest = array(
    'acceptable_sugar_versions' => array(
        'regex_matches' => array(
            '^6\.5\.[0-9]+$',
            '^7\.[0-9]+\.[0-9]+$',
            '^8\.[0-9]+\.[0-9]+$',
        ),
    ),
    'acceptable_sugar_flavors' => array(
        'CE',
        'PRO',
        'ENT',
    ),
    'readme' => 'README.md',
    'key' => 'crmsched',
    'author' => 'Aspen Olmsted',
    'description' => 'Event phase scheduling, bookable resources, time-bound resource allocations, and conflict checking for SuiteCRM.',
    'icon' => '',
    'is_uninstallable' => true,
    'name' => 'CRMScheduler',
    'published_date' => '2026-11-30 14:43:00',
    'type' => 'module',
    'version' => '1.0.10',
    'remove_tables' => 'prompt',
);

$installdefs = array(
    'id' => 'crmsched',

    // 1. Register Custom Beans & Modules
    'beans' => array(
        array(
            'module' => 'crmsched_Resources',
            'class' => 'crmsched_Resources',
            'path' => 'modules/crmsched_Resources/crmsched_Resources.php',
            'tab' => true,
        ),
        array(
            'module' => 'crmsched_ScheduleBlocks',
            'class' => 'crmsched_ScheduleBlocks',
            'path' => 'modules/crmsched_ScheduleBlocks/crmsched_ScheduleBlocks.php',
            'tab' => true,
        ),
        array(
            'module' => 'crmsched_ResourceAllocations',
            'class' => 'crmsched_ResourceAllocations',
            'path' => 'modules/crmsched_ResourceAllocations/crmsched_ResourceAllocations.php',
            'tab' => true,
        ),
    ),

    // 2. Copy Module Directories & Custom Extensions
    'copy' => array(
        array(
            'from' => '<basepath>/modules/crmsched_Resources',
            'to' => 'modules/crmsched_Resources',
        ),
        array(
            'from' => '<basepath>/modules/crmsched_ScheduleBlocks',
            'to' => 'modules/crmsched_ScheduleBlocks',
        ),
        array(
            'from' => '<basepath>/modules/crmsched_ResourceAllocations',
            'to' => 'modules/crmsched_ResourceAllocations',
        ),
        array(
            'from' => '<basepath>/custom/Extension/modules/FP_events',
            'to' => 'custom/Extension/modules/FP_events',
        ),
    ),

    // 3. Relationships (FP_events -> crmsched_ScheduleBlocks)
    'relationships' => array(
        array(
            'meta_data' => '<basepath>/custom/metadata/fp_events_crmsched_scheduleblocksMetaData.php',
        ),
    ),

    // 4. Language Strings & Dropdown Lists
    'language' => array(
        array(
            'from' => '<basepath>/custom/Extension/application/Ext/Language/en_us.CRMScheduler_app.php',
            'to_module' => 'application',
            'language' => 'en_us',
        ),
        array(
            'from' => '<basepath>/custom/Extension/modules/FP_events/Ext/Language/en_us.CRMScheduler.php',
            'to_module' => 'FP_events',
            'language' => 'en_us',
        ),
    ),
);