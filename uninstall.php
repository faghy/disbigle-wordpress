<?php
/**
 * Removes the plugin's settings when it is deleted.
 *
 * @package ShareOnDisbigle
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'share_on_disbigle' );
