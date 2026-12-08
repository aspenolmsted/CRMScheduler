<?php
/**
 * Copyright (C) 2026 Alliance.biz.
 * Licensed under the GNU General Public License version 2 or later.
 */

namespace Alliance\Component\Crmscheduler\Site\Helper;

defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Http\HttpFactory;
use Joomla\Registry\Registry;

class SuiteCrmClient
{
    private Registry $params;

    public function __construct(?Registry $params = null)
    {
        $this->params = $params ?: ComponentHelper::getParams('com_crmscheduler');
    }

    private function getBaseUrl(): string
    {
        $url = trim((string) $this->params->get('suitecrm_url', ''));
        $url = preg_replace('#/(index\.php|service/v4_1/rest\.php).*$#', '', $url);

        return rtrim((string) $url, '/');
    }

    private function request(array $extra): array
    {
        $base = $this->getBaseUrl();
        if ($base === '') {
            throw new \RuntimeException('SuiteCRM URL is not configured.');
        }

        $response = HttpFactory::getHttp()->post($base . '/index.php?entryPoint=crmsched_myassignments', array_merge([
            'user_name' => (string) $this->params->get('suitecrm_user', ''),
            'password'  => md5((string) $this->params->get('suitecrm_password', '')),
        ], $extra), [], 30);

        $data = json_decode((string) $response->body, true);
        if (!is_array($data)) {
            throw new \RuntimeException('Invalid response from SuiteCRM (HTTP ' . $response->code . ').');
        }
        if (isset($data['error'])) {
            throw new \RuntimeException('SuiteCRM: ' . $data['error']);
        }

        return $data;
    }

    public function getRequestedStatus(): string
    {
        return trim((string) $this->params->get('status_requested', 'requested')) ?: 'requested';
    }

    public function getConfirmedStatus(): string
    {
        return trim((string) $this->params->get('status_confirmed', 'confirmed')) ?: 'confirmed';
    }

    /**
     * Allocations attached to a contact or its resource, or owned by a user, with this email.
     * Uses the crmsched_myassignments entry point so everything is fetched in one request.
     */
    public function getMyAllocations(string $email, bool $showInactive = false): array
    {
        return $this->request([
            'email'         => $email,
            'show_inactive' => $showInactive ? 1 : 0,
        ])['assignments'] ?? [];
    }

    public function confirm(string $email, string $id): void
    {
        $this->request([
            'email'            => $email,
            'action'           => 'confirm',
            'id'               => $id,
            'requested_status' => $this->getRequestedStatus(),
            'confirmed_status' => $this->getConfirmedStatus(),
        ]);
    }

    public function saveNote(string $email, string $id, string $note): void
    {
        $this->request(['email' => $email, 'action' => 'note', 'id' => $id, 'note' => $note]);
    }
}