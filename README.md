# Share on Disbigle for WordPress

Adds a **Share on Disbigle** button to posts and pages. Readers click it and land on [Disbigle](https://disbigle.com) with the title and link ready to post. Disbigle is a free, ad-free social network that connects Mastodon, diaspora*, Hubzilla and Bluesky.

- After posts automatically, for the content types you choose.
- Anywhere with the **Share on Disbigle** block or the `[disbigle_share]` shortcode.
- No tracking, no cookies, no external scripts.
- In English, Italian, Spanish, French, German and Chinese.

The plugin's page on wordpress.org is described in `readme.txt`.

## Translations

Strings and translations live in `bin/translations.py`. After changing them, run:

```sh
python3 bin/translations.py
```

It rebuilds the `.pot`, `.po`, `.mo`, `.l10n.php` and block editor `.json` files in `languages/`.

## Customize the shared text

```php
add_filter( 'share_on_disbigle_text', function ( $text, $post ) {
	return $text . ' #blog';
}, 10, 2 );
```

## License

GPL-2.0-or-later.
