<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

require_once 'include/SugarObjects/templates/basic/Basic.php';

class crmsched_ScheduleBlocks extends Basic
{
    public $new_schema = true;
    public $module_dir = 'crmsched_ScheduleBlocks';
    public $object_name = 'crmsched_ScheduleBlocks';
    public $table_name = 'crmsched_scheduleblocks';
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

    // Schedule block fields (defined in vardefs.php)
    public $phase_type;
    public $start_datetime;
    public $end_datetime;
    public $block_status;
    public $fp_event_id;
    public $source_template_block_id;
    public $source_template_date;
    public $fp_event_name;
    public $fp_events_crmsched_scheduleblocks;
    public $crmsched_scheduleblocks_crmsched_resourceallocations;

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