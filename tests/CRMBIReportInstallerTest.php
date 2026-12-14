<?php

define('sugarEntry', true);

$beanList = array();

require __DIR__ . '/../manifest.php';
require __DIR__ . '/../modules/crmsched_ResourceAllocations/CRMSchedulerReportInstaller.php';

function checkCrmBi($condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

checkCrmBi(
    !CRMSchedulerReportInstaller::isCrmBiInstalled(),
    'CRMBI must not be reported as installed in a clean module map'
);
checkCrmBi(
    CRMSchedulerReportInstaller::install()['installed'] === 0,
    'Scheduler reports must not be installed when CRMBI is unavailable'
);

$beanList['CRMBI'] = 'CRMBI';
checkCrmBi(
    CRMSchedulerReportInstaller::isCrmBiInstalled(),
    'An installed CRMBI module must be detected'
);

$reportFiles = CRMSchedulerReportInstaller::reportFiles();
checkCrmBi(count($reportFiles) === 3, 'Expected three packaged CRMScheduler LGX reports');

$reportIds = array();
foreach ($reportFiles as $reportFile) {
    $document = new DOMDocument();
    checkCrmBi(
        $document->load($reportFile, LIBXML_NONET),
        basename($reportFile) . ' must be valid XML'
    );
    checkCrmBi(
        $document->documentElement->tagName === 'Report',
        basename($reportFile) . ' must have a Logi Report root'
    );
    $reportIds[] = $document->documentElement->getAttribute('ID');
    checkCrmBi(
        strpos($document->saveXML(), 'ConnectionID="SuiteCRM"') !== false,
        basename($reportFile) . ' must use the SuiteCRM CRMBI connection'
    );

    $xpath = new DOMXPath($document);
    foreach ($xpath->query('//DataLayer[@Type="SQL"]') as $dataLayer) {
        $sql = $dataLayer->getAttribute('Source');
        preg_match_all('/:([A-Za-z_][A-Za-z0-9_]*)/', $sql, $placeholderMatches);
        $counts = array_count_values($placeholderMatches[1] ?? array());
        foreach ($counts as $placeholder => $count) {
            checkCrmBi(
                $count === 1,
                basename($reportFile) . ' reuses placeholder :' . $placeholder
                    . '; native PDO prepared statements require single-use placeholders'
            );
        }
    }
}

checkCrmBi(
    in_array('CRMSchedulerScheduleBlocks', $reportIds, true)
        && in_array('CRMSchedulerResourceAllocations', $reportIds, true)
        && in_array('CRMSchedulerVolunteerHours', $reportIds, true),
    'Schedule blocks, resource allocations, and volunteer hours reports must be packaged'
);
checkCrmBi(
    in_array('<basepath>/scripts/post_install.php', $installdefs['post_execute'], true),
    'The CRMBI report copier must run after CRMScheduler installation'
);
checkCrmBi(
    file_exists(__DIR__ . '/../scripts/post_install.php'),
    'The installer must package its optional post-install hook'
);

echo "CRMBI LGX report installer tests passed\n";
