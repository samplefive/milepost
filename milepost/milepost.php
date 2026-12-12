<?php
/**
 * Plugin Name:       Milepost - Location-Based Post Search
 * Description:       Add locations to posts and let visitors find posts near them.
 * Version:           0.5.1
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * License:           GPL-3.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain:       milepost
 *
 * @package Milepost
 */

defined( 'ABSPATH' ) || exit;

// This plugin used to be called WP Geocode, then Nearby Posts, and shares their
// function names, so running two would stop the site. Wait until the old one is
// deactivated.
$wpgc_old_names = array( 'wp-geocode/wp-geocode.php', 'nearby-posts/nearby-posts.php' );

if ( defined( 'WPGC_VERSION' )
	|| array_intersect( $wpgc_old_names, (array) get_option( 'active_plugins', array() ) )
	|| array_intersect( $wpgc_old_names, array_keys( (array) get_site_option( 'active_sitewide_plugins', array() ) ) ) ) {
	add_action(
		'admin_notices',
		function () {
			echo '<div class="notice notice-error"><p>' . esc_html__( 'Milepost replaces Nearby Posts and WP Geocode. Deactivate the earlier one to switch over; your locations and settings are kept.', 'milepost' ) . '</p></div>';
		}
	);
	return;
}

define( 'WPGC_VERSION', '0.5.1' );
define( 'WPGC_DB_VERSION', '1' );
define( 'WPGC_FILE', __FILE__ );
define( 'WPGC_DIR', plugin_dir_path( __FILE__ ) );

require_once WPGC_DIR . 'includes/locations.php';
require_once WPGC_DIR . 'includes/settings.php';
require_once WPGC_DIR . 'includes/geocode.php';
require_once WPGC_DIR . 'includes/editor.php';
require_once WPGC_DIR . 'includes/search.php';
require_once WPGC_DIR . 'includes/display.php';

register_activation_hook( __FILE__, 'wpgc_install' );
add_action( 'plugins_loaded', 'wpgc_maybe_upgrade' );
