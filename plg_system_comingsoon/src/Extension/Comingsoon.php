<?php
/**
 * @package     Joomla.Plugin
 * @subpackage  System.comingsoon
 *
 * @copyright   (C) 2026 Brian Teeman
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

declare(strict_types=1);

namespace Joomla\Plugin\System\Comingsoon\Extension;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\CMS\Uri\Uri;
use Joomla\Event\SubscriberInterface;

\defined('_JEXEC') or die;

/**
 * Coming Soon system plugin.
 */
final class Comingsoon extends CMSPlugin implements SubscriberInterface
{
    /**
     * Load the plugin language files automatically.
     *
     * @var boolean
     */
    protected $autoloadLanguage = true;

    /**
     * Subscribe to the application initialisation event.
     */
    public static function getSubscribedEvents(): array
    {
        return [
            'onAfterInitialise' => 'onAfterInitialise',
        ];
    }

    /**
     * Display the Coming Soon page when the site is not accessible to the visitor.
     */
    public function onAfterInitialise(): void
    {
        $app = $this->getApplication();

        if (!$app->isClient('site')) {
            return;
        }

        $secret = trim((string) $this->params->get('secret', ''));
        $whitelist = preg_split(
            '/\s*\n\s*/',
            trim((string) $this->params->get('whitelist', '')),
            -1,
            PREG_SPLIT_NO_EMPTY
        );

        // A visitor who has already supplied the secret may continue to access the site.
        $storedSecret = (string) $app->getUserState('plg_system_comingsoon.secret', '');

        if ($secret !== '' && hash_equals($secret, $storedSecret)) {
            return;
        }

        // The secret query parameter grants access for the current session.
        if ($secret !== '' && $app->getInput()->getString($secret, '') === '1') {
            $app->setUserState('plg_system_comingsoon.secret', $secret);

            return;
        }

        // Whitelisted IP addresses may access the normal site.
        $remoteAddress = (string) $app->getInput()->server->get('REMOTE_ADDR', '');

        if ($remoteAddress !== '' && in_array($remoteAddress, $whitelist, true)) {
            return;
        }

        $this->renderComingsoonPage();
        $app->close();
    }

    /**
     * Render the standalone Coming Soon page.
     */
    private function renderComingsoonPage(): void
    {
        $app = $this->getApplication();

        $bgimage = basename((string) $this->params->get('bgimage', 'comingsoon.jpg'));
        $bgimageUrl = Uri::root() . 'media/plg_comingsoon/images/' . rawurlencode($bgimage);
        $caption = (string) $this->params->get('caption', '');
        $countdown = (int) $this->params->get('countdown', 1);
        $countdown_date = (string) $this->params->get('countdown_date', '');
        $fonts = (string) $this->params->get('fonts', 'Roboto+Slab|Roboto');
        $font = explode('|', $fonts);
        $fontcss = array_map(static fn ($value) => str_replace('+', ' ', $value), $font);
        $text = (string) $this->params->get(
            'text',
            '<p>' . Text::_('PLG_SYSTEM_COMINGSOON_COMING_SOON') . '</p>'
        );

        $metaDesc = (string) $this->params->get('meta_desc', $app->get('MetaDesc'));
        $title = (string) $this->params->get('title', $app->get('sitename'));
        $robots = (string) $this->params->get('robots', 'noindex, nofollow');

        $facebook = (string) $this->params->get('facebook', '');
        $instagram = (string) $this->params->get('instagram', '');
        // Keep the previous setting as a fallback so existing installations retain their X link after updating.
        $x = (string) $this->params->get('x', $this->params->get('twitter', ''));
        $youtube = (string) $this->params->get('youtube', '');
        $github = (string) $this->params->get('github', '');

        $facebook_url = 'https://facebook.com/' . rawurlencode($facebook);
        $instagram_url = 'https://instagram.com/' . rawurlencode($instagram);
        $x_url = 'https://x.com/' . rawurlencode(ltrim($x, '@'));
        $youtube_url = 'https://youtube.com/' . rawurlencode($youtube);
        $github_url = 'https://github.com/' . ltrim($github, '/');

        $path = PluginHelper::getLayoutPath('system', 'comingsoon', 'default');
        include $path;
    }
}
