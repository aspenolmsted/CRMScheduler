<?php

$dictionary['contacts_crmsched_resourceallocations'] = array(
    'true_relationship_type' => 'one-to-many',
    'relationships' => array(
        'contacts_crmsched_resourceallocations' => array(
            'lhs_module' => 'Contacts',
            'lhs_table' => 'contacts',
            'lhs_key' => 'id',
            'rhs_module' => 'crmsched_ResourceAllocations',
            'rhs_table' => 'crmsched_resourceallocations',
            'rhs_key' => 'volunteer_contact_id',
            'relationship_type' => 'one-to-many',
        ),
    ),
);