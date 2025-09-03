<?php
/**
 * Plugin Name: {Plugin_Name}
 * Description: {Plugin_Description}
 * Version: 1.0.0
 * Text Domain: {plugin-slug}
 *
 * @package {plugin-slug}
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define( '{PLUGIN_PREFIX}_PATH', untrailingslashit( plugin_dir_path( __FILE__ ) ) );
define( '{PLUGIN_PREFIX}_URL', untrailingslashit( plugin_dir_url( __FILE__ ) ) );
define( '{PLUGIN_PREFIX}_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );

// Include the autoloader
require_once {PLUGIN_PREFIX}_PATH . '/inc/helpers/autoloader.php';

/**
 * To load plugin manifest class.
 *
 * @return void
 */
function {plugin_prefix}_plugin_loader() {
	\{PLUGIN_PREFIX}\{Plugin_Namespace}\Inc\Plugin::get_instance();
}

{plugin_prefix}_plugin_loader();

// Activation/Deactivation hooks
register_activation_hook(__FILE__, ['{PLUGIN_PREFIX}\{Plugin_Namespace}\Inc\Plugin', 'activate']);
register_deactivation_hook(__FILE__, ['{PLUGIN_PREFIX}\{Plugin_Namespace}\Inc\Plugin', 'deactivate']);