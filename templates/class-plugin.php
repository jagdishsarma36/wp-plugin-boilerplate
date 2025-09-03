<?php
/**
 * Plugin manifest class.
 *
 * @package {plugin-slug}
 */

namespace {PLUGIN_PREFIX}\{Plugin_Namespace}\Inc;

use \{PLUGIN_PREFIX}\{Plugin_Namespace}\Inc\Traits\Singleton;

/**
 * Class Plugin
 */
class Plugin {

    use Singleton;

    /**
     * Construct method.
     */
    protected function __construct() {

        // Load plugin classes.
        {Plugin_Namespace}::get_instance();
    }

    /**
     * Plugin activation hook
     */
    public static function activate() {
        // Activation logic here
        flush_rewrite_rules();
    }

    /**
     * Plugin deactivation hook
     */
    public static function deactivate() {
        // Deactivation logic here
        flush_rewrite_rules();
    }
}