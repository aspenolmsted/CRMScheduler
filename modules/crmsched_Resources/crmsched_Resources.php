<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

require_once 'include/SugarObjects/templates/basic/Basic.php';

class crmsched_Resources extends Basic
{
    public $new_schema = true;
    public $module_dir = 'crmsched_Resources';
    public $object_name = 'crmsched_Resources';
    public $table_name = 'crmsched_resources';
    public $importable = true;

    public $id;
    public $name;
    public $date_entered;
    public $date_modified;
    public $modified_user_id;
    public $modified_by_name;
    public $created_by;
    public $created_by_name;
    public $description;
    public $deleted;
    public $created_by_link;
    public $modified_user_link;
    public $assigned_user_id;
    public $assigned_user_name;
    public $assigned_user_link;
    public $SecurityGroups;

    // Custom resource fields (defined in vardefs.php)
    public $resource_type;
    public $capacity;
    public $quantity_available;
    public $setup_buffer_minutes;
    public $teardown_buffer_minutes;
    public $location_notes;
    public $is_active;
    public $contact_id;
    public $contact_name;
    public $contacts_crmsched_resources;
    public $skills_certifications;
    public $min_shift_minutes;
    public $crmsched_resources_crmsched_resourceallocations;

    public function __construct()
    {
        parent::__construct();
    }

    public function bean_implements($interface)
    {
        switch ($interface) {
            case 'ACL':
                return true;
        }
        return false;
    }
}