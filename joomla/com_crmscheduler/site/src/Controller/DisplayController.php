<?php
/**
 * Copyright (C) 2026 Alliance.biz.
 * Licensed under the GNU General Public License version 2 or later.
 */

namespace Alliance\Component\Crmscheduler\Site\Controller;

defined('_JEXEC') or die;

use Alliance\Component\Crmscheduler\Site\Helper\SuiteCrmClient;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Session\Session;

class DisplayController extends BaseController
{
    protected $default_view = 'assignments';

    public function confirm(): void
    {
        $this->act('confirm');
    }

    public function decline(): void
    {
        $this->act('decline');
    }

    public function claim(): void
    {
        $this->act('claim');
    }

    public function note(): void
    {
        $this->act('note');
    }

    private function act(string $what): void
    {
        Session::checkToken() or jexit(Text::_('JINVALID_TOKEN'));

        $app = Factory::getApplication();
        $user = $app->getIdentity();
        $id = preg_replace('/[^a-zA-Z0-9\-]/', '', $this->input->post->getString('id', ''));

        if ($user->guest || !$id) {
            $app->enqueueMessage(Text::_('COM_CRMSCHEDULER_LOGIN_REQUIRED'), 'error');
        } else {
            try {
                $client = new SuiteCrmClient();
                if ($what === 'confirm') {
                    $client->confirm($user->email, $id);
                    $app->enqueueMessage(Text::_('COM_CRMSCHEDULER_CONFIRMED_MSG'), 'success');
                } elseif ($what === 'decline') {
                    $client->decline($user->email, $id);
                    $app->enqueueMessage(Text::_('COM_CRMSCHEDULER_DECLINED_MSG'), 'success');
                } elseif ($what === 'claim') {
                    $client->claim($user->email, $id);
                    $app->enqueueMessage(Text::_('COM_CRMSCHEDULER_CLAIMED_MSG'), 'success');
                } else {
                    $client->saveNote($user->email, $id, $this->input->post->getString('note', ''));
                    $app->enqueueMessage(Text::_('COM_CRMSCHEDULER_NOTE_SAVED'), 'success');
                }
            } catch (\Throwable $e) {
                $app->enqueueMessage($e->getMessage(), 'error');
            }
        }

        $this->setRedirect(Route::_('index.php?option=com_crmscheduler&view=assignments', false));
    }
}
