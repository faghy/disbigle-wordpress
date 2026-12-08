<?php
/**
 * Plugin Name:       Share on Disbigle
 * Plugin URI:        https://github.com/faghy/disbigle-wordpress
 * Description:       Adds a "Share on Disbigle" button to posts and pages, so readers can post them on Disbigle, the social network that connects Mastodon, diaspora* and Bluesky.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Author:            Disbigle
 * Author URI:        https://disbigle.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       share-on-disbigle
 * Domain Path:       /languages
 *
 * @package ShareOnDisbigle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SHARE_ON_DISBIGLE_VERSION', '1.0.0' );
define( 'SHARE_ON_DISBIGLE_FILE', __FILE__ );
define( 'SHARE_ON_DISBIGLE_DEFAULT_SERVER', 'https://app.disbigle.com' );

require_once __DIR__ . '/includes/class-share-on-disbigle.php';
require_once __DIR__ . '/includes/class-share-on-disbigle-settings.php';

Share_On_Disbigle::init();
Share_On_Disbigle_Settings::init();
