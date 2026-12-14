<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

class CRMSchedulerMenuInstaller
{
    public const GROUP_LABEL = 'LBL_GROUPTAB_CRMSCHEDULER';
    public const MODULES = array(
        'crmsched_Resources',
        'crmsched_ScheduleBlocks',
        'crmsched_ResourceAllocations',
        'crmsched_ScheduleTemplates',
    );

    public static function install(): string
    {
        $tabStructure = self::loadTabStructure();
        $schedulerModules = array_flip(self::MODULES);

        foreach ($tabStructure as $label => &$group) {
            if (!is_array($group) || empty($group['modules']) || !is_array($group['modules'])) {
                continue;
            }
            $group['modules'] = array_values(array_filter(
                $group['modules'],
                static function ($module) use ($schedulerModules): bool {
                    return !isset($schedulerModules[(string) $module]);
                }
            ));
        }
        unset($group);

        $tabStructure[self::GROUP_LABEL] = array(
            'label' => self::GROUP_LABEL,
            'modules' => self::MODULES,
        );

        $tabStructure = array_filter(
            $tabStructure,
            static function (array $group, string $label): bool {
                return $label === self::GROUP_LABEL || !empty($group['modules']);
            },
            ARRAY_FILTER_USE_BOTH
        );

        $file = 'custom/include/tabConfig.php';
        if (function_exists('create_custom_directory')) {
            $file = create_custom_directory('include/tabConfig.php');
        } else {
            $directory = dirname($file);
            if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
                throw new RuntimeException('Unable to create the SuiteCRM tab configuration directory.');
            }
        }

        $contents = "<?php\n\n\$GLOBALS['tabStructure'] = "
            . var_export($tabStructure, true)
            . ";\n";
        if (file_put_contents($file, $contents, LOCK_EX) === false) {
            throw new RuntimeException('Unable to write the CRMScheduler module menu filter.');
        }

        $GLOBALS['tabStructure'] = $tabStructure;
        if (function_exists('sugar_cache_clear')) {
            sugar_cache_clear('app_strings.en_us');
        }

        return 'CRMScheduler module menu filter installed with ' . count(self::MODULES)
            . ' modules; duplicate global tabs were removed.';
    }

    private static function loadTabStructure(): array
    {
        $file = 'custom/include/tabConfig.php';
        if (is_file($file)) {
            $previous = $GLOBALS['tabStructure'] ?? array();
            include $file;
            $loaded = $GLOBALS['tabStructure'] ?? array();
            $GLOBALS['tabStructure'] = $previous;

            return is_array($loaded) ? $loaded : array();
        }

        $loaded = $GLOBALS['tabStructure'] ?? array();
        return is_array($loaded) ? $loaded : array();
    }
}
