<?php

define('sugarEntry', true);

require __DIR__ . '/../manifest.php';
require __DIR__ . '/../custom/Extension/application/Ext/Language/en_us.CRMScheduler_app.php';
require __DIR__ . '/../modules/crmsched_Resources/CRMSchedulerMenuInstaller.php';

function checkMenuFilter($condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$expectedModules = array(
    'crmsched_Resources',
    'crmsched_ScheduleBlocks',
    'crmsched_ResourceAllocations',
    'crmsched_ScheduleTemplates',
);

checkMenuFilter(
    CRMSchedulerMenuInstaller::MODULES === $expectedModules,
    'CRMScheduler menu filter must contain every user-facing scheduler module'
);
checkMenuFilter(
    ($app_strings[CRMSchedulerMenuInstaller::GROUP_LABEL] ?? '') === 'CRMScheduler',
    'CRMScheduler menu filter label must be installed'
);

$beansByModule = array();
foreach ($installdefs['beans'] as $bean) {
    $beansByModule[$bean['module']] = $bean;
}
foreach (CRMSchedulerMenuInstaller::MODULES as $module) {
    checkMenuFilter(
        isset($beansByModule[$module]) && $beansByModule[$module]['tab'] === true,
        $module . ' must be registered as an available SuiteCRM tab'
    );
}

$postInstall = file_get_contents(__DIR__ . '/../scripts/post_install.php');
checkMenuFilter(
    strpos($postInstall, 'CRMSchedulerMenuInstaller::install()') !== false,
    'Module menu filter installation must run from the post-install hook'
);
checkMenuFilter(
    in_array('<basepath>/scripts/post_install.php', $installdefs['post_execute'], true),
    'Post-install script must be registered in the manifest'
);

$originalCwd = getcwd();
$tempRoot = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'crmscheduler-menu-' . bin2hex(random_bytes(5));
mkdir($tempRoot, 0775, true);
$GLOBALS['tabStructure'] = array(
    'LBL_GROUPTAB_ALL' => array(
        'label' => 'LBL_GROUPTAB_ALL',
        'modules' => array('Home', 'crmsched_Resources', 'Accounts'),
    ),
    'LBL_GROUPTAB_OTHER' => array(
        'label' => 'LBL_GROUPTAB_OTHER',
        'modules' => array('crmsched_ScheduleTemplates', 'Contacts'),
    ),
);

try {
    chdir($tempRoot);
    CRMSchedulerMenuInstaller::install();
    $installed = $GLOBALS['tabStructure'];
    checkMenuFilter(
        ($installed[CRMSchedulerMenuInstaller::GROUP_LABEL]['modules'] ?? array()) === $expectedModules,
        'Installed CRMScheduler filter has the wrong module order'
    );
    checkMenuFilter(
        ($installed['LBL_GROUPTAB_ALL']['modules'] ?? array()) === array('Home', 'Accounts'),
        'CRMScheduler modules must be removed from existing menu filters'
    );
    checkMenuFilter(
        ($installed['LBL_GROUPTAB_OTHER']['modules'] ?? array()) === array('Contacts'),
        'CRMScheduler modules must not remain in other filters'
    );
    checkMenuFilter(
        is_file('custom/include/tabConfig.php'),
        'CRMScheduler filter must be persisted to SuiteCRM tab configuration'
    );
} finally {
    chdir($originalCwd);
    if (is_file($tempRoot . DIRECTORY_SEPARATOR . 'custom/include/tabConfig.php')) {
        unlink($tempRoot . DIRECTORY_SEPARATOR . 'custom/include/tabConfig.php');
    }
    if (is_dir($tempRoot . DIRECTORY_SEPARATOR . 'custom/include')) {
        rmdir($tempRoot . DIRECTORY_SEPARATOR . 'custom/include');
    }
    if (is_dir($tempRoot . DIRECTORY_SEPARATOR . 'custom')) {
        rmdir($tempRoot . DIRECTORY_SEPARATOR . 'custom');
    }
    if (is_dir($tempRoot)) {
        rmdir($tempRoot);
    }
}

echo "Module menu filter tests passed\n";
