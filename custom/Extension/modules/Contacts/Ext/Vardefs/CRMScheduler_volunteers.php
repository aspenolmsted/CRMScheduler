<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$dictionary['Contact']['fields']['crmsched_resourceallocations'] = array(
    'name' => 'crmsched_resourceallocations',
    'type' => 'link',
    'relationship' => 'contacts_crmsched_resourceallocations',
    'module' => 'crmsched_ResourceAllocations',
    'bean_name' => 'crmsched_ResourceAllocations',
    'source' => 'non-db',
    'vname' => 'LBL_CRMSCHED_VOLUNTEER_SHIFTS_SUBPANEL_TITLE',
);

$dictionary['Contact']['fields']['crmsched_resources'] = array(
    'name' => 'crmsched_resources',
    'type' => 'link',
    'relationship' => 'contacts_crmsched_resources',
    'module' => 'crmsched_Resources',
    'bean_name' => 'crmsched_Resources',
    'source' => 'non-db',
    'vname' => 'LBL_CRMSCHED_VOLUNTEER_RESOURCES_SUBPANEL_TITLE',
);
