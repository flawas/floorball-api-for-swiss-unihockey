# Swiss Floorball API for WordPress

[![Quality gate status](https://sonarcloud.io/api/project_badges/measure?project=flawas_swiss-floorball-api&metric=alert_status)](https://sonarcloud.io/summary/new_code?id=flawas_swiss-floorball-api)
[![Security rating](https://sonarcloud.io/api/project_badges/measure?project=flawas_swiss-floorball-api&metric=security_rating)](https://sonarcloud.io/summary/new_code?id=flawas_swiss-floorball-api)
[![Maintainability rating](https://sonarcloud.io/api/project_badges/measure?project=flawas_swiss-floorball-api&metric=sqale_rating)](https://sonarcloud.io/summary/new_code?id=flawas_swiss-floorball-api)
[![Reliability rating](https://sonarcloud.io/api/project_badges/measure?project=flawas_swiss-floorball-api&metric=reliability_rating)](https://sonarcloud.io/summary/new_code?id=flawas_swiss-floorball-api)
[![CI](https://github.com/flawas/floorball-api-for-swiss-unihockey/actions/workflows/ci.yml/badge.svg)](https://github.com/flawas/floorball-api-for-swiss-unihockey/actions/workflows/ci.yml)
[![Latest release](https://img.shields.io/github/v/release/flawas/floorball-api-for-swiss-unihockey)](https://github.com/flawas/floorball-api-for-swiss-unihockey/releases)
[![WordPress plugin version](https://img.shields.io/wordpress/plugin/v/swiss-floorball-api)](https://wordpress.org/plugins/swiss-floorball-api/)
[![WordPress downloads](https://img.shields.io/wordpress/plugin/dt/swiss-floorball-api)](https://wordpress.org/plugins/swiss-floorball-api/)
[![WordPress rating](https://img.shields.io/wordpress/plugin/stars/swiss-floorball-api)](https://wordpress.org/plugins/swiss-floorball-api/#reviews)
[![WordPress tested up to](https://img.shields.io/wordpress/plugin/tested/swiss-floorball-api)](https://wordpress.org/plugins/swiss-floorball-api/)
[![PHP version](https://img.shields.io/badge/PHP-7.4%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![License: GPL v2+](https://img.shields.io/badge/License-GPLv2%2B-blue.svg)](https://www.gnu.org/licenses/gpl-2.0.html)
[![Last commit](https://img.shields.io/github/last-commit/flawas/floorball-api-for-swiss-unihockey)](https://github.com/flawas/floorball-api-for-swiss-unihockey/commits/main)
[![Made with Claude Code](https://img.shields.io/badge/Made%20with-Claude%20Code-D97757?logo=anthropic&logoColor=white)](https://claude.com/claude-code)

![Banner](assets/banner-914x298.png)

**Contributors:** flaviowaser  
**Donate link:** https://www.paypal.me/flaviowaser  
**Tags:** floorball, api, swiss floorball, unihockey, sports  
**Requires at least:** 5.0  
**Tested up to:** 7.2  
**Requires PHP:** 8.2  
**Stable tag:** 2.2.1  
**License:** GPLv2 or later  
**License URI:** https://www.gnu.org/licenses/gpl-2.0.html  

Unofficial plugin: show Swiss floorball games, rankings, topscorers, rosters and player stats from the public Swiss Unihockey API via shortcodes.

**Independent project:** This plugin is developed and maintained by Flavio Waser as a personal open-source project. It is not affiliated with, endorsed by or sponsored by Swiss Unihockey (swissunihockey.ch). It only reads data from their public API.

## 🚀 Features

* **🔌 Plug & Play:** Configure your Club ID once and get instant access to your club's data.
* **📅 Calendars:** Display upcoming games for teams or entire clubs. Includes **ICS subscription links** so visitors can add games to their personal calendars.
* **🏆 Rankings:** Always up-to-date league tables for any group or league.
* **📊 Statistics:** Show topscorer lists and detailed game events.
* **👤 Player Profiles:** Showcase individual player stats and national team members.
* **📱 Responsive:** Built-in responsive tables that look great on mobile devices, with dark mode support.
* **⚡ Cached:** API responses are cached for one hour, so your pages stay fast and the API is not hammered.
* **🧭 ID finder:** Admin helper pages let you browse leagues, clubs, games and seasons and copy the IDs you need for shortcodes.

## 🛠 Installation

1. Download the plugin from the [releases page on GitHub](https://github.com/flawas/floorball-api-for-swiss-unihockey/releases) and upload the `swiss-floorball-api.zip` file to your WordPress plugins (or install it from the WordPress.org plugin directory).
2. Activate the plugin through the **Plugins** menu in WordPress.
3. Navigate to **Settings > Swiss Floorball API**.
4. Enter your **Club ID** (e.g., `427892`) and the **Current Season** (e.g., `2025`).
5. Click **Save Changes**.
6. Add the shortcodes to your pages or posts.

![Settings Page](docs/media/admin-settings.png)
*Configure your Club ID and Season in the settings. Choose the Partner API as API source to show the key and secret fields:*

![Settings with Partner API](docs/media/admin-settings-partner.png)

### API sources

The free API is a read-only whitelist. Shortcodes that need an endpoint it does not offer show a notice that points to the settings.

| Data | Free | Partner |
|------|:----:|:-------:|
| Games, rankings, teams, clubs, seasons, cups, game details | ✅ | ✅ |
| Leagues and groups (ID finder) | ❌ | ✅ |
| Topscorers, player profiles, national players, game events | ❌ | ✅ |
| Calendars / ICS links (generated by the plugin from the games) | ✅ | ✅ |

### Settings

| Setting | Description |
|---------|-------------|
| API source | Where the data comes from (`swfl_api_source`). **Free API** (default, `wc.swissunihockey.ch`) or **Partner API** (`office.swissunihockey.ch`, needs credentials). See *API sources* above for what each source provides. |
| Partner API key / secret | Credentials for the Partner API (`swfl_api_key`, `swfl_api_secret`). Only used when the source is *Partner API*; the plugin exchanges them for a short-lived auth token. |
| Swiss Floorball Club Number | Your club's ID (`swfl_club_number`), used by the club shortcodes. |
| Swiss Floorball Club Name | Filled in automatically from the API when you save a new Club ID (`swfl_club_name`). |
| Swiss Floorball Aktuelle Saison | Season as a year, e.g. `2025` (`swfl_actual_season`). Used when a shortcode has no `season` attribute. |
| Show icons | Show or hide all icons in the admin and in the shortcodes (on by default). |
| Theme | Controls whether the plugin uses light, dark, or auto (follows system preference) colors (`swfl_theme`). Option values are `auto` (default), `light`, or `dark`. |
| Seed colour | Optional brand colour as hex, e.g. `#0066cc` (`swfl_seed_color`). Primary and secondary colours are derived from it for light and dark mode with AA text contrast. Leave empty for the default colours. |
| Table style | `flat` (default: no border or shadow, thin row dividers, accent line under the header) or `classic` (the previous boxed look) (`swfl_table_style`). |
| Table colours | Optional hex colours picked with the WordPress colour picker: accent (header line), header text, row divider and row highlight (`swfl_table_{accent,header,divider,highlight}_color`). Accent and header text are adjusted to keep AA contrast in light and dark mode. Empty uses the defaults derived from the seed colour. |
| Striped table rows | Subtle zebra striping for table rows (`swfl_table_striped`, off by default). |
| API request timeout (seconds) | Seconds to wait for the API, 1-30 (default 3). |
| REST requests per minute and visitor | Rate limit of the public REST routes per visitor, 0-1000 (default 60, 0 = off) (`swfl_rest_rate_limit`). Visitors are told apart by IP address, IPv6 by their /64 prefix. |
| Upstream requests per minute | Site-wide limit for the uncached API requests that the public REST routes may cause per clock minute, 0-10000 (default 120, 0 = off) (`swfl_upstream_budget`). When it is used up, the routes serve an expired cached copy or answer `503` with `Retry-After`. Shortcode page views, the admin area, administrators and the cache warm-up are not limited. |
| Upstream requests per minute and visitor | Share of that limit one visitor (IP address, IPv6 /64 prefix) may use per minute, 0-10000 (default 20, 0 = off) (`swfl_upstream_visitor_budget`), so one or two addresses cannot use it up for everybody. Beyond it a visitor gets an expired cached copy or `429` with `Retry-After`. |
| Trusted proxies | Only behind a reverse proxy or CDN that does not pass the real visitor address on: one IP address or CIDR range per line (IPv4 from /8, IPv6 from /16) (`swfl_trusted_proxies`). For requests from these addresses the rate limit reads the visitor from `X-Forwarded-For`; otherwise the header is ignored. Restoring the real address in the web server (`mod_remoteip`, `real_ip_header`) is the better way. |

The settings page also lists the visitors the REST rate limit blocked during the last hour (kept for one hour, then removed). The admin interface is currently in German. Under **Cache Verwaltung** the button **Cache leeren** removes all cached API responses. Changing the Club Number clears the cache automatically.

## 📝 Shortcodes

Use these shortcodes in any Page or Post to display data. Attributes that are left out fall back to the values from the settings page where applicable.

### Club & Team Data

| Shortcode | Description | Attributes |
|-----------|-------------|------------|
| `[swfl-club-teams]` | List all teams in your club. | None |
| `[swfl-club-games]` | Club games, shown week by week with previous/next week buttons. | `season`, `limit`, `offset`, `show_upcoming`, `show_pagination` |
| `[swfl-team-games]` | Games of one team, paged around the next game. | `team_id`, `season`, `page_size` (default 4), `limit`, `offset`, `show_upcoming`, `show_pagination` |
| `[swfl-club-team-games]` | All teams of a club with a team selector and their games. | `season`, `page_size` (default 4) |
| `[swfl-next-game]` | The next upcoming game of the club, or of one team. | `team_id`, `season`, `limit` (default 1, max 10) |
| `[swfl-last-result]` | The most recent result of the club, or of one team. | `team_id`, `season`, `limit` (default 1, max 10) |
| `[swfl-teams]` | List teams. | None |
| `[swfl-clubs]` | List all clubs. | None |
| `[swfl-calendars]` | Show upcoming games + ICS link. | `team_id`, `club_id`, `season`, `league`, `game_class`, `group` |

**Example:**

```
[swfl-calendars team_id="427892"]
[swfl-club-team-games season="2025" page_size="6"]
```

![Club team games](docs/media/club-team-games-desktop.png)

The games, ranking and Mobiliar topscorer shortcodes mirror the official [Swiss Unihockey web components](https://github.com/swissunihockey/swissunihockey-webcomponents) (`uniho-*`). Attribute names with hyphens (`game-class`, `club-id`, `page-size`) work as well as the underscore forms. Week and page navigation need JavaScript; without it the initial view is still shown.

### League & Rankings

| Shortcode | Description | Attributes |
|-----------|-------------|------------|
| `[swfl-league-games]` | Games of a league and group, navigable round by round; playoff series are grouped. | `game_class`, `league`, `season`, `group` |
| `[swfl-rankings]` | Show the ranking table. | `season`, `league`, `game_class`, `group` (name, e.g. `Gruppe 1`) |
| `[swfl-mobiliar-topscorer]` | The Mobiliar topscorers as cards: of the whole league, or of one club when `club_id` is set. | `club_id`, `season` |
| `[swfl-topscorers]` | Show the topscorer list. | `season`, `league`, `game_class`, `group`, `limit`, `offset`, `show_pagination` |
| `[swfl-groups]` | List available groups. | `season`, `league`, `game_class` |
| `[swfl-cups]` | List available cups. | None |

**Example:**

```
[swfl-rankings season="2025" league="3" game_class="21" group="Gruppe 1"]
```

![Rankings](docs/media/rankings-desktop.png)

### Players & Games

| Shortcode | Description | Attributes |
|-----------|-------------|------------|
| `[swfl-player]` | Show player profile. | `player_id` |
| `[swfl-game-events]` | Show events (goals, penalties) of a game. | `game_id` |
| `[swfl-national-players]` | List national team players. | None |

## 🎨 Customization

The plugin uses standard CSS classes prefixed with `.sfa-`, scoped to `.swiss-floorball-plugin`. You can override them in your theme's `style.css` or the Customizer to match your site's branding.

## 🖼 Icons

The plugin ships inline SVG icons from [Material Symbols](https://github.com/google/material-design-icons) (Outlined, filled, Apache License 2.0, see `THIRD-PARTY.md`). No fonts or external requests are used.

* **Setting:** Show or hide all icons under **Settings > Swiss Floorball API > Show icons** (option `swfl_show_icons`, on by default).
* **Styling:** Use the CSS variables `--swfl-icon-size` and `--swfl-icon-color` on `.swiss-floorball-plugin`.
* **Filter:** `swfl_icon_svg` lets you replace an icon. The result is sanitized with `wp_kses()` (only `svg`, `path` and `span` with a fixed set of attributes are kept).

Example:

```php
add_filter( 'swfl_icon_svg', function ( $svg, $name, $args ) {
	if ( 'refresh' === $name ) {
		return '<svg viewBox="0 0 24 24" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M12 4V1L8 5l4 4V6a6 6 0 1 1-6 6H4a8 8 0 1 0 8-8z"/></svg>';
	}
	return $svg;
}, 10, 3 );
```

## 🧩 Developer Hooks

| Hook | Type | Description |
|------|------|-------------|
| `swfl_icon_svg` | Filter | Replace the SVG markup of an icon. |
| `swfl_request_timeout` | Filter | Override the API request timeout (seconds). Takes precedence over the setting. |
| `swfl_rest_rate_limit` | Filter | Override the REST requests per minute and visitor (0 = off). Takes precedence over the setting. |
| `swfl_upstream_budget` | Filter | Override the site-wide uncached upstream requests per minute (0 = off). Takes precedence over the setting. |
| `swfl_upstream_visitor_budget` | Filter | Override the share of the upstream budget per visitor and minute (0 = off). Takes precedence over the setting. |
| `swfl_trusted_proxies` | Filter | Change the list of trusted proxy addresses and CIDR ranges. |
| `swfl_client_ip` | Filter | Replace the address that identifies a visitor for the rate limit. |
| `swfl_error_cache_ttl` | Filter | Seconds a failed or empty API answer is remembered (default 300, transient failures at most 60, 0 = off). |
| `swfl_stale_ttl` | Filter | Seconds an answer is kept as an expired copy after its cache lifetime (default 3600, 0 = none). |
| `swfl_upstream_budget_exceeded` | Action | Fires at most once per minute while the site-wide upstream budget is used up. |

## ❓ FAQ

**Q: Where do I find the IDs?**  
A: You can find Team, Club, and League IDs in the URL on the [Swiss Unihockey website](https://www.swissunihockey.ch) or by using the plugin backend to explore and copy the IDs.

**Q: Why does my data not update right away?**  
A: API responses are cached for one hour. Use the **Cache leeren** button on the settings page to refresh immediately.

**Q: Is this plugin free?**  
A: Yep! It's open-source and completely free to use.

**Q: Why does the plugin say it is paused because of the PHP version?**  
A: The plugin needs PHP 8.2.35, 8.3.36, 8.4.27, 8.5.12 or newer. These releases fix two critical remote code execution vulnerabilities (CVE-2026-109618, CVE-2026-109619); older releases and PHP 8.1 and older are vulnerable. Ask your host to update PHP; the plugin starts again by itself. If your host has applied the fixes without changing the version number (backports), add `define( 'SWFL_ALLOW_OTHER_PHP', true );` to `wp-config.php`.

**Q: Is this an official Swiss Unihockey plugin?**  
A: No. This is an independent, unofficial plugin by Flavio Waser. It has no connection to Swiss Unihockey (swissunihockey.ch) other than reading their public API.

**Q: Can I use this plugin for commercial purposes?**  
A: Yes. As GPLv2-or-later licensed software, it can be used on any site, including commercial ones. It was built for floorball clubs and teams in Switzerland to show their data on their websites, but nothing stops other use.

**Q: Any further questions?**  
A: Just drop me a message on [GitHub](https://github.com/flawas), [LinkedIn](https://www.linkedin.com/in/flawas/), or via my [homepage](https://flaviowaser.ch/contact/).

## 🔗 External Services

This plugin connects to the **Swiss Unihockey API**: by default the free `wc.swissunihockey.ch`, optionally the Partner API on `office.swissunihockey.ch`, depending on the *API source* setting.
It is used to retrieve floorball data such as club games, team rosters, league rankings, player statistics, and calendar feeds.

**What data is sent and when:**
- Your configured Club ID and Season are sent to the API every time a shortcode is rendered or an admin page is loaded.
- No personal data of website visitors is transmitted. All requests are read-only.
- With the *Partner API* selected, your API key and secret are sent to `office.swissunihockey.ch` to request a short-lived auth token.

**Service provider:** Swiss Unihockey (Floorball Schweiz)  
[Terms of Service](https://www.swissunihockey.ch/index.php?cID=1186) | [Privacy Policy](https://swissunihockey.tlex.ch/app/de/texts_of_law/2-7)

**Data stored on your site:** To protect the public REST routes, the plugin counts the requests of each visitor per minute by IP address (IPv6 by its /64 prefix); the counter keeps only a hash and expires with the minute. When a visitor exceeds a limit, the address or IPv6 prefix is kept for one hour in the *Blocked visitors* list on the settings page, visible to administrators only, and then deleted. The plugin adds a suggested text to *Settings → Privacy → Policy guide* that you can copy into your privacy policy.

**Images from Cloudinary:** Team logos and player portraits come from the API as image URLs on `res.cloudinary.com` (Swiss Unihockey's image host). The visitor's browser loads these images directly from Cloudinary when a page with such a shortcode is shown, so the visitor's IP address and browser data are transmitted to Cloudinary. The plugin does not store or process this data.  
Service provider: Cloudinary Ltd. | [Terms of Service](https://cloudinary.com/tou) | [Privacy Policy](https://cloudinary.com/privacy)

**Links to other services:** Venue cells link to [OpenStreetMap](https://www.openstreetmap.org/) (built from the venue coordinates) and game links point to `myapp.swissunihockey.ch`. No data is sent to these sites unless a visitor clicks the link.

**Disclaimer:** This is an independent plugin. It is not affiliated with, endorsed by or sponsored by Swiss Unihockey (Floorball Schweiz). "Swiss Unihockey" is the name of its respective owner and is used only to describe the data source. "Swiss floorball" in the plugin name describes the sport in Switzerland and does not refer to any organisation.

## 📸 Screenshots

1. **Dashboard**: Club, season and API source at a glance, with navigation tiles.
![Dashboard](docs/media/admin-dashboard.png)
2. **Settings**: API source (free or Partner API), club, season, theme and table style.
![Settings](docs/media/admin-settings.png)
3. **Club overview**: Teams and games of your club.
![Club overview](docs/media/admin-overview.png)
4. **Club games**: Games week by week with previous/next buttons (`[swfl-club-games]`).
![Club games](docs/media/club-games-desktop.png)
5. **Rankings**: League table of a group (`[swfl-rankings]`).
![Rankings](docs/media/rankings-desktop.png)
6. **League games**: Games of a league and group, round by round (`[swfl-league-games]`).
![League games](docs/media/league-games-desktop.png)
7. **Mobiliar topscorers**: Cards for the league or one club (`[swfl-mobiliar-topscorer]`).
![Mobiliar topscorers](docs/media/mobiliar-topscorer-desktop.png)
8. **Calendar**: Upcoming games with an iCalendar subscription link (`[swfl-calendars]`).
![Calendar](docs/media/calendars-desktop.png)
9. **Mobile**: The widgets follow the width of their container, without horizontal scrolling.
![Rankings on a phone](docs/media/rankings-mobile.png)

## ⬆️ Upgrading to 2.0.0

Version 2.0.0 contains breaking changes (API source, calendar feed, shortcode attributes, markup). Read the [upgrade guide](docs/migration.md) before updating. In short:

1. Leagues, groups, topscorers, player profiles, national players and game events need the **Partner API** (API key and secret from Swiss Unihockey). Select it under *API source*; the key and secret fields appear only then.
2. Use group names (`Gruppe 1`) in `[swfl-rankings]`. `[swfl-topscorers]` ignores `group`.
3. Subscribe to calendars again (new URL `/wp-json/swfl/v1/calendar`).
4. Check custom CSS, or set *Table style* to `classic`.

## 📜 Changelog
### 2.2.1 (2026-11-29)
* Change: Tested up to WordPress 7.2; CI also lints and tests on PHP 8.6
* Change: The frontend no longer loads jQuery. The empty `swfl-public.js` is gone and the widget script is plain JavaScript, loaded deferred in the footer. Code that relied on the plugin loading jQuery on the frontend must enqueue jQuery itself
* Fix: Shortcodes outside the post content (archives, block theme templates, page builders) now load their styles and scripts themselves, so their tables are no longer unstyled
* Change: The admin script loads in the footer; `:first`/`:last` selectors and `$(document).ready` were replaced ahead of jQuery 4
* Change: French and Italian translations proofread (French typography, clearer wording of the colour, limit and API secret settings)
### 2.2.0 (2026-10-22)
* Security: The plugin needs PHP 8.2.35, 8.3.36, 8.4.27, 8.5.12 or newer (also newer branches), the releases that fix the critical remote code execution vulnerabilities CVE-2026-109618 and CVE-2026-109619 (`Requires PHP` is now 8.2). On an older release, and on PHP 8.1 and older, the plugin loads nothing, shows administrators the version they need and refuses to be activated. `define( 'SWFL_ALLOW_OTHER_PHP', true );` in `wp-config.php` runs it anyway, e.g. on distribution builds with backported fixes
* Security: Failed API requests are cached briefly, so repeating a request with an unknown ID no longer reaches the Swiss Unihockey API every time. Permanent failures (such as 404 for an unknown ID) are remembered for 5 minutes, transient ones (timeouts, 5xx, 429) for at most 60 seconds, never longer than the cache lifetime of the endpoint (filter `swfl_error_cache_ttl`, 0 turns it off). Answers without any rows are cached just as briefly. Missing or rejected Partner API credentials are never cached, a forced refresh (cache warm-up) never writes a failure, and a failure never replaces cached data (Issue #112)
* Security: Every argument of the public REST routes is validated before any upstream request: IDs are digits only from 1 to 10,000,000, `season` is empty, 0 or a start year from 1996 to next year, and `group` is up to 40 letters, digits, spaces or `. _ / -`. Invalid values get `400 rest_invalid_param` (Issue #113)
* Security: New setting *Upstream requests per minute* (default 120, filter `swfl_upstream_budget`): a site-wide budget for the uncached API requests that the public REST routes may cause, counted per page of a long list and exact also without a persistent object cache. When it is used up, the routes serve an expired cached copy (kept up to an hour longer, filter `swfl_stale_ttl`) with a short `max-age`, otherwise `503` with `Retry-After`; the settings page shows a notice and the action `swfl_upstream_budget_exceeded` fires once per minute. Shortcode page views, the admin area, administrators and the cache warm-up are not limited. Every visitor may only use a share of it (setting *Upstream requests per minute and visitor*, default 20, filter `swfl_upstream_visitor_budget`; beyond it `429`), so one or two addresses can no longer use the budget up for everybody (Issue #114)
* Security: The REST rate limit groups IPv6 visitors by their /64 prefix and counts atomically, also without a persistent object cache (one option row per visitor and minute, increased by a single SQL statement; rows of ended windows are removed, refused requests only read). A new opt-in setting *Trusted proxies* reads the visitor from `X-Forwarded-For` only for requests from listed proxy ranges (filters `swfl_trusted_proxies` and `swfl_client_ip`). Forwarded headers are still ignored by default. A rate-limit rule for `/wp-json/swfl/` in your CDN or WAF remains the recommended first line of defence (Issue #115)
* New: The settings page lists the visitors the REST rate limit or their upstream share blocked during the last hour (IPv4 address or IPv6 /64 prefix, whether the block is still running, blocked minutes, first block). Entries are kept for one hour after their last block, at most 50, written at most once per visitor and minute
* Change: The settings page shows the problems its automatic saving found (for example ignored trusted proxy entries or a club number without a name) instead of only "Saved."
* Change: Refused (429, 503) and failed widget reloads show a short notice instead of failing silently, and the team select returns to the team whose games are shown
* New: The plugin is fully available in English, German, French and Italian. All texts in the code are English; translations ship in `languages/` and are used unless a language pack from translate.wordpress.org exists: German for Switzerland (`de_CH`, Swiss spelling) and for all other German locales (`de_DE`), French (`fr_FR`, also used for `fr_CA`, `fr_BE`, …) and Italian (`it_IT`), with the Swiss floorball terms ("unihockey", "topscorer", "La Mobilière" / "La Mobiliare"). Admin pages and texts that were hard-coded in German (the shortcode overview, settings help, menus, notices) are now translatable. Column titles and names delivered by the Swiss Unihockey API stay as the API sends them (German)
* New: Suggested privacy policy text under *Settings → Privacy → Policy guide* (requests to the Swiss Unihockey API, images from Cloudinary, the IP-based rate limit and the one-hour list of blocked visitors)
* Fix: The club name in the "Club name automatically set" notice is escaped

### 2.1.2 (2026-10-18)
* Change: The WordPress.org plugin page is easier to read. `readme.txt` is generated with the sections WordPress.org knows (Description, Installation, FAQ, Screenshots, Changelog, Upgrade Notice); tables became lists, code examples are indented blocks and emoji are gone. The nine screenshots are now published, and the release deploys `assets/` (banner, icon, screenshots). The icon and the 772x250 banner now have their correct sizes. No code changes
### 2.1.1 (2026-10-13)
* Change: Readme: the short description, FAQ and disclaimer now state clearly that this is an independent, unofficial plugin that is not affiliated with Swiss Unihockey and only reads their public API. No code changes

### 2.1.0 (2026-10-11)
* New: Read-only JSON REST routes under `swfl/v1`: `/games`, `/next-game`, `/last-result`, `/rankings`, `/topscorers`. They use the shared cache and the existing rate limit; visitors get a neutral 502 on upstream errors (Issue #22)
* New: Shortcodes `[swfl-next-game]` and `[swfl-last-result]` (attributes `team_id`, `season`, `limit`) and the sidebar widget *Swiss Floorball: Nächstes Spiel und letztes Resultat* with the display mode next / last / both and an optional team ID. They read the club and season from the settings. A game counts as a result from the day after it was played. Internally the games list options got `show_past`, which keeps past games, newest first (Issue #18)
* New: Scheduled cache warm-up. A WP-Cron job refreshes the games, rankings and topscorers of your club in the background (setting *Cache warm-up interval (minutes)*, default 30, 0 turns it off), so the first visitor after a cache expiry no longer waits for the API. The option *Warm up after clearing the cache* refills the cache right after a manual clear. `SWFL_Client::fetch_data()` got a `$force_refresh` argument that skips the cache read but still writes the response back.
* New: List options `limit`, `offset`, `show_upcoming` and `show_pagination` for `[swfl-club-games]`, `[swfl-team-games]` (and `limit`, `offset`, `show_pagination` for `[swfl-topscorers]`). Any of them shows a static, trimmed list instead of the week/pager navigation; pagination uses the `swfl_page` query argument. Example: `[swfl-team-games team_id="12345" limit="5" show_upcoming="true"]`
* New: Configurable cache lifetime per API endpoint (games, rankings, game events, topscorers, leagues, seasons, clubs, cups, groups, teams, players, national players) on the settings page. Game events default to 120 seconds for near-live updates, rankings and topscorers to 2 hours. `SWFL_Client::fetch_data()` keeps its signature; without an explicit lifetime it uses the setting of the endpoint

### 2.0.3 (2026-10-11)
* Security: Values sent to the Swiss Unihockey API are URL-encoded, so a request value such as a group name can no longer add query parameters of its own (parameter injection through the public REST routes and shortcode attributes)
* Security: The public REST routes `swfl/v1/*` are rate limited per visitor (setting *REST requests per minute and visitor*, default 60, 0 turns it off, filter `swfl_rest_rate_limit`), and the `group` value accepts only letters, digits, spaces and `. _ / -` up to 40 characters. This stops anonymous visitors from filling the options table with cached responses
* Security: The calendar feed no longer returns the upstream API's error text to visitors; administrators still get it
* Fix: WordPress.org plugin review: escape late. Icon markup is passed through `wp_kses()` where it is printed, inline CSS goes through `wp_strip_all_tags()`, and table cells, row attributes, settings inputs and the unknown-response fallback are escaped at the point of output
* Remove: The compatibility loader `floorball-api-for-swiss-unihockey.php` is gone, because a plugin must not change the list of active plugins itself. Sites that update from 2.0.1 or older may show the plugin as deactivated once; activate it again, the settings are kept
* Change: The cache is cleared through `SWFL_Client::clear_cache()` (one shared implementation instead of two copies)
### 2.0.2 (2026-10-07)
* Fix: WordPress.org plugin review: all PHP globals now use the single prefix `swfl`. Options `swissfloorball_*` became `swfl_*` (existing settings are copied automatically on the first request after the update, `uninstall.php` removes both), classes `Swiss_Floorball_Api*` became `SWFL_*`, the constant `SWISS_FLOORBALL_API_VERSION` became `SWFL_VERSION` and the JS global `sfaAutosave` became `swflAutosave`. Custom code that reads `swissfloorball_*` options or calls the old class names must be adjusted
* Change: The main file is now `swiss-floorball-api.php` and all other files are named `class-swfl-*.php` / `swfl-*`. The old main file stays as a small loader that moves the activation to the new file; if the plugin shows as deactivated after a manual single update, activate it once. Admin page URLs changed to `admin.php?page=swiss-floorball-api…`
* Fix: `uninstall.php` now also removes the *Show icons* option
* Fix: Every registered setting has an explicit type and sanitize callback; the Partner API secret keeps all printable characters instead of going through `sanitize_text_field()`
* Change: When data cannot be loaded, administrators now also see the reason returned by the API (e.g. `No such group with name "Gruppe 4".`); visitors still see the generic message
### 2.0.1 (2026-10-04)
* Fix: Plugin Check error: `wp_unique_id()` needs WordPress 5.0.3 but the plugin supports 5.0, replaced by a local counter
* Fix: phpcs warnings for the unused `$is_backend` parameters, kept for backwards compatibility
* Fix: Plugin guidelines: the bundled Roboto font is documented in `THIRD-PARTY.md` and ships with its licence (`fonts/OFL.txt`); the external services section now discloses the Cloudinary image host (team logos, player portraits) and links to OpenStreetMap and the Swiss Unihockey app; added a disclaimer that the plugin is not affiliated with Swiss Unihockey or Floorball Schweiz
* Change: Internal refactoring without functional change: the large display, widget, admin and public classes are split into smaller topic classes (SonarCloud findings)
### 2.0.0 (2026-10-02)
* **Breaking:** API source switch. `api-v2.swissunihockey.ch` is no longer used; the default is the free API (`wc.swissunihockey.ch`), optionally the Partner API (`office.swissunihockey.ch`, API key + secret). Leagues, groups, topscorers, player profiles, national players and game events need the Partner API. See [docs/migration.md](docs/migration.md)
* **Breaking:** Calendar subscriptions: the old calendar export is gone. The plugin serves its own iCalendar feed at `/wp-json/swfl/v1/calendar`; previously subscribed URLs must be subscribed again
* **Breaking:** `[swfl-rankings]` takes the group name (`Gruppe 1`) instead of a group ID, `[swfl-topscorers]` ignores `group` (endpoint `topscorers/su`); `[swfl-club-games]` and `[swfl-team-games]` now page by week / around the next game and need JavaScript and the public REST routes `swfl/v1/*` for navigation
* **Breaking:** New table markup and styling (flat style, `.sfa-table-wrap`, `--sfa-sys-*` tokens). Custom CSS targeting the old markup needs a check; set *Table style* to `classic` for the previous look
* Change: Major release. The default API source is now the free Swiss Unihockey API, shortcodes follow the official web components, and the frontend and admin were redesigned (see below). Review the *Remove* entry before updating if you used the former API source
* Change: Settings page: the Partner API key and secret fields have clear labels and descriptions and are only shown while *Partner API* is selected as API source. All settings inputs and dropdowns share one compact size
* Fix: `[swfl-topscorers]` now uses the `topscorers/su` API endpoint (the old `topscorers` endpoint returned 404). The `group` attribute is still accepted but ignored; lists for leagues with several groups may be longer (Issue #27)
* Fix: Game lists no longer fail on cancelled games without a time (Issue #28)
* Fix: The admin script is versioned by its modification time, so browsers no longer serve a stale cached copy after an update
* Change: `[swfl-mobiliar-topscorer]` no longer defaults to the configured club. Without `club_id` it shows the Mobiliar topscorers of the whole league; with `club_id` it filters to that club
* Change: Responsive widgets without a horizontal scrollbar. Layout now follows the width of the widget (container queries) instead of the screen width, because theme content columns are often much narrower than the viewport: compact cells and wrapping text first, then minor columns (ranking details, league column, venue, logos) are hidden on narrow widths; the paging buttons wrap below the label; the dark wrapper uses less padding on phones. The calendar table headers now read Heim/Gast (they showed Goal/Resultat)
* New: Frontend icons (controlled by the *Show icons* setting): section titles, previous/next buttons, calendar title and subscribe link, error notices, and a map link with a pin icon on venue cells (OpenStreetMap, from the venue coordinates of the API)
* Remove: The previous API (`api-v2.swissunihockey.ch`) is no longer an API source. Installations that had it selected fall back to the free API; leagues, groups, topscorers, player profiles, national players and game events are then only available through the Partner API. Calendar subscriptions no longer use the old calendar export: the plugin now serves its own iCalendar feed at `/wp-json/swfl/v1/calendar` (`team_id`, `club_id` or `league` + `game_class` + `group`, optional `season`), built from the games of the free API
* Change: New admin dashboard with stat tiles (club, club ID, season, API source) and navigation tiles. The club overview (teams) and the club games list moved from the dashboard to a separate submenu page "Club-Übersicht" (Issue #94)
* Change: Admin pages without big boxes: the gradient header became a slim top app bar, cards, table containers and form sections sit flat on the page (no border, shadow or hover lift), quick-access links are compact tonal buttons and the settings overview is a divided key/value list (Issue #94)
* Change: All tables share the look of the games widgets (`swfl-club-team-games`, `swfl-league-games`): section title, scrollable `.sfa-table-wrap`, right-aligned numbers, highlighted rows and bold links. The admin game lists (Spiele, dashboard) now render with the same code and markup as the shortcodes plus a Details link, and the admin tables follow the flat style and the table colour settings (Issue #94)
* New: Flat table style (new default) with backend settings for table style (`flat`/`classic`), accent, header text, divider and highlight colours (colour picker, AA contrast guaranteed) and optional striped rows. The wrapper gets `sfa-table--flat|classic` (and `sfa-table--striped`); choose `classic` to keep the previous boxed look (Issue #94)
* New: Shortcodes modelled on the official Swiss Unihockey web components: `swfl-league-games`, `swfl-club-team-games` and `swfl-mobiliar-topscorer`. `swfl-club-games` now shows games week by week, `swfl-team-games` pages around the next game (`page_size`, `season`) and `swfl-rankings` takes the group name (e.g. `Gruppe 1`). Navigation uses a small script and the REST routes `swfl/v1/team-games` and `swfl/v1/league-games`
* New: API source setting. The plugin now uses the free Swiss Unihockey API (`wc.swissunihockey.ch`) by default and can be switched to the Partner API (api key + secret, auth token). Endpoints the free API does not offer (leagues, groups, topscorers, players, national players, game events) show a clear notice instead of a generic error
* New: Optional Seed colour setting (hex). Derives the primary/secondary `--sfa-sys-color-*` tokens, including `on-*` colours with AA contrast, for light, dark and auto mode on the frontend and in the admin. Empty keeps the default look; a set value overrides `--sfa-primary` / `--sfa-secondary` theme overrides
* New: Theme setting (Auto / Light / Dark, default Auto) under Settings. Dark colours are `--sfa-sys-*` tokens scoped to the plugin containers (`data-sfa-theme` on `.swiss-floorball-plugin` and `.sfa-admin-wrap`); Auto follows `prefers-color-scheme`. The old hard-coded dark block was replaced by these tokens
* Fix: Plugin Check readme issues: "Tested up to" raised to 7.1 and short description shortened to 150 characters or less
* Fix: Resolve phpcs findings in admin and display classes: add translator comments, escape wp_die, use wp_safe_redirect, annotate DB queries (Issue #75)
* New: Admin dashboard restyled in Material 3 (header, tonal navigation buttons, outlined form fields, filled/outlined buttons, cards and tables) using the `--sfa-sys-*` tokens; 48 px touch targets and visible keyboard focus. Markup, shortcodes and options are unchanged
* Change: Frontend tables and cards in Material 3 look using only `--sfa-sys-*` tokens: surface-container tables with dividers, hover/focus state layer, sticky header, `.sfa-card` variants (`--elevated`, `--filled`, `--outlined`), 48 px touch targets and reduced-motion support. On narrow screens tables now scroll horizontally instead of switching to a card layout
* New: Visually hidden `<caption>` and `scope` attributes on all plugin tables for accessibility
* Change: Frontend buttons (`.button`, `.btn`), calendar subscribe link, info boxes and empty states restyled with the `--sfa-sys-*` tokens (state layers, focus ring, 48px touch targets, motion tokens). Themes that style `.button` inside the plugin will see the new look
* Change: Failed API requests render a `.sfa-info-box--danger` banner with `role="alert"` instead of a bare paragraph; the calendar link gets `rel="noopener noreferrer"`; `.sfa-empty-state*` now styled (legacy `.empty-state*` kept)
* New: Design-token layer (`--sfa-sys-*` colors, typography, shape, elevation 0-5) for the frontend and admin styles, scoped to `.swiss-floorball-plugin` / `.sfa-admin-wrap`. Existing `--sfa-*` variables, Roboto and dark mode are unchanged; no visual change
* Fix: Add explicit request timeout (5 seconds, minimum 1 second) to API client calls, filterable via `swfl_request_timeout` hook
* Fix: Add `apply_filters()` stub to verify_api.php for test compatibility
* New: Icon infrastructure. `Swiss_Floorball_Api_Icons::get()` accepts an argument array (`class`, `label`) and loads Material Symbols SVGs from `public/icons/` (`calendar_month`, `location_on`, `error`, `info`, `refresh`)
* New: Setting `swissfloorball_show_icons` and filter `swfl_icon_svg`
* Removed: Unused `render_sessions()` stub that issued a discarded API request
* New: Setting `swissfloorball_request_timeout` (API request timeout, 1-30 seconds) on the settings page; it provides the default of the `swfl_request_timeout` filter, which still overrides it
* Security: Replace cache-cleared notice GET parameters with transient-based notification
* Change: Default API request timeout lowered from 5 to 3 seconds
* Fix: Render player details via shortcode `[swfl-player]` without dumping raw API response — now displays structured data as a table with all values escaped (PR #61)
* Fix: Escape LIKE patterns in transient cleanup queries to prevent wildcard interpretation
* Fix: Admin class methods to snake_case; prefix template variables with `swfl_`; apply Yoda conditions (PR #50, WPCS step 4/5)
* Fix: End inline comments with full stops (WPCS 3c2)
* Fix: Rename global functions to snake_case (WPCS)

### 1.0.5 (2026-08-09)

* Fix: Remove FAQ answer restricting the plugin to "personal and non-commercial use" — this contradicted the GPLv2-or-later license, which grants unrestricted use including commercial. Not allowed under WordPress.org plugin guidelines.
* Fix: Add `Requires PHP` and `License URI` fields to the readme header
* Fix: Correct Text Domain (header + all translation strings) from `floorball-api-for-swiss-unihockey` to `swiss-floorball-api` to match the assigned WordPress.org slug
* Fix: Rename `languages/floorball-api-for-swiss-unihockey.pot` to `languages/swiss-floorball-api.pot` to match the text domain
* Fix: Update "Tested up to" to WordPress 7.0
* Fix: Exclude `graphify-out/`, `.vscode`, `.claude`, and `.DS_Store` from the release ZIP and SVN deploy via `.distignore` — these dev-tool artifacts (including files with `&`/`()` in their names) were failing the automated plugin scan
* Fix: Update release workflow `SLUG` and build/zip folder names from `floorball-api-for-swiss-unihockey` to `swiss-floorball-api`
* Fix: Correct `.gitignore` readme.txt casing for case-sensitive CI filesystems

### 1.0.4 (2026-05-04)

* Security: Add nonce and permission checks for all admin `$_GET`/`$_POST` actions
* Security: Sanitize nonce with `wp_unslash()` + `sanitize_text_field()` before `wp_verify_nonce()`
* Security: Escape all dynamic HTML attributes with `esc_attr()` in settings field renderer
* Fix: Add `ABSPATH` guard to main plugin file and admin matches partial
* Fix: Rename plugin slug to `floorball-api-for-swiss-unihockey` for WordPress.org listing
* Fix: Rename all shortcodes from `suh-*` to `swfl-*` to meet 4-character prefix requirement
* Fix: Prefix settings group and section IDs with `sfa_` to avoid naming collisions
* Fix: Remove `load_plugin_textdomain()` call — not needed since WordPress 4.6
* Fix: Update "Tested up to" to WordPress 6.9
* Fix: Remove angle brackets from Donate link URL
* Fix: Exclude `.distignore` and `README.md` from release ZIP
* Improvement: Document external service (Swiss Unihockey API) with Terms of Service and Privacy Policy links

### 1.0.3 (2026-05-03)

* Security: Use `$wpdb->prepare()` for all database queries to prevent SQL injection
* Security: Sanitize all shortcode attributes with `absint()` before passing to API
* Security: Escape all `admin_url()` outputs with `esc_url()`
* Fix: Scoped all CSS to plugin containers to prevent styling conflicts with other theme elements (buttons, notices, etc.)
* Fix: Dark mode CSS variables scoped to `.swiss-floorball-plugin` / `.sfa-admin-wrap` instead of `:root`
* Fix: `prefers-reduced-motion` rule scoped to plugin elements only
* Fix: `scroll-behavior: smooth` scoped to plugin container instead of `html`
* Fix: Admin `.button-primary` styles scoped to `.sfa-admin-wrap` to avoid overriding WordPress core buttons
* Performance: CSS and JS only enqueued on pages/posts that contain a plugin shortcode (frontend) or on plugin admin pages (backend)
* Improvement: Replaced all inline styles in templates with reusable CSS classes
* Improvement: Added `aria-label` to admin search input for accessibility
* Improvement: Removed `console.log` statements from admin JavaScript
* Improvement: Use `const`/`let` and `.includes()` in admin JavaScript
* Improvement: Use `require_once` instead of `require` for the main plugin class
* Fix: Version constant `SWISS_FLOORBALL_API_VERSION` now matches plugin header version
* Improvement: Calendar link now has correct desktop styles (was previously only styled on mobile)
* Improvement: Replaced remaining inline styles in admin partials (matches, settings, shortcodes) with CSS classes
* Improvement: Replaced hardcoded colors in admin CSS with CSS variables
* Improvement: Escaped remaining `admin_url()` outputs in shortcodes partial

### 1.0.2 (2026-01-02)

* Fix: Mobile table background color
* Fix: Mobile table text alignment

### 1.0.1 (2025-11-30)

* Feature: Implement detailed matches display in admin
* Feature: Scope public CSS
* Fix: Add release workflow documentation
* Fix: Consistent language and naming in code

### 1.0.0 (2025-11-29)

* Initial release

---

*Developed by [Flavio Waser](https://flaviowaser.ch)*
