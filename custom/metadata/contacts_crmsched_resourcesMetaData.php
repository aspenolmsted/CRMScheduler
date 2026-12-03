<?php

$dictionary['contacts_crmsched_resources'] = array(
    'true_relationship_type' => 'one-to-many',
    'relationships' => array(
        'contacts_crmsched_resources' => array(
            'lhs_module' => 'Contacts',
            'lhs_table' => 'contacts',
            'lhs_key' => 'id',
            'rhs_module' => 'crmsched_Resources',
            'rhs_table' => 'crmsched_resources',
            'rhs_key' => 'contact_id',
            'relationship_type' => 'one-to-many',
        ),
    ),
);