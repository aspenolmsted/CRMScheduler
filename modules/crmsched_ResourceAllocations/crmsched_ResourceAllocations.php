<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

require_once 'include/SugarObjects/templates/basic/Basic.php';

class crmsched_ResourceAllocations extends Basic
{
    public $new_schema = true;
    public $module_dir = 'crmsched_ResourceAllocations';
    public $object_name = 'crmsched_ResourceAllocations';
    public $table_name = 'crmsched_resourceallocations';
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

    // Allocation fields (defined in vardefs.php)
    public $schedule_block_id;
    public $schedule_block_name;
    public $resource_id;
    public $resource_name;
    public $allocated_start;
    public $allocated_end;
    public $quantity_allocated;
    public $allocation_status;
    public $shift_role;
    public $volunteer_notes;
    public $shift_contact_id;
    public $shift_contact_name;
    public $contacts_crmsched_resourceallocations;
    public $checked_in_at;
    public $checked_out_at;
    public $hours_credited;
    public $crmsched_scheduleblocks_crmsched_resourceallocations;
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