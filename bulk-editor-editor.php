<?php

/**
 * Plugin Name: Bulk Order Editor
 * Tested up to: 7.1.4
 * Plugin URI: https://github.com/Open-WP-Club/Bulk-Order-Editor/
 * Description: Bulk Order Editor is a simple plugin that allows you to change the status of multiple WooCommerce orders at once.
 * Version: 0.0.8
 * Text Domain: bulk-order-editor
 * Author: Gabriel Kanev
 * Author URI: https://gkanev.com
 * License: GPL-2.0 License
 * Requires Plugins: woocommerce
 * Requires at least: 6.8
 * Requires PHP: 8.2
 * WC requires at least: 6.0
 * WC tested up to: 11.2.2
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

defined( 'ABSPATH' ) || exit;

define( 'BULK_ORDER_EDITOR_VERSION', '0.0.8' );
define( 'BULK_ORDER_EDITOR_PLUGIN_FILE', __FILE__ );
define( 'BULK_ORDER_EDITOR_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );

// Declare HPOS compatibility
add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		}
	}
);

require_once BULK_ORDER_EDITOR_PLUGIN_DIR . 'includes/class-bulk-order-editor-main.php';

// WooCommerce may load after this plugin, and on multisite it can be network
// activated, which the site's active_plugins option does not list.
function run_bulk_order_editor() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		require_once BULK_ORDER_EDITOR_PLUGIN_DIR . 'includes/class-woocommerce-dependency.php';
		new Bulk_Order_Editor_WooCommerce_Dependency( BULK_ORDER_EDITOR_PLUGIN_FILE );
		return;
	}
	$plugin = new Bulk_Order_Editor_Main();
	$plugin->run();
}

add_action( 'plugins_loaded', 'run_bulk_order_editor' );

// Activation hook
register_activation_hook( __FILE__, 'bulk_order_editor_activate' );

function bulk_order_editor_activate() {
	// Activation code here (if any)
}

// Deactivation hook
register_deactivation_hook( __FILE__, 'bulk_order_editor_deactivate' );

function bulk_order_editor_deactivate() {
	// Deactivation code here (if any)
}

// Uninstall hook
register_uninstall_hook( __FILE__, 'bulk_order_editor_uninstall' );

function bulk_order_editor_uninstall() {
	// Uninstall code here (if any)
}

// Add settings link on plugin page
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'bulk_order_editor_settings_link' );

function bulk_order_editor_settings_link( $links ) {
	$settings_link = '<a href="' . esc_url( admin_url( 'admin.php?page=bulk-order-editor' ) ) . '">Settings</a>';
	array_unshift( $links, $settings_link );
	return $links;
}

// Load text domain for internationalization
add_action( 'plugins_loaded', 'bulk_order_editor_load_textdomain' );

function bulk_order_editor_load_textdomain() {
	load_plugin_textdomain( 'bulk-order-editor', false, dirname( plugin_basename( __FILE__ ) ) . '/languages/' );
}
