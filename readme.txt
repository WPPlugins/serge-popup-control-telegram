=== Serge Popup Control for Telegram - Holiday & Announcement Popup ===
Contributors: serge2addplugin
Tags: popup, announcement, holiday notice, opening hours, telegram
Requires at least: 6.2
Tested up to: 7.1
Requires PHP: 8.2
Stable tag: 1.4.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Closed for the holidays? Show a notice popup in a minute and let it switch itself off. Change it in wp-admin or from your phone via Telegram.

== Description ==

On holiday, closed on Friday, new opening hours, a weekend offer: some messages have to be on your website today and gone again next week. This plugin shows them as a simple popup and takes them down on the date you choose.

A popup is a title, a short text and, if you like, a "Show until" date. No page builder, no design work, no account.

= What people use it for =

* **Holidays and closed days** - "We are closed until 6 January", gone on its own when you are back.
* **Changed opening hours** - for restaurants, shops, practices and salons.
* **Short-term news** - an event, a sold-out item, a phone line that is down.
* **Offers** - a sale that disappears when it ends.

= Change it from your phone =

You are already on the road when you notice the message is missing? Connect Telegram once, and from then on you type title and text in the chat and save. Switching off takes one tap. The person who runs the shop can do this without a WordPress login, which is also handy if you build websites for clients.

Telegram is optional. You use our ready-made bot and do not need to create your own.

= What does it cost? =

Nothing. Popups in wp-admin are free, and so is Telegram control for one website, with as many changes as you like. There is no trial period.

We are thinking about a paid "Plus" version for people who manage several websites or work in a team. It does not exist yet. In the bot you can vote on what you would need.

= Connect Telegram =

