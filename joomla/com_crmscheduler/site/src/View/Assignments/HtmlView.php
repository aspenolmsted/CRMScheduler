<?php
/**
 * Copyright (C) 2026 Alliance.biz.
 * Licensed under the GNU General Public License version 2 or later.
 */

namespace Alliance\Component\Crmscheduler\Site\View\Assignments;

defined('_JEXEC') or die;

use Alliance\Component\Crmscheduler\Site\Helper\SuiteCrmClient;
use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\Database\DatabaseInterface;

class HtmlView extends BaseHtmlView
{
    public array $assignments = [];
    public array $openShifts = [];
    public bool $isGuest = true;
    public string $email = '';
    public string $requestedStatus = 'requested';
    public string $confirmedStatus = 'confirmed';
    public bool $showOpenShifts = true;

    public function display($tpl = null): void
    {
        $app = Factory::getApplication();
        $user = $app->getIdentity();
        $this->isGuest = !$user || $user->guest;

        if (!$this->isGuest) {
            $this->email = trim((string) $user->email);
            if (filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
                try {
                    $params = ComponentHelper::getParams('com_crmscheduler');
                    $showInactive = (bool) $params->get('show_inactive', 0);
                    $showPast = (bool) $params->get('show_past', 0);
                    $this->showOpenShifts = (bool) $params->get('show_open_shifts', 1);

                    $client = new SuiteCrmClient($params);
                    $this->requestedStatus = $client->getRequestedStatus();
                    $this->confirmedStatus = $client->getConfirmedStatus();
                    $bundle = $client->getAssignmentsBundle($this->email, $showInactive, $showPast, $this->showOpenShifts);
                    $this->assignments = $bundle['assignments'] ?? [];
                    $this->openShifts = $bundle['open_shifts'] ?? [];
                } catch (\Throwable $e) {
                    $app->enqueueMessage('Unable to load assignments: ' . $e->getMessage(), 'error');
                }

                // The slow SuiteCRM calls can outlast MySQL's wait_timeout and drop Joomla's DB connection
                try {
                    $db = Factory::getContainer()->get(DatabaseInterface::class);
                    $db->disconnect();
                    $db->connect();
                } catch (\Throwable $e) {
                }
            }
        }

        parent::display($tpl);
    }
}
