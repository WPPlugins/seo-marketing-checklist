=== Seo Marketing Checklist ===
Contributors: lightimagemedia
Tags: search engine optimization, ai seo, seo
Requires at least: 5.4
Tested up to: 7.2
Stable tag: 2.7
Requires PHP: 7.4
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Seo Marketing Checklist includes AI SEO toolkit with editable discovery documents and a sitemap generator. 

== Description ==
Seo Marketing Checklist is a simple checklist you can use to easily advertise and promote your website. Quick access to the best seo tools so you can quickly promote your website, plus a built-in AI SEO Toolkit that actually configures your site for search engines and AI assistants — with every feature disabled by default until you turn it on.

The plugin now does much more than hand you a list of links: the first tab is a complete AI SEO Toolkit that actually configures your site for search engines and AI assistants, and the second tab is an interactive marketing checklist that tracks your promotion progress as you tick items off. Everything is built for beginners — every single setting includes a plain-English explanation of what it does and why it helps your site.

**The toolkit changes nothing on your site until you enable each feature yourself.** Every option is disabled by default, so it is completely safe to install alongside another SEO plugin (Yoast, Rank Math, All in One SEO, etc.) without duplicate tags or conflicting robots rules.

= AI SEO Toolkit tab (feature by feature) =

* **Live sitemap detection** — the toolkit automatically checks the standard sitemap locations on your site (`/wp-sitemap.xml`, `/sitemap_index.xml`, `/sitemap.xml`, `/seo-sitemap.xml`) and shows a live status for each one. If your site already has a working sitemap, the toolkit tells you and stays out of the way. If it doesn't, you get a one-click "Generate sitemap" button that creates one for you — no manual file editing required.
* **Broken sitemap alert** — if a sitemap that previously responded starts returning an error (common after plugin changes or server moves), the checklist marks it red and warns you. Search engines can't read a broken sitemap, so this alert protects your indexing.
* **robots.txt management** — a full robots.txt generator with three modes: leave your existing robots.txt alone, generate one managed by this plugin, or add your own custom rules. You can allow or block known AI crawlers individually (including GPTBot, ClaudeBot, Google-Extended, CCBot, PerplexityBot and more), which decides whether AI assistants are allowed to learn from and recommend your content. Each crawler has a description so you know exactly what you're allowing or blocking.
* **Canonical URLs** — outputs a `rel="canonical"` tag on your pages so search engines know which version of a URL is the original. This prevents duplicate-content penalties when the same page is reachable through multiple URLs (with query strings, category paths, etc.).
* **Default meta descriptions** — if a page has no meta description, the toolkit falls back to the page excerpt or tagline so search results never show a blank snippet. A good meta description is your free ad copy in Google results.
* **Search engine indexing controls** — a single switch that controls whether search engines are told to index or noindex your site via the robots meta tag. Useful while a site is being built or redesigned, and to confirm the site is indexable once you launch.
* **Site verification tags** — paste-in fields for Google Search Console, Bing Webmaster Tools and Pinterest verification. Verifying your site unlocks indexing controls, search analytics, and rich results in each of those platforms.
* **Favicon check** — the toolkit checks whether your site serves a favicon and warns you if not. A missing favicon looks unprofessional in browser tabs, bookmarks and Google mobile search results.
* **RSS feed check** — verifies your RSS feed is reachable. RSS lets subscribers and feed readers follow your site automatically, and helps search engines discover new content quickly.
* **Open Graph and X / Twitter tags** — editable tags that control how your pages look when shared on Facebook, LinkedIn, X/Twitter and other social networks: title, description, image, type and `og:locale` for the content language. Off until enabled, so they will never duplicate tags from another SEO plugin.
* **AI discovery documents** — editable, per-document generators for the new generation of AI discovery files: `llms.txt`, `llms-full.txt`, `AGENTS.md`, `CHANGELOG.md` and `ai-discovery.json`. These files describe your site to AI assistants (ChatGPT, Claude, Perplexity and others) the way a sitemap describes it to Google. Each document lives in a textarea right inside its checklist row — edit the contents directly and click Save. Pre-filled starter templates are included, and each document gets its own public URL once enabled.

