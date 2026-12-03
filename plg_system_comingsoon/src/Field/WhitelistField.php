<?php
/**
 * @package     Joomla.Plugin
 * @subpackage  System.comingsoon
 *
 * @copyright   (C) 2026 Brian Teeman
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

declare(strict_types=1);

namespace Joomla\\Plugin\\System\\Comingsoon\\Field;

\defined('_JEXEC') or die;

use Joomla\\CMS\\Factory;
use Joomla\\CMS\\Form\\Field\\TextareaField;
use Joomla\\CMS\\HTML\\HTMLHelper;
use Joomla\\CMS\\Language\\Text;

/**
 * Whitelist textarea with a button to add the current remote address.
 */
final class WhitelistField extends TextareaField
{
    protected $type = 'Whitelist';

    /**
     * Add a button that inserts the current visitor's IP address.
     */
    protected function getInput(): string
    {
        $remoteAddress = (string) Factory::getApplication()->getInput()->server->get('REMOTE_ADDR', '');
        $button = '';

        if ($remoteAddress !== '') {
            $button = '<button type="button" class="btn btn-secondary" data-whitelist-target="'
                . htmlspecialchars($this->id, ENT_QUOTES, 'UTF-8')
                . '" data-whitelist-address="'
                . htmlspecialchars($remoteAddress, ENT_QUOTES, 'UTF-8')
                . '">'
                . Text::_('PLG_SYSTEM_COMINGSOON_CFG_WHITELIST_ADD_CURRENT')
                . '</button>';

            $button .= HTMLHelper::_(
                'script',
                'media/plg_comingsoon/js/whitelist.js',
                ['version' => 'auto'],
                ['defer' => true]
            );
        }

        return parent::getInput() . $button;
    }
}
