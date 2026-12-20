<?php

/**
 * @package     QrzLite Sitemap
 * @copyright   (C) 2026 Yuriy Wozniak
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

namespace QrzLite\Component\Sitemap\Administrator\Joomla;

\defined('_JEXEC') or die;

use Joomla\CMS\Application\CMSApplicationInterface;
use Joomla\CMS\Cache\CacheControllerFactoryInterface;
use Joomla\CMS\Cache\Exception\CacheExceptionInterface;
use QrzLite\Component\Sitemap\Administrator\Extension\SitemapComponent;

/**
 * The cached HTML sitemap page. With caching on in the Global Configuration, Joomla keeps the page it shows
 * guests until the cache time runs out, so new links would show up only then. The site, the administrator and
 * the console share the cache folder.
 */
final class PageCache
{
    public function __construct(
        private readonly CacheControllerFactoryInterface $factory,
        private readonly CMSApplicationInterface $app
    ) {
    }

    /**
     * Drop the cached copies of the page, as Joomla does for an article that is saved.
     */
    public function clean(): void
    {
        try {
            $this->factory->createCacheController('callback', [
                'defaultgroup' => SitemapComponent::NAME,
                'cachebase'    => $this->app->get('cache_path', JPATH_CACHE),
            ])->clean();
        } catch (CacheExceptionInterface) {
            // The sitemap is written: a cache that can't be reached only keeps the old page until it expires.
        }
    }
}
