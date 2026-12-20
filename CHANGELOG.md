# Changelog

## 1.0.2 - 2026-12

- A noindex article or category stays out of the sitemap when articles or categories are not listed: a menu item
  that opens it no longer brings its URL back.
- With caching on in the Global Configuration, the HTML sitemap page shows the new links right after a generation
  instead of when its cache runs out.
- The dashboard keeps at most 500 left-out items in the session, which is read and written on every administrator
  request; it shows how many there are in all and points to the console command for the full list.
- A file name saved as `sitemap.xml` means `sitemap`, and one that no sitemap file can have no longer breaks the
  dashboard. A *URLs per File* saved empty or 0 means 50,000 instead of a file per URL.

## 1.0.1 - 2026-11

- Links to the HTML sitemap menu item no longer end in `?view=html`: the site router has the component's own name,
  so Joomla's menu rules match its menu items. The XML sitemap lists the page under that address, also when the URL
  filter leaves out `?view=`.

## 1.0.0 - 2026-11

First version.

- XML sitemap of menu items, article categories and articles, valid against the official schema, split above
  50,000 URLs.
- HTML sitemap page (menu item type), optional XSL browser view in English and Ukrainian.
- Generation from the administrator, the Joomla console (`qrzlite-sitemap:generate`) and the Joomla Scheduler.
- Correct addresses from the console and the scheduler, language prefixes on multilingual sites.
- Atomic file writing, with an in-place fallback for read-only site roots.
- Articles are read and routed 1,000 at a time: a site with 100,000 articles needs about 100–120 MB beyond
  Joomla's own.
- Options saved empty stay empty: *None* for `changefreq` and `priority` leaves them out, an emptied URL filter
  filters nothing. A `--options` file can turn options off with `""`.
- Unit tests for the whole component against Joomla 5.4 and 6.2; PHP, HTML and CSS linters.
- Performance tests and a benchmark of CPU time and memory, also on a real Joomla site with 100,000 articles.
