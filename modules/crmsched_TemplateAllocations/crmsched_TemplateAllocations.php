<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

require_once 'include/SugarObjects/templates/basic/Basic.php';

class crmsched_TemplateAllocations extends Basic
{
    public $new_schema = true;
    public $module_dir = 'crmsched_TemplateAllocations';
    public $object_name = 'crmsched_TemplateAllocations';
    public $table_name = 'crmsched_templateallocations';
    public $importable = true;

    public $id;
    public $name;
    public $description;
    public $deleted;
    public $assigned_user_id;
    public $assigned_user_name;
    public $template_block_id;
    public $template_block_name;
    public $resource_type;
    public $quantity_allocated;
    public $shift_role;
    public $allocation_status;

    public function bean_implements($interface)
    {
        switch ($interface) {
            case 'ACL':
                return true;
        }
        return false;
    }
}
