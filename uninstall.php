<?php
/**
 * Removes the plugin's settings when it is deleted. Size charts stay, in case the plugin comes back.
 *
 * @package IranShopToolkit
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'ist_settings' );
