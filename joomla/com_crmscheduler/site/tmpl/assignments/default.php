<?php
/**
 * Copyright (C) 2026 Alliance.biz.
 * Licensed under the GNU General Public License version 2 or later.
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$tz = Factory::getApplication()->getIdentity()->getTimezone();
$fmt = function ($utc) use ($tz) {
    if (!$utc || $utc === '0000-00-00 00:00:00') {
        return '';
    }
    try {
        $d = new DateTime($utc, new DateTimeZone('UTC'));
        $d->setTimezone($tz);

        return $d->format('M j, Y g:i A');
    } catch (Exception $ex) {
        return $utc;
    }
};
?>
<div class="crmscheduler-assignments">
    <h2><?php echo Text::_('COM_CRMSCHEDULER_MY_ASSIGNMENTS'); ?></h2>

    <?php if ($this->isGuest) : ?>
        <div class="alert alert-info">
            <?php echo Text::_('COM_CRMSCHEDULER_LOGIN_REQUIRED'); ?>
            <a href="<?php echo Route::_('index.php?option=com_users&view=login'); ?>"><?php echo Text::_('COM_CRMSCHEDULER_LOGIN'); ?></a>
        </div>
    <?php elseif (empty($this->assignments)) : ?>
        <div class="alert alert-info"><?php echo Text::sprintf('COM_CRMSCHEDULER_NONE_FOUND', $e($this->email)); ?></div>
    <?php else : ?>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th><?php echo Text::_('COM_CRMSCHEDULER_EVENT'); ?></th>
                        <th><?php echo Text::_('COM_CRMSCHEDULER_BLOCK'); ?></th>
                        <th><?php echo Text::_('COM_CRMSCHEDULER_RESOURCE'); ?></th>
                        <th><?php echo Text::_('COM_CRMSCHEDULER_ROLE'); ?></th>
                        <th><?php echo Text::_('COM_CRMSCHEDULER_START'); ?></th>
                        <th><?php echo Text::_('COM_CRMSCHEDULER_END'); ?></th>
                        <th><?php echo Text::_('COM_CRMSCHEDULER_QTY'); ?></th>
                        <th><?php echo Text::_('COM_CRMSCHEDULER_STATUS'); ?></th>
                        <th><?php echo Text::_('COM_CRMSCHEDULER_ASSIGNED_AS'); ?></th>
                        <th><?php echo Text::_('COM_CRMSCHEDULER_NOTES'); ?></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($this->assignments as $a) : ?>
                    <tr>
                        <td><?php echo $e($a['event']['name'] ?? ''); ?></td>
                        <td><?php echo $e($a['block']['name'] ?? ''); ?></td>
                        <td><?php echo $e($a['resource']['name'] ?? ''); ?></td>
                        <td><?php echo $e($a['shift_role'] ?? ''); ?></td>
                        <td><?php echo $e($fmt($a['allocated_start'] ?: ($a['block']['start_datetime'] ?? ''))); ?></td>
                        <td><?php echo $e($fmt($a['allocated_end'] ?: ($a['block']['end_datetime'] ?? ''))); ?></td>
                        <td><?php echo $e($a['quantity_allocated'] ?? ''); ?></td>
                        <td><span class="badge bg-secondary"><?php echo $e(ucfirst((string) ($a['allocation_status'] ?? ''))); ?></span></td>
                        <td><?php echo $e(implode(', ', array_map(fn($v) => Text::_('COM_CRMSCHEDULER_VIA_' . strtoupper($v)), $a['via']))); ?></td>
                        <td>
                            <form action="<?php echo Route::_('index.php?option=com_crmscheduler&task=note'); ?>" method="post" class="d-flex gap-1">
                                <input type="hidden" name="id" value="<?php echo $e($a['id']); ?>">
                                <textarea name="note" rows="2" class="form-control" placeholder="<?php echo $e(Text::_('COM_CRMSCHEDULER_NOTE_PLACEHOLDER')); ?>"><?php echo $e($a['volunteer_notes'] ?? ''); ?></textarea>
                                <button type="submit" class="btn btn-sm btn-outline-secondary"><?php echo Text::_('COM_CRMSCHEDULER_SAVE_NOTE'); ?></button>
                                <?php echo HTMLHelper::_('form.token'); ?>
                            </form>
                        </td>
                        <td>
                            <?php if (strcasecmp((string) ($a['allocation_status'] ?? ''), $this->requestedStatus) === 0) : ?>
                                <form action="<?php echo Route::_('index.php?option=com_crmscheduler&task=confirm'); ?>" method="post">
                                    <input type="hidden" name="id" value="<?php echo $e($a['id']); ?>">
                                    <button type="submit" class="btn btn-sm btn-success"><?php echo Text::_('COM_CRMSCHEDULER_CONFIRM'); ?></button>
                                    <?php echo HTMLHelper::_('form.token'); ?>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
