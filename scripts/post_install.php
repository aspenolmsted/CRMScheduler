<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

if (!function_exists('post_install')) {
    function post_install()
    {
        require_once('modules/crmsched_Resources/CRMSchedulerMenuInstaller.php');
        require_once('modules/crmsched_ResourceAllocations/CRMSchedulerReportInstaller.php');

        echo CRMSchedulerMenuInstaller::install() . PHP_EOL;
        $result = CRMSchedulerReportInstaller::install();
        echo $result['message'] . PHP_EOL;
    }
}
