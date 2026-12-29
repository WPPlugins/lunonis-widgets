=== Moon Phase, Birth Chart and Compatibility Widgets by Lunonis ===
Contributors: lunonis
Tags: moon phase, birth chart, compatibility, astrology, widget
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Today's Moon, a birth chart form and a two-birthdays compatibility score for your site. Blocks, shortcodes and widgets, light or dark.

== Description ==

Three free astrology widgets for your posts, pages and sidebars:

* **Moon Today**: the Moon phase, how much of the Moon is lit, its zodiac sign and the next New and Full Moon. 14 languages.
* **Birth Chart**: your visitor enters a birth date and sees their Sun and Moon signs with a short text for each. A birth time is optional. 14 languages.
* **Compatibility**: your visitor enters two birthdays and sees how well the two birth charts match. The score is shown as a range, because it depends on the birth times. 10 languages.

**How to add them**

1. Blocks: search for "Moon Today", "Birth Chart" or "Compatibility" in the block editor.
2. Shortcodes: `[lunonis_moon]`, `[lunonis_birth_chart]`, `[lunonis_compatibility]`
3. Widgets: Appearance, Widgets.

**Options, the same for all three**

* `lang`: `auto` (the language of your site) or one of `en`, `es`, `pt`, `fr`, `de`, `it`, `pl`, `tr`, `ja`, `zh`, `uk`, `ko`, `id`, `nl`. Compatibility does not have `ja`, `zh`, `ko` and `id`. A widget that does not have the language is shown in English.
* `size`: `small` or `wide`
* `theme`: `light` or `dark`

Example: `[lunonis_compatibility lang="es" size="wide" theme="dark"]`

**The button in Birth Chart and Compatibility**

When a visitor has a result, these two widgets show a button under it. It opens the free full result on lunonis.com (Birth Chart) or synastia.com (Compatibility) in a new tab, with the dates already filled in. Those sites also sell paid readings. The button is part of the widget that the service draws and is marked `nofollow`. You can hide it under Settings, Lunonis Widgets; the result in the widget stays the same.

**Credit link (optional, off by default)**

Under Settings, Lunonis Widgets you can switch on a small "Lunonis" or "Synastia" link inside each widget. It is marked `nofollow`. The widgets work the same without it.

There is no paid version of this plugin, no account and no key.

== External services ==

The widgets are drawn by two services: Lunonis (lunonis.com) and Synastia (synastia.com), both run by the authors of this plugin. The plugin does not work without them. No account is needed.

A visitor's browser contacts a service only on a page that shows one of its widgets. Your server makes no requests to them. As with any request, the service receives the visitor's IP address, the browser's user agent and, depending on your site's settings, the address of your site or page as the referrer. The widgets set no cookies and store nothing in the browser.

**Lunonis (lunonis.com): Moon Today and Birth Chart**

* When a page with Moon Today opens, the browser loads `https://lunonis.com/widget/moon.js`, which requests `https://lunonis.com/widget/moon.json` for today's Moon data. The language code is sent.
* When a page with Birth Chart opens, the browser loads `https://lunonis.com/widget/birth.js`, which requests `https://lunonis.com/widget/birth.json` for the texts. The language code is sent.
* The birth date and time a visitor enters are used in their browser to work out the signs. They are not sent.
* Only if the visitor presses the button, lunonis.com opens in a new tab with the date and time after the # sign in the address. Browsers do not send that part to a server; the page reads it to fill in its form. The address also has tags that say the visit came from a widget.
* [Service](https://lunonis.com/widgets), [terms of use](https://lunonis.com/terms), [privacy policy](https://lunonis.com/privacy)

**Synastia (synastia.com): Compatibility**

* When a page with Compatibility opens, the browser loads `https://synastia.com/widget/compat.js`, which requests `https://synastia.com/widget/compat.json` for the texts. The language code is sent.
* When a visitor enters a field, the browser loads `https://synastia.com/widget/compat-engine.js`, which works out the score.
* The two birthdays are used in the visitor's browser. They are not sent.
* Only if the visitor presses the button, synastia.com opens in a new tab with the two birthdays after the # sign in the address. Browsers do not send that part to a server; the page reads it to fill in its form. The address also has tags that say the visit came from a widget.
* [Service](https://synastia.com/compatibility-widget), [terms of use](https://synastia.com/terms), [privacy policy](https://synastia.com/privacy)

== Installation ==

1. Install the plugin from the Plugins screen, or upload the `lunonis-widgets` folder to `/wp-content/plugins/`.
2. Activate it.
3. Add one of the blocks, shortcodes or widgets.
4. Optional: open Settings, Lunonis Widgets to switch on the credit link or hide the button.

== Frequently Asked Questions ==

= Do you or I receive my visitors' birth dates? =

No. The results are worked out in the visitor's browser. See "External services" for what happens when a visitor presses the button.

= Can I remove the links to your sites? =

Yes. The credit link is off unless you switch it on, and the button can be hidden under Settings, Lunonis Widgets.

= Why is the compatibility score a range? =

The score depends on the birth times, and the widget does not ask for them. It shows where the score falls for 9 out of 10 pairs of birth hours, and the score with both births at noon.

= The widget is empty =

It is drawn by JavaScript from lunonis.com or synastia.com. If a script blocker, an optimisation plugin or a Content Security Policy blocks these sites, allow them for scripts and connections.

= Is this a prediction? =

No. Astrology is a tradition for reflection.

== Screenshots ==

1. Moon Today, Birth Chart and Compatibility on a page.
2. The same widgets on a phone, dark theme.
3. The blocks and their settings in the editor.
4. The settings page: credit link and button.

== Changelog ==

= 1.0.0 =
* First release.
