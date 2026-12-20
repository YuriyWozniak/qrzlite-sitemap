<?php

/**
 * @package     QrzLite Sitemap
 * @copyright   (C) 2026 Yuriy Wozniak
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

namespace QrzLite\Component\Sitemap\Administrator\Controller;

\defined('_JEXEC') or die;

use Joomla\CMS\Access\Exception\NotAllowed;
use Joomla\CMS\Application\CMSWebApplicationInterface;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Router\Route;
use QrzLite\Component\Sitemap\Administrator\Extension\SitemapComponent;

/**
 * The "Generate now" button of the dashboard.
 */
class SitemapController extends BaseController
{
    /**
     * What is left out goes into the session, which is read and written on every request of the administrator
     * until the user logs out: keep a large site's list short there. The console command lists all of it.
     */
    public const LISTED_EXCLUSIONS = 500;

    public function generate(): void
    {
        $this->checkToken();

        if (!$this->app->getIdentity()->authorise('core.manage', SitemapComponent::NAME)) {
            throw new NotAllowed(Text::_('JERROR_ALERTNOAUTHOR'), 403);
        }

        try {
            $result = SitemapComponent::sitemapFactory($this->app)->createGenerator()->generate();

            if ($this->app instanceof CMSWebApplicationInterface) {
                $this->app->setUserState(SitemapComponent::NAME . '.exclusions', \array_slice($result->exclusions, 0, self::LISTED_EXCLUSIONS));
                $this->app->setUserState(SitemapComponent::NAME . '.exclusions_total', \count($result->exclusions));
            }

            $this->setMessage(Text::sprintf('COM_QRZLITESITEMAP_GENERATED', $result->count(), \count($result->exclusions)));
        } catch (\Throwable $e) {
            $this->setMessage(Text::sprintf('COM_QRZLITESITEMAP_GENERATION_FAILED', $e->getMessage()), 'error');
        }

        $this->setRedirect(Route::_('index.php?option=' . SitemapComponent::NAME . '&view=dashboard', false));
    }
}
