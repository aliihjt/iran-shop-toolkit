<?php
/**
 * Plugin Name:       Iran Shop Toolkit
 * Plugin URI:        https://github.com/aliihjt/iran-shop-toolkit
 * Description:       Small tools for Iranian WooCommerce shops: size guides, order buttons for Telegram, Instagram and WhatsApp, Persian digits and Jalali (Shamsi) dates.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Alireza Hajati
 * Author URI:        https://github.com/aliihjt
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       iran-shop-toolkit
 * Domain Path:       /languages
 * WC requires at least: 7.0
 *
 * @package IranShopToolkit
 */

defined( 'ABSPATH' ) || exit;

define( 'IST_VERSION', '1.0.0' );
define( 'IST_FILE', __FILE__ );
define( 'IST_DIR', plugin_dir_path( __FILE__ ) );
define( 'IST_URL', plugin_dir_url( __FILE__ ) );

require_once IST_DIR . 'includes/class-ist-settings.php';
require_once IST_DIR . 'includes/class-ist-jalali.php';
require_once IST_DIR . 'includes/class-ist-persian.php';
require_once IST_DIR . 'includes/class-ist-size-guide.php';
require_once IST_DIR . 'includes/class-ist-order-buttons.php';

/**
 * Starts every part of the plugin.
 */
function ist_boot() {
	IST_Settings::init();
	IST_Persian::init();

	if ( ! class_exists( 'WooCommerce' ) ) {
		add_action( 'admin_notices', 'ist_woocommerce_missing_notice' );
		return;
	}

	IST_Size_Guide::init();
	IST_Order_Buttons::init();
}
add_action( 'plugins_loaded', 'ist_boot' );

/**
 * Loads the Persian translation before anything prints text.
 */
function ist_load_textdomain() {
	load_plugin_textdomain( 'iran-shop-toolkit', false, dirname( plugin_basename( IST_FILE ) ) . '/languages' );
}
add_action( 'init', 'ist_load_textdomain', 1 );

/**
 * Tells the admin that the shop tools need WooCommerce.
 */
function ist_woocommerce_missing_notice() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	echo '<div class="notice notice-warning"><p>';
	esc_html_e( 'Iran Shop Toolkit: size guides and order buttons need WooCommerce. Jalali dates and Persian digits still work.', 'iran-shop-toolkit' );
	echo '</p></div>';
}

/**
 * Declares support for WooCommerce order storage (HPOS); the plugin does not touch orders.
 */
add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', IST_FILE, true );
		}
	}
);

/**
 * Adds a Settings link on the Plugins screen.
 *
 * @param string[] $links Existing links.
 * @return string[]
 */
function ist_action_links( $links ) {
	$url = admin_url( 'admin.php?page=' . IST_Settings::PAGE );
	array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'iran-shop-toolkit' ) . '</a>' );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( IST_FILE ), 'ist_action_links' );