= Marketing checklist tab =

* An interactive, tickable card-based checklist covering keyword monitoring, backlinks, business listings, press release distribution, social bookmarking and site health.
* Each item includes a description explaining what the task is and why it matters, plus direct links to the recommended free tools (Google Search Console, Google Analytics, PageSpeed Insights, Bing Webmaster Tools, W3C Validator, Rich Results Test, and more).
* Your ticks are saved in your own browser (localStorage), with a progress counter at the top — so you can work through the promotion tasks over days or weeks and always see how far you've come.

= Accessibility tab =

* A teaching checklist covering the essentials of web accessibility: images and alt text, colour and contrast, keyboard and focus, forms and links, page structure, and media, plus a resources list pointing to WebAIM, W3C WAI, The A11Y Project and MDN. Accessibility makes your site usable by everyone and is also good for SEO. 

For plugin support please visit the WordPress.org plugin support page at [https://wordpress.org/support/plugin/seo-marketing-checklist](https://wordpress.org/support/plugin/seo-marketing-checklist "https://wordpress.org/support/plugin/seo-marketing-checklist") 

For more information about the plugin please visit [https://wireaccess.net](https://wireaccess.net "https://wireaccess.net")


== Installation ==

**Option 1.** Upload, install and then activate the plugin through the wordpress dashboard. 

**Option 2.** Extract and upload the zip files contents directly to the directory /wp-content/plugins/seo-marketing-checklist and then go to the installed plugins page in your WordPress dashboard and activate the plugin.


== Screenshots ==

1. Main screen 

== Frequently Asked Questions ==

= What minimum version of WordPress is required? =

This plugin requires minimum version 5.4 or later of WordPress.

= What are the licensing terms? =

This plugin is available for free under the GNU General Public License, Version 2.

= What is the latest tested version of WordPress this is compatible with? =

This plugin has been tested up to version 7.1 of WordPress.

= Does this plugin have any issues with any other plugins or themes? =

This plugin is safe and fully tested with all current version of WordPress. Works fine with all other plugins, works perfectly with yoast wordpress seo plugin, contact form 7, akismet, also jetpack, and also works perfectly with any theme, no compatibility issues with any plugins or any other themes. This plugin is tested and safe for your wp site or blog and fully responsive and tested in all browsers.

== Changelog ==

= 2.7 =
* Added an AI SEO Toolkit tab (the first tab) with a live setup checklist: sitemap detection and one-click generation with a broken-sitemap alert, robots.txt management including allow/block AI crawlers and custom rules, canonical URLs, default meta descriptions with excerpt/tagline fallback, search engine indexing controls, site verification tags for Google/Bing/Pinterest, favicon and RSS feed checks, and editable AI discovery documents (llms.txt, llms-full.txt, AGENTS.md, CHANGELOG.md, ai-discovery.json).
* Added editable Open Graph and X / Twitter tags including og:locale.
* Every checklist item includes an explanation of what it does and why it helps.
* **Everything is disabled by default** — the toolkit changes nothing on your site until you enable each feature yourself, making it safe to run alongside another SEO plugin without duplicate tags or conflicting robots rules.
* Redesigned the marketing checklist tab as an interactive card with tickable items, progress counter, and per-item descriptions; added site health tools (Google Analytics, PageSpeed Insights, W3C Validator, Rich Results Test) and fixed outdated links.
* Fixed a CSS conflict where global table styles leaked into other tabs, and a wrong text domain on the About tab.

= 2.3 =
* Minor updates to plugin, no major changes to plugin code.

= Release SEO Marketing CHecklist Version 2.0 =

* Initial release.

== Upgrade Notice ==

= None =
