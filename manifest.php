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
    'version' => '1.1.1',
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
        array(
            'module' => 'crmsched_ScheduleTemplates',
            'class' => 'crmsched_ScheduleTemplates',
            'path' => 'modules/crmsched_ScheduleTemplates/crmsched_ScheduleTemplates.php',
            'tab' => true,
        ),
        array(
            'module' => 'crmsched_TemplateBlocks',
            'class' => 'crmsched_TemplateBlocks',
            'path' => 'modules/crmsched_TemplateBlocks/crmsched_TemplateBlocks.php',
            'tab' => false,
        ),
        array(
            'module' => 'crmsched_TemplateAllocations',
            'class' => 'crmsched_TemplateAllocations',
            'path' => 'modules/crmsched_TemplateAllocations/crmsched_TemplateAllocations.php',
            'tab' => false,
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
            'from' => '<basepath>/modules/crmsched_ScheduleTemplates',
            'to' => 'modules/crmsched_ScheduleTemplates',
        ),
        array(
            'from' => '<basepath>/modules/crmsched_TemplateBlocks',
            'to' => 'modules/crmsched_TemplateBlocks',
        ),
        array(
            'from' => '<basepath>/modules/crmsched_TemplateAllocations',
            'to' => 'modules/crmsched_TemplateAllocations',
        ),
        array(
            'from' => '<basepath>/custom/include/generic/SugarWidgets',
            'to' => 'custom/include/generic/SugarWidgets',
        ),
        array(
            'from' => '<basepath>/custom/Extension/modules/FP_events',
            'to' => 'custom/Extension/modules/FP_events',
        ),
        array(
            'from' => '<basepath>/custom/Extension/modules/Contacts',
            'to' => 'custom/Extension/modules/Contacts',
        ),
        array(
            'from' => '<basepath>/custom/Extension/modules/ev_Programs',
            'to' => 'custom/Extension/modules/ev_Programs',
        ),
        array(
            'from' => '<basepath>/custom/Extension/application/Ext/EntryPointRegistry',
            'to' => 'custom/Extension/application/Ext/EntryPointRegistry',
        ),
        array(
            'from' => '<basepath>/custom/Extension/application/Ext/LogicHooks',
            'to' => 'custom/Extension/application/Ext/LogicHooks',
        ),
        array(
            'from' => '<basepath>/custom/include/CRMScheduler',
            'to' => 'custom/include/CRMScheduler',
        ),
    ),

    'post_execute' => array(
        '<basepath>/scripts/post_install.php',
    ),

    // 3. Relationships
    'relationships' => array(
        array(
            'meta_data' => '<basepath>/custom/metadata/fp_events_crmsched_scheduleblocksMetaData.php',
        ),
        array(
            'meta_data' => '<basepath>/custom/metadata/contacts_crmsched_resourceallocationsMetaData.php',
        ),
        array(
            'meta_data' => '<basepath>/custom/metadata/contacts_crmsched_resourcesMetaData.php',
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
        array(
            'from' => '<basepath>/custom/Extension/modules/Contacts/Ext/Language/en_us.CRMScheduler.php',
            'to_module' => 'Contacts',
            'language' => 'en_us',
        ),
    ),
);