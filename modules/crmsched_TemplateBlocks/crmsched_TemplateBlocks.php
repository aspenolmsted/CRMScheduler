<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

require_once 'include/SugarObjects/templates/basic/Basic.php';

class crmsched_TemplateBlocks extends Basic
{
    public $new_schema = true;
    public $module_dir = 'crmsched_TemplateBlocks';
    public $object_name = 'crmsched_TemplateBlocks';
    public $table_name = 'crmsched_templateblocks';
    public $importable = true;

    public $id;
    public $name;
    public $description;
    public $deleted;
    public $assigned_user_id;
    public $assigned_user_name;
    public $template_id;
    public $template_name;
    public $phase_type;
    public $block_status;
    public $start_anchor;
    public $start_offset_minutes;
    public $end_anchor;
    public $end_offset_minutes;

    public function bean_implements($interface)
    {
        switch ($interface) {
            case 'ACL':
                return true;
        }
        return false;
    }
}
