=== Share on Disbigle ===
Contributors: faghy
Tags: share, social, fediverse, mastodon, diaspora
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A "Share on Disbigle" button for your posts and pages: readers post them on Disbigle, the social network that connects Mastodon, diaspora* and Bluesky.

== Description ==

[Disbigle](https://disbigle.com) is a free, ad-free social network. From one app, people follow and talk with friends on Mastodon, diaspora*, Hubzilla and Bluesky.

This plugin adds a **Share on Disbigle** button to your site. When readers click it, Disbigle opens with your title and link already in a new post, ready to publish. If they are not signed in, Disbigle asks them to sign in or join first.

* The button appears after your posts automatically, or before them, or both. You choose which content types get it (posts, pages, products…).
* Put it anywhere else with the **Share on Disbigle** block or the `[disbigle_share]` shortcode.
* Two looks: logo and text, or logo only.
* No tracking, no cookies, no external scripts. The button is a plain link, and nothing is sent to Disbigle until a reader clicks it.
* Translated into English, Italian, Spanish, French, German and Chinese.

If you run your own Disbigle server, you can point the button to it in **Settings → Share on Disbigle**.

== Installation ==

1. Install the plugin from **Plugins → Add New** (search "Share on Disbigle") and activate it.
2. The button now appears after your posts. To change where it appears or how it looks, go to **Settings → Share on Disbigle**.

== Frequently Asked Questions ==

= Do my readers need a Disbigle account? =

Yes, to publish they need to be signed in. Disbigle asks them to sign in or join (it's free) and then brings them back to the post with your link.

= Does the plugin track my visitors? =

No. The button is a normal link with no scripts. Disbigle only learns about the page when a reader clicks the button.

= Can I change the shared text? =

Yes, with the `share_on_disbigle_text` filter. It receives the text (the title, a space and the link) and the post.

= How do I show the logo only? =

In **Settings → Share on Disbigle**, choose "Logo only". You can also use `[disbigle_share style="icon"]`, or pick it in the block settings.

== Screenshots ==

1. The button after a post.
2. The post ready to publish on Disbigle.
3. The settings page.

== Changelog ==

= 1.0.0 =
* First release: button before or after posts, block, shortcode, settings, translations in 6 languages.