1. Open our bot [@wp_popup_control_bot](https://t.me/wp_popup_control_bot) in Telegram and tap "Start". You can also type exactly this name into the Telegram search.
2. The bot sends you a code. In WordPress, open "Popup Control" -> "Telegram Connection", paste the code, tick the consent checkbox and confirm.
3. Tap "🔘 Popup" in Telegram, enter title and text, save.

Videos: [Connect the plugin to Telegram](https://youtu.be/i62oVnitrkE), [Create and manage your popup in Telegram](https://youtu.be/LpeyQ9sYs-k)

= For developers =

* A REST API (`/wp-json/popup-control/v1/popups`) manages the same popups programmatically.
* Authentication via WordPress cookie + nonce + the `manage_popup_control` capability, or a Bearer token created by the Telegram pairing flow.
* Popups are stored in dedicated database tables, not as posts.

= Privacy =

Nothing is sent anywhere until you tick the consent checkbox on the "Telegram Connection" page. See "External services" below and the page Popup Control -> Privacy & Data for what is stored, why, for how long and how to have it deleted.

This plugin is not affiliated with, endorsed by or sponsored by Telegram. "Telegram" is used only to describe the messaging service it can optionally connect to.

== External services ==

Telegram control is optional and requires an external service operated by the plugin author. Nothing is sent to any external service unless you tick the consent checkbox on Popup Control -> Telegram Connection and submit a pairing code. Telegram control is free for one website.

= 1. Popup Control backend (AWS API, operated by the plugin author) =

* What it is / why: a hosted API (AWS region eu-central-1) that receives your Telegram messages via the bot and forwards popup commands to your site.
* Data sent: when you submit the pairing code, your site's domain/URL and the pairing code are sent to the `/connections/confirm` endpoint. Afterwards the backend stores your site domain, your Telegram chat ID, the installation ID, the pairing code (encrypted), the time of your consent and the plan (free). The popup title/description you enter in Telegram is only forwarded to your site. If you vote on a planned feature in the bot, only an anonymous total is counted.
* When: once on connecting, and whenever you use the Telegram bot.
* Terms of Service: https://gitlab.com/sergeyonny/popup-control-for-telegram/-/blob/main/docs/legal/terms.md
* Privacy Policy: https://gitlab.com/sergeyonny/popup-control-for-telegram/-/blob/main/docs/legal/privacy.md

= 2. Telegram Bot API (Telegram Messenger Inc.) =

* Why: delivers your messages to and from the bot. Your Telegram chat ID and message content are processed by Telegram.
* Terms of Service: https://telegram.org/tos
* Privacy Policy: https://telegram.org/privacy

= 3. Stripe (Stripe, Inc.) =

* Why: handles subscriptions concluded before Telegram control became free, until they are cancelled. Nothing new is sold. Payment data is entered on Stripe-hosted pages only and never reaches your site.
* Terms of Service: https://stripe.com/legal/ssa
* Privacy Policy: https://stripe.com/privacy

== Installation ==

1. Install and activate the plugin. The "New Popup" form opens.
2. Enter a title and a text, choose a "Show until" date if you like, and save. The popup is live.
3. Optional: to change it from your phone, open our bot [@wp_popup_control_bot](https://t.me/wp_popup_control_bot) in Telegram, tap "Start" and paste the code you receive under Popup Control -> Telegram Connection.

== Frequently Asked Questions ==

= Does the popup really disappear on its own? =

Yes. It is switched off at the end of the "Show until" day in your website's time zone. WordPress checks this every five minutes, as long as the site has visitors. If a caching plugin stores whole pages, visitors may see the old state until that cache is refreshed.

= Do I need Telegram? =

No. Everything can be done in wp-admin without an account.

= Do I have to register my own Telegram bot? =

No. You start a chat with our bot [@wp_popup_control_bot](https://t.me/wp_popup_control_bot) and paste its code into the plugin.

= Can I show several popups at once? =

No, one popup is shown at a time. You can prepare others and enable them later.

= How often does a visitor see the popup? =

Until they close it, then not again in the same browser tab.

= Can I control several websites from one Telegram chat? =

Not yet. Connecting another website replaces the previous connection.

== Screenshots ==

1. The popup on your website.
2. Create a popup: title, text and an optional end date.
3. All popups at a glance.
4. The editor inside Telegram.

== Changelog ==

= 1.4.2 =
* The Telegram bot @wp_popup_control_bot is now named and linked on the plugin page and in the "Telegram Connection" guide.

= 1.4.1 =
* Corrected and extended the privacy text: installation ID, popup text, session storage for visitors, error logs and backups.
* Deleting the plugin now also removes the installation ID and the time of your consent from your database.

= 1.4.0 =
* Telegram control is now free for one website. The 30-day trial and the subscription are gone.
* New "Show until" date in wp-admin: the popup switches itself off at the end of that day.
* After activation you start directly with your first popup. Connecting Telegram is optional.
* The "Abo" button in Telegram is now "Plus", where you can vote on planned features.
* Fixed: a popup whose end date had already passed was switched off again shortly after being re-enabled.
* Fixed: saving a popup in Telegram kept an earlier end date although the bot said otherwise. The bot asks for the date again after every save.
* Added a German translation.

= 1.3.13 =
* The popup list now shows title and description side by side instead of repeating the title.
* Existing popups can now be edited (title and description) directly in wp-admin.

= 1.3.12 =
* Improved compatibility with asset optimizers (e.g. Hummingbird, WP Rocket): popups now also initialize when the script is deferred or delayed until after DOMContentLoaded.

= 1.3.11 =
* Minimum required PHP version raised to 8.2 (older versions no longer receive security fixes).

= 1.3.10 =
* Added plugin icon and banner to the WordPress.org plugin page.

= 1.3.9 =
* Added a plugin screenshot to the WordPress.org plugin page.

= 1.3.8 =
* Added links to two video tutorials (Telegram bot setup and pairing, and everyday use in Telegram) to the plugin description.

= 1.3.7 =
* Rewrote the plugin description to focus on the benefits of controlling popups via Telegram, with a clearer free-trial and pricing explanation.
* Updated tags and short description.

= 1.3.6 =
* Renamed to "Serge Popup Control for Telegram" (slug and text domain `serge-popup-control-telegram`) to avoid the restricted term "plugin" in name and slug.

= 1.3.5 =
* Renamed to "Serge Popup Control for Telegram" with new slug and text domain `serge-popup-control-telegram` (WordPress.org review).
* Added "External services" section (backend, Telegram, Stripe) with Terms/Privacy links.
* The "not connected" admin notice now appears only on this plugin's own screens and is dismissible.
* Updated Plugin URI and Author headers.

= 1.3.4 =
* Text Domain changed to `serge-popup-control-telegram` to match the plugin directory slug (required by WordPress.org automated scan).

= 1.3.3 =
* Fixed the remaining two Plugin Check warnings in `TokenAuthenticator::authenticate()`: the previous single-line `phpcs:ignore` comment no longer covered the actual `$wpdb->prepare()` call after an earlier edit shifted line numbers, so it was replaced with a `phpcs:disable`/`phpcs:enable` block that reliably covers the whole statement, and the (statically undetectable, dynamic-count) `ReplacementsWrongNumber` false-positive is now explicitly suppressed too.

= 1.3.2 =
* Resolved all Plugin Check warnings: dynamic SQL table names now use `$wpdb->prepare()`'s `%i` identifier placeholder (requires WordPress 6.2+, see "Requires at least" above) instead of raw string interpolation; removed the discouraged `load_plugin_textdomain()` call (WordPress.org auto-loads translations for hosted plugins); `$_SERVER['REQUEST_URI']` is now unslashed and sanitized before use; shortened the readme's short description to fit the 150-character limit; documented remaining findings (direct queries against this plugin's own custom tables, and read-only display flags read from `$_GET`) as reviewed, intentional false-positives via inline `phpcs:ignore` comments with justification.

= 1.3.1 =
* Fixed Plugin Check findings: missing translators comment, an unescaped output value, removed hidden `.gitkeep` files, and updated "Tested up to" to the current WordPress version.

= 1.3.0 =
* Added a "New Popup" button on the All Popups admin page: a simple title + description form (mirroring the Telegram Mini App's own minimal editor) that lets popups be created directly in wp-admin, without needing Telegram.
* Added a "Delete" row action on the All Popups admin page to permanently remove a popup.

= 1.2.1 =
* readme.txt / plugin description / connect-page consent checkbox now clearly disclose that Telegram-based popup management uses an external, third-party AWS backend that is free for 30 days and then costs €2.49/month (cancellable anytime), per WordPress.org's external-service transparency guidelines.

= 1.2.0 =
* Telegram now shows a permanent "🔘 Popup" / "💳 Abo" menu after connecting - no chat commands needed for everyday use. "🔘 Popup" opens a Telegram Mini App form (title + description); "💳 Abo" opens the Stripe payment link or the Stripe customer portal depending on the current plan.

= 1.1.0 =
* Added `/popup disable` - immediately disables (never deletes) the Telegram bot's managed popup, via the new `POST /popups/disable-telegram-popup` REST endpoint.

= 1.0.0 =
* Replaced the generic API token page with a Telegram-initiated pairing flow: the admin sends /connect to the Telegram bot, which generates a one-time pairing code; the admin pastes that code (plus the AWS API URL and consent) into wp-admin, which calls the AWS /connections/confirm endpoint and, on success, stores the connection as already active - reusing the pairing code as the Bearer token for POST /popups.

= 0.1.0 =
* Initial scaffold: popup data model (custom tables), `POST /popups` REST endpoint, admin UI to create/save popups, dual authentication (cookie+capability / Bearer token).
