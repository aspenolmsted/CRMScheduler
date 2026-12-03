<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

require_once 'include/SugarObjects/templates/basic/Basic.php';

class crmsched_ScheduleTemplates extends Basic
{
    public $new_schema = true;
    public $module_dir = 'crmsched_ScheduleTemplates';
    public $object_name = 'crmsched_ScheduleTemplates';
    public $table_name = 'crmsched_scheduletemplates';
    public $importable = true;

    public $id;
    public $name;
    public $description;
    public $deleted;
    public $assigned_user_id;
    public $assigned_user_name;
    public $is_active;

    public function bean_implements($interface)
    {
        switch ($interface) {
            case 'ACL':
                return true;
        }
        return false;
    }
}
