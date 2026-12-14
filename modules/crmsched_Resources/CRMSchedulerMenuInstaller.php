<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

class CRMSchedulerMenuInstaller
{
    public const GROUP_LABEL = 'LBL_GROUPTAB_CRMSCHEDULER';
    public const GROUP_TITLE = 'CRMScheduler';
    public const MODULES = array(
        'crmsched_Resources',
        'crmsched_ScheduleBlocks',
        'crmsched_ResourceAllocations',
        'crmsched_ScheduleTemplates',
    );

    public static function install(): string
    {
        $tabStructure = self::applyGroupToStructure(self::loadTabStructure());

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
            . ";\n\$tabStructure = \$GLOBALS['tabStructure'];\n";
        if (file_put_contents($file, $contents, LOCK_EX) === false) {
            throw new RuntimeException('Unable to write the CRMScheduler module menu filter.');
        }

        $GLOBALS['tabStructure'] = $tabStructure;
        self::ensureAppString();

        if (function_exists('sugar_cache_clear')) {
            sugar_cache_clear('app_strings.en_us');
            $lang = trim((string) ($GLOBALS['current_language'] ?? ''));
            if ($lang !== '' && $lang !== 'en_us') {
                sugar_cache_clear('app_strings.' . $lang);
            }
        }

        return 'CRMScheduler module menu filter installed with ' . count(self::MODULES)
            . ' modules; duplicate global tabs were removed.';
    }

    /**
     * Runtime guard for the `after_entry_point` hook so the CRMScheduler module menu filter
     * stays available even if another installer, repair, or ConfigureGroupTabs overwrites
     * tabConfig.php or clears the active language cache.
     */
    public static function ensureRuntimeMenuFilter($event = null, $arguments = null): void
    {
        if (PHP_SAPI !== 'cli' && !empty($_REQUEST['entryPoint'])) {
            return;
        }

        self::ensureAppString();

        if (!empty($GLOBALS['tabStructure'][self::GROUP_LABEL]['modules'])) {
            return;
        }

        $fromCustom = is_file('custom/include/tabConfig.php')
            ? self::readStructureFile('custom/include/tabConfig.php')
            : array();

        if (!empty($fromCustom[self::GROUP_LABEL]['modules'])) {
            if (empty($GLOBALS['tabStructure']) || !is_array($GLOBALS['tabStructure'])) {
                $GLOBALS['tabStructure'] = $fromCustom;
            } else {
                $GLOBALS['tabStructure'] = self::applyGroupToStructure(
                    $GLOBALS['tabStructure'],
                    $fromCustom[self::GROUP_LABEL]
                );
            }
            return;
        }

        try {
            self::install();
        } catch (Throwable $e) {
            $base = !empty($GLOBALS['tabStructure']) && is_array($GLOBALS['tabStructure'])
                ? $GLOBALS['tabStructure']
                : self::loadTabStructure();
            $GLOBALS['tabStructure'] = self::applyGroupToStructure($base);
        }
    }

    private static function ensureAppString(): void
    {
        if (!isset($GLOBALS['app_strings']) || !is_array($GLOBALS['app_strings'])) {
            $GLOBALS['app_strings'] = array();
        }
        if (empty($GLOBALS['app_strings'][self::GROUP_LABEL])) {
            $GLOBALS['app_strings'][self::GROUP_LABEL] = self::GROUP_TITLE;
        }
    }

    private static function applyGroupToStructure(array $tabStructure, ?array $groupDef = null): array
    {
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

        $tabStructure[self::GROUP_LABEL] = $groupDef ?? array(
            'label' => self::GROUP_LABEL,
            'modules' => self::MODULES,
        );

        return array_filter(
            $tabStructure,
            static function (array $group, string $label): bool {
                return $label === self::GROUP_LABEL || !empty($group['modules']);
            },
            ARRAY_FILTER_USE_BOTH
        );
    }

    private static function loadTabStructure(): array
    {
        foreach (array('custom/include/tabConfig.php', 'include/tabConfig.php') as $file) {
            if (!is_file($file)) {
                continue;
            }
            $loaded = self::readStructureFile($file);
            if (!empty($loaded)) {
                return $loaded;
            }
        }

        $loaded = $GLOBALS['tabStructure'] ?? array();
        return is_array($loaded) ? $loaded : array();
    }

    private static function readStructureFile(string $file): array
    {
        $hadGlobal = array_key_exists('tabStructure', $GLOBALS);
        $previous = $GLOBALS['tabStructure'] ?? null;
        unset($GLOBALS['tabStructure']);
        $tabStructure = null;

        include $file;

        $loaded = array();
        if (is_array($tabStructure) && !empty($tabStructure)) {
            $loaded = $tabStructure;
        } elseif (isset($GLOBALS['tabStructure']) && is_array($GLOBALS['tabStructure'])) {
            $loaded = $GLOBALS['tabStructure'];
        }

        if ($hadGlobal) {
            $GLOBALS['tabStructure'] = $previous;
        } else {
            unset($GLOBALS['tabStructure']);
        }

        return $loaded;
    }
}
